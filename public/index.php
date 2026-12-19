<?php
// =====================================================
// EUROSHOP — Point d'entrée unique
// =====================================================

require __DIR__ . '/../config.php';

// Autoloader (App\ → app/)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) require $file;
});

// Gestion globale des erreurs : journal + page 500 propre
ob_start();
\App\Core\ErrorHandler::register();

use App\Core\Router;
use App\Controllers\AddressController;
use App\Controllers\CouponController;
use App\Controllers\WishlistController;
use App\Controllers\ReviewController;
use App\Controllers\NewsletterController;
use App\Controllers\PageController;
use App\Controllers\ContactController;
use App\Controllers\SearchController;


$router = new Router();

// ------------------- FRONTEND -------------------
$router->get('/',              [HomeController::class,    'index']);
$router->get('/products',      [ProductController::class, 'index']);
$router->get('/products/{id}', [ProductController::class, 'show']);

// Auth
$router->get('/login',         [AuthController::class, 'showLogin']);
$router->post('/login',        [AuthController::class, 'login']);
$router->get('/register',      [AuthController::class, 'showRegister']);
$router->post('/register',     [AuthController::class, 'register']);
$router->get('/logout',        [AuthController::class, 'logout']);

// Mot de passe oublié et vérification de l'email
$router->get('/password/forgot',         [PasswordController::class, 'showForgot']);
$router->post('/password/forgot',        [PasswordController::class, 'sendLink']);
$router->get('/password/reset/{token}',  [PasswordController::class, 'showReset']);
$router->post('/password/reset',         [PasswordController::class, 'reset']);
$router->get('/email/verify/{token}',    [EmailVerificationController::class, 'verify']);
$router->post('/email/resend',           [EmailVerificationController::class, 'resend']);

// Panier
$router->get('/cart',          [CartController::class, 'index']);
$router->post('/cart/add',     [CartController::class, 'add']);
$router->post('/cart/update',  [CartController::class, 'update']);
$router->post('/cart/remove',  [CartController::class, 'remove']);

// Commandes
$router->get('/checkout',      [OrderController::class, 'checkout']);
$router->post('/checkout',     [OrderController::class, 'place']);
$router->get('/orders',        [OrderController::class, 'index']);
$router->get('/orders/{id}',   [OrderController::class, 'show']);

// Compte
$router->get('/account',       [AccountController::class, 'dashboard']);
$router->post('/account',      [AccountController::class, 'update']);

// ------------------- ADMIN ----------------------
$router->get('/admin',                        [AdminController::class, 'dashboard']);

// Commandes
$router->get('/admin/orders',                 [AdminController::class, 'orders']);
$router->get('/admin/orders/export',          [AdminController::class, 'orderExport']);
$router->get('/admin/orders/{id}',            [AdminController::class, 'orderShow']);
$router->get('/admin/orders/{id}/invoice',    [AdminController::class, 'orderInvoice']);
$router->post('/admin/orders/status',         [AdminController::class, 'orderStatus']);

// Produits
$router->get('/admin/products',               [AdminController::class, 'products']);
$router->get('/admin/products/export',        [AdminController::class, 'productsExport']);
$router->get('/admin/products/new',           [AdminController::class, 'productForm']);
$router->get('/admin/products/{id}/edit',     [AdminController::class, 'productForm']);
$router->post('/admin/products/save',         [AdminController::class, 'productSave']);
$router->post('/admin/products/delete',       [AdminController::class, 'productDelete']);
$router->post('/admin/products/quick-update', [AdminController::class, 'productQuickUpdate']);
$router->post('/admin/products/bulk',         [AdminController::class, 'productsBulk']);
$router->post('/admin/products/delete-image', [AdminController::class, 'productDeleteImage']);
$router->post('/admin/products/set-primary',  [AdminController::class, 'productSetPrimaryImage']);

// Catégories
$router->get('/admin/categories',             [AdminController::class, 'categories']);
$router->post('/admin/categories/save',       [AdminController::class, 'categorySave']);
$router->post('/admin/categories/delete',     [AdminController::class, 'categoryDelete']);

