<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Setting;
use App\Models\Wishlist;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel  = new Product();
        $categoryModel = new Category();
        $cartModel     = new Cart();
        $settingModel  = new Setting();

        $products   = $productModel->paginateWithImages(8, 0);
        $categories = $categoryModel->all('name ASC');
        $flashSales = $productModel->flashSales(4);

        $cart = $cartModel->current();
        $cartCount = $cartModel->countItems((int) $cart['id']);

        // IDs wishlist pour affichage du cœur
        $wishlistIds = [];
        if (\App\Core\Session::isLoggedIn()) {
            $items = (new Wishlist())->byUser(\App\Core\Session::userId());
            $wishlistIds = array_column($items, 'product_id');
        }

        $this->view('home', [
            'products'    => $products,
            'categories'  => $categories,
            'flashSales'  => $flashSales,
            'wishlistIds' => $wishlistIds,
            'cartCount'   => $cartCount,
            'bannerActive' => $settingModel->get('promo_banner_active', '0') === '1',
            'bannerText'   => $settingModel->get('promo_banner_text', ''),
            'bannerLink'   => $settingModel->get('promo_banner_link', '/products'),
            'pageTitle'   => 'Accueil',
        ]);
    }
}
