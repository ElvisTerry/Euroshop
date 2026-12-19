<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use App\Models\Address;
use App\Models\OrderException;

class OrderController extends Controller
{
    /**
     * Étape 1 : Page de checkout (livraison + paiement en une page).
     */
    public function checkout(): void
    {
        $this->requireLogin();
        $this->requireVerifiedEmail();

        $cartModel = new Cart();
        $cart      = $cartModel->current();

        // Retirer les produits indisponibles et ajuster les quantités au stock avant d'afficher le récapitulatif
        $notices = $cartModel->reconcile((int) $cart['id']);
        if ($notices) {
            Session::flash('error', implode(' ', $notices));
        }
        $items = $cartModel->items((int) $cart['id']);

        if (empty($items)) {
            Session::flash('error', 'Votre panier est vide.');
            $this->redirect('/cart');
        }

        $user        = (new User())->find(Session::userId());
        $addresses   = (new Address())->byUser(Session::userId());
        $defaultAddr = (new Address())->default(Session::userId());

        $this->view('checkout.index', [
    'items'       => $items,
    'subtotal'    => $cartModel->subtotal((int) $cart['id']),
    'shippingFee' => $cartModel->effectiveShippingFee((int) $cart['id']),
    'discount'    => $cartModel->currentDiscount(),
    'grandTotal'  => $cartModel->finalTotal((int) $cart['id']),
    'coupon'      => $cartModel->getCoupon(),
    'cartCount'   => $cartModel->countItems((int) $cart['id']),
    'user'        => $user,
    'addresses'   => $addresses,
    'defaultAddr' => $defaultAddr,
    'pageTitle'   => 'Finaliser ma commande',
]);

    }

    /**
     * Traitement du checkout : validation + création commande.
     */
    public function place(): void
    {
        $this->requireLogin();
        $this->requireVerifiedEmail();

        $cartModel = new Cart();
        $cart      = $cartModel->current();
        $items     = $cartModel->items((int) $cart['id']);

        if (empty($items)) {
            Session::flash('error', 'Panier vide.');
            $this->redirect('/cart');
        }

        // ─── Récupération des données ───
        $useExistingAddress = !empty($_POST['address_id']);
        $addressId          = (int) ($_POST['address_id'] ?? 0);
        $paymentMethod      = $_POST['payment_method'] ?? 'livraison';
        $customerNote       = trim($_POST['customer_note'] ?? '');

        // ─── Si adresse existante, la récupérer ───
        if ($useExistingAddress) {
            $addrModel = new Address();
            $addr = $addrModel->find($addressId);
            if (!$addr || (int) $addr['user_id'] !== Session::userId()) {
                Session::flash('error', 'Adresse introuvable.');
                $this->redirect('/checkout');
            }
            $shippingName    = $addr['full_name'];
            $shippingAddress = $addr['address'];
            $shippingCity    = $addr['city'];
            $shippingPostal  = $addr['postal_code'] ?? '';
            $shippingCountry = $addr['country'];
        } else {
            // Nouvelle adresse : valider
            $shippingName    = trim($_POST['shipping_name']    ?? '');
            $shippingPhone   = trim($_POST['shipping_phone']   ?? '');
            $shippingAddress = trim($_POST['shipping_address'] ?? '');
            $shippingCity    = trim($_POST['shipping_city']    ?? '');
            $shippingPostal  = trim($_POST['shipping_postal']  ?? '');
            $shippingCountry = trim($_POST['shipping_country'] ?? 'Cameroun');

            if (!$shippingName || !$shippingAddress || !$shippingCity || !$shippingPhone) {
                Session::flash('error', 'Veuillez remplir tous les champs obligatoires de livraison.');
                Session::set('checkout_old', $_POST);
                $this->redirect('/checkout');
            }

            // Enregistrer l'adresse si demandé
            if (!empty($_POST['save_address'])) {
                (new Address())->create(Session::userId(), [
                    'label'       => 'Adresse de livraison',
                    'full_name'   => $shippingName,
                    'phone'       => $shippingPhone,
                    'address'     => $shippingAddress,
                    'city'        => $shippingCity,
                    'postal_code' => $shippingPostal,
                    'country'     => $shippingCountry,
                    'is_default'  => true,
                ]);
            }
        }

        // ─── Validation méthode de paiement ───
        $validPayments = ['livraison', 'mobile_money', 'carte'];
        if (!in_array($paymentMethod, $validPayments)) {
            $paymentMethod = 'livraison';
        }

        // ─── Simulation du paiement ───
        $paymentReference = null;
        if ($paymentMethod === 'mobile_money') {
            $operator = $_POST['mobile_operator'] ?? 'MTN';
            $phone    = trim($_POST['mobile_phone'] ?? '');
            if (!$phone) {
                Session::flash('error', 'Numéro Mobile Money requis.');
                $this->redirect('/checkout');
            }
            // Simulation : on génère une référence
            $paymentReference = strtoupper($operator) . '-' . strtoupper(bin2hex(random_bytes(4)));
        } elseif ($paymentMethod === 'carte') {
            $cardNumber = preg_replace('/\s/', '', $_POST['card_number'] ?? '');
            if (strlen($cardNumber) < 13) {
                Session::flash('error', 'Numéro de carte invalide (simulation).');
                $this->redirect('/checkout');
            }
            $paymentReference = 'CARD-' . substr($cardNumber, -4) . '-' . strtoupper(bin2hex(random_bytes(3)));
        }

        // ─── Création de la commande (le serveur recalcule prix, stock, coupon et total) ───
        $orderModel = new Order();
        $coupon     = $cartModel->getCoupon();
        try {
            $orderId = $orderModel->create([
                'user_id'           => Session::userId(),
                'coupon_code'       => $coupon ? $coupon['code'] : null,
                'shipping_name'     => $shippingName,
                'shipping_address'  => $shippingAddress,
                'shipping_city'     => $shippingCity,
                'shipping_postal'   => $shippingPostal,
                'shipping_country'  => $shippingCountry,
                'payment_method'    => $paymentMethod,
                'payment_reference' => $paymentReference,
                'customer_note'     => $customerNote,
            ], $items);
        } catch (OrderException $e) {
            // Erreur métier (stock, produit indisponible, coupon) : message affiché au client
            Session::flash('error', $e->getMessage());
            $this->redirect('/cart');
        } catch (\Throwable $e) {
            // Erreur technique : détail dans les logs, message générique au client
            error_log('Erreur création commande : ' . $e->getMessage());
            Session::flash('error', 'Une erreur est survenue lors de la création de la commande. Veuillez réessayer.');
            $this->redirect('/checkout');
        }

        // Email de confirmation (simulé) : un échec d'email ne doit jamais annuler la commande
        try {
            $user      = (new User())->find(Session::userId());
            $fullOrder = $orderModel->getFullDetail($orderId);
            if ($fullOrder && $user) {
                \App\Core\Mailer::orderConfirmation($fullOrder, $fullOrder['items'], $user['email'], $user['name']);
            }
        } catch (\Throwable $e) {
            error_log('Erreur email de confirmation : ' . $e->getMessage());
        }

        $cartModel->clear((int) $cart['id']);
        $cartModel->removeCoupon();

        Session::flash('success', '🎉 Commande confirmée ! Merci pour votre achat.');
        $this->redirect('/orders/' . $orderId);
    }