// Clients
$router->get('/admin/clients',                [AdminController::class, 'clients']);
$router->get('/admin/clients/{id}',           [AdminController::class, 'clientShow']);
$router->post('/admin/clients/role',          [AdminController::class, 'clientRole']);
// Admin — Coupons
$router->get('/admin/coupons',            [AdminController::class, 'coupons']);
$router->post('/admin/coupons/save',      [AdminController::class, 'couponSave']);
$router->post('/admin/coupons/delete',    [AdminController::class, 'couponDelete']);
$router->post('/admin/coupons/toggle',    [AdminController::class, 'couponToggle']);

// Admin — Avis
$router->get('/admin/reviews',            [AdminController::class, 'reviews']);
$router->post('/admin/reviews/approve',   [AdminController::class, 'reviewApprove']);
$router->post('/admin/reviews/reject',    [AdminController::class, 'reviewReject']);

// Admin — Newsletter
$router->get('/admin/newsletter',         [AdminController::class, 'newsletter']);
$router->get('/admin/newsletter/export',  [AdminController::class, 'newsletterExport']);
$router->post('/admin/newsletter/delete', [AdminController::class, 'newsletterDelete']);

// Admin — Ventes flash
$router->get('/admin/flash-sales',        [AdminController::class, 'flashSales']);
$router->post('/admin/flash-sales/save',  [AdminController::class, 'flashSaleSave']);

// Admin — Paramètres
$router->get('/admin/settings',           [AdminController::class, 'settings']);
$router->post('/admin/settings/save',     [AdminController::class, 'settingsSave']);
// Admin — Pages CMS
$router->get('/admin/pages',              [AdminController::class, 'pages']);
$router->get('/admin/pages/new',          [AdminController::class, 'pageForm']);
$router->get('/admin/pages/{id}/edit',    [AdminController::class, 'pageForm']);
$router->post('/admin/pages/save',        [AdminController::class, 'pageSave']);
$router->post('/admin/pages/delete',      [AdminController::class, 'pageDelete']);

// Admin — Messages
$router->get('/admin/messages',           [AdminController::class, 'messages']);
$router->get('/admin/messages/{id}',      [AdminController::class, 'messageShow']);
$router->post('/admin/messages/delete',   [AdminController::class, 'messageDelete']);

// Admin — Emails
$router->get('/admin/emails',             [AdminController::class, 'emails']);
$router->get('/admin/emails/{id}',        [AdminController::class, 'emailShow']);






// Carnet d'adresses
$router->get('/account/addresses',        [AddressController::class, 'index']);
$router->post('/account/addresses/save',  [AddressController::class, 'save']);
$router->post('/account/addresses/delete',[AddressController::class, 'delete']);

// Panier — compteur AJAX
$router->get('/cart/count',               [CartController::class,    'count']);

// Annulation commande
$router->post('/orders/cancel',           [OrderController::class,   'cancel']);

// Coupons (client)
$router->post('/cart/coupon/apply',   [CouponController::class, 'apply']);
$router->post('/cart/coupon/remove',  [CouponController::class, 'remove']);

// Wishlist
$router->get('/wishlist',             [WishlistController::class, 'index']);
$router->post('/wishlist/toggle',     [WishlistController::class, 'toggle']);

// Avis
$router->post('/reviews',             [ReviewController::class, 'store']);

// Newsletter
$router->post('/newsletter',          [NewsletterController::class, 'subscribe']);
// Recherche autocomplete
$router->get('/search/suggest',      [SearchController::class,   'suggest']);

// Pages CMS et contact
$router->get('/page/contact',        [ContactController::class,  'index']);
$router->post('/page/contact',       [ContactController::class,  'send']);
$router->get('/page/{slug}',         [PageController::class,     'show']);

// Sitemap (public)
$router->get('/sitemap.xml',         [AdminController::class,    'sitemap']);


// ------------------- DISPATCH -------------------
$router->dispatch();
