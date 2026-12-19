<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Wishlist;
use App\Models\Cart;

class WishlistController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $wishlistModel = new Wishlist();
        $cartModel     = new Cart();
        $cart          = $cartModel->current();

        $this->view('wishlist.index', [
            'items'     => $wishlistModel->byUser(Session::userId()),
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => 'Ma liste d\'envies',
        ]);
    }

    public function toggle(): void
    {
        if (!Session::isLoggedIn()) {
            $this->json([
                'success' => false,
                'requires_login' => true,
                'message' => 'Connectez-vous pour ajouter aux favoris.',
            ]);
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        if (!$productId) {
            $this->json(['success' => false, 'message' => 'Produit invalide.']);
        }

        $added = (new Wishlist())->toggle(Session::userId(), $productId);

        $this->json([
            'success' => true,
            'added'   => $added,
            'message' => $added ? 'Ajouté aux favoris ❤' : 'Retiré des favoris',
        ]);
    }
}