    /**
     * Liste des commandes du client connecté.
     */
    public function index(): void
    {
        $this->requireLogin();
        $orderModel = new Order();
        $cartModel  = new Cart();
        $cart       = $cartModel->current();

        $this->view('orders.index', [
            'orders'    => $orderModel->byUser(Session::userId()),
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => 'Mes commandes',
        ]);
    }

    /**
     * Détail d'une commande (= page de confirmation).
     */
    public function show(string $id): void
    {
        $this->requireLogin();
        $orderModel = new Order();
        $order = $orderModel->find((int) $id);

        if (!$order || (int) $order['user_id'] !== Session::userId()) {
            Session::flash('error', 'Commande introuvable.');
            $this->redirect('/orders');
        }

        $cartModel = new Cart();
        $cart      = $cartModel->current();

        $this->view('orders.show', [
            'order'     => $order,
            'items'     => $orderModel->items((int) $id),
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => 'Commande ' . $order['reference'],
        ]);
    }

    /**
     * Annulation par le client (uniquement si non expédiée) : remise en stock et coupon libéré.
     */
    public function cancel(): void
    {
        $this->requireLogin();
        $orderId    = (int) ($_POST['id'] ?? 0);
        $orderModel = new Order();
        $order      = $orderModel->find($orderId);

        if ($order && (int) $order['user_id'] === Session::userId()) {
            $result = $orderModel->changeStatus($orderId, 'annulee');
            Session::flash($result['ok'] ? 'success' : 'error', $result['ok'] ? 'Commande annulée.' : $result['message']);
        } else {
            Session::flash('error', "Impossible d'annuler cette commande.");
        }
        $this->redirect('/orders/' . $orderId);
    }
}
