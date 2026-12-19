<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;

class CartController extends Controller
{
    public function index(): void
{
    $cartModel = new Cart();
    $cart      = $cartModel->current();
    $items     = $cartModel->items((int) $cart['id']);

    $coupon = $cartModel->getCoupon();

    $this->view('cart.index', [
        'items'       => $items,
        'subtotal'    => $cartModel->subtotal((int) $cart['id']),
        'shippingFee' => $cartModel->effectiveShippingFee((int) $cart['id']),
        'discount'    => $cartModel->currentDiscount(),
        'grandTotal'  => $cartModel->finalTotal((int) $cart['id']),
        'coupon'      => $coupon,
        'cartCount'   => $cartModel->countItems((int) $cart['id']),
        'pageTitle'   => 'Mon panier',
    ]);
}

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty       = max(1, (int) ($_POST['quantity'] ?? 1));

        if (!$productId) {
            Session::flash('error', 'Produit invalide.');
            $this->redirect('/products');
        }

        $cartModel = new Cart();
        $cart      = $cartModel->current();
        $cartModel->addItem((int) $cart['id'], $productId, $qty);

        // Si requête AJAX, répondre JSON (pour maj badge sans rechargement)
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            $this->json([
                'success'    => true,
                'cartCount'  => $cartModel->countItems((int) $cart['id']),
                'message'    => 'Produit ajouté au panier !',
            ]);
        }

        Session::flash('success', '✓ Produit ajouté au panier.');
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/cart';
        header('Location: ' . $referer);
        exit;
    }

    public function update(): void
    {
        $itemId = (int) ($_POST['item_id'] ?? 0);
        $qty    = (int) ($_POST['quantity'] ?? 1);
        (new Cart())->updateQty($itemId, $qty);
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $itemId = (int) ($_POST['item_id'] ?? 0);
        (new Cart())->removeItem($itemId);
        Session::flash('success', 'Article retiré du panier.');
        $this->redirect('/cart');
    }

    /**
     * Retourne le nombre d'articles (AJAX pour maj badge header).
     */
    public function count(): void
    {
        $cartModel = new Cart();
        $cart = $cartModel->current();
        $this->json(['count' => $cartModel->countItems((int) $cart['id'])]);
    }
}
