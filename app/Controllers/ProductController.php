<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Review;
use App\Models\Wishlist;


class ProductController extends Controller
{
   public function index(): void
{
    $productModel  = new Product();
    $categoryModel = new Category();
    $cartModel     = new Cart();

    $perPage    = 12;
    $page       = max(1, (int) ($_GET['page'] ?? 1));
    $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
    $search     = trim($_GET['q'] ?? '');

    // Filtres avancés
    $minPrice   = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float) $_GET['min_price'] : null;
    $maxPrice   = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float) $_GET['max_price'] : null;
    $inStock    = !empty($_GET['in_stock']);
    $onSale     = !empty($_GET['on_sale']);
    $sort       = $_GET['sort'] ?? 'recent';

    $filters = compact('categoryId', 'search', 'minPrice', 'maxPrice', 'inStock', 'onSale', 'sort');

    $products   = $productModel->paginateAdvanced($filters, $perPage, ($page - 1) * $perPage);
    $total      = $productModel->countAdvanced($filters);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $categories = $categoryModel->all('name ASC');

    $cart = $cartModel->current();
    $cartCount = $cartModel->countItems((int) $cart['id']);

    $wishlistIds = [];
    if (\App\Core\Session::isLoggedIn()) {
        $items = (new \App\Models\Wishlist())->byUser(\App\Core\Session::userId());
        $wishlistIds = array_column($items, 'product_id');
    }

    $this->view('products.index', [
        'products'    => $products,
        'categories'  => $categories,
        'page'        => $page,
        'totalPages'  => $totalPages,
        'total'       => $total,
        'categoryId'  => $categoryId,
        'search'      => $search,
        'minPrice'    => $minPrice,
        'maxPrice'    => $maxPrice,
        'inStock'     => $inStock,
        'onSale'      => $onSale,
        'sort'        => $sort,
        'wishlistIds' => $wishlistIds,
        'cartCount'   => $cartCount,
        'pageTitle'   => 'Catalogue',
    ]);
}


    public function show(string $id): void
{
    $productModel = new Product();
    $cartModel    = new Cart();
    $reviewModel  = new Review();
    $wishlistModel = new Wishlist();

    $product = $productModel->getWithDetails((int) $id);
    if (!$product) {
        http_response_code(404);
        require BASE_PATH . '/views/errors/404.php';
        return;
    }

    // Produits similaires
    $similar = [];
    if ($product['category_id']) {
        $stmt = $productModel->db->prepare("
            SELECT p.*, 
            (SELECT filename FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) AS main_image
            FROM products p
            WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
            LIMIT 4
        ");
        $stmt->execute([$product['category_id'], $product['id']]);
        $similar = $stmt->fetchAll();
    }

    $cart = $cartModel->current();
    $cartCount = $cartModel->countItems((int) $cart['id']);

    // Avis
    $reviews      = $reviewModel->byProduct((int) $id);
    $avgRating    = $reviewModel->averageForProduct((int) $id);
    $ratingDist   = $reviewModel->distribution((int) $id);
    $canReview    = \App\Core\Session::isLoggedIn() 
                    && !$reviewModel->userHasReviewed(\App\Core\Session::userId(), (int) $id);

    // Wishlist
    $inWishlist = \App\Core\Session::isLoggedIn() 
                  && $wishlistModel->has(\App\Core\Session::userId(), (int) $id);

    $this->view('products.show', [
        'product'    => $product,
        'similar'    => $similar,
        'reviews'    => $reviews,
        'avgRating'  => $avgRating,
        'ratingDist' => $ratingDist,
        'canReview'  => $canReview,
        'inWishlist' => $inWishlist,
        'cartCount'  => $cartCount,
        'pageTitle'  => $product['name'],
    ]);
}

}
