<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\Cart;

class PageController extends Controller
{
    public function show(string $slug): void
    {
        $pageModel = new Page();
        $page = $pageModel->findBySlug($slug);

        if (!$page) {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
            return;
        }

        $cartModel = new Cart();
        $cart = $cartModel->current();

        $this->view('page', [
            'page'      => $page,
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => $page['title'],
        ]);
    }
}
