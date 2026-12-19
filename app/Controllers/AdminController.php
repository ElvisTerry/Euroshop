<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Paginator;
use App\Core\Session;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    // DASHBOARD
    public function dashboard(): void
    {
        $productModel = new Product();
        $orderModel   = new Order();
        $userModel    = new User();

        // KPIs globaux
        $revenue30d   = $orderModel->revenueBetween(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
        $orders30d    = $orderModel->countBetween(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
        $avgCart      = $orders30d > 0 ? $revenue30d / $orders30d : 0;

        // Croissance vs 30 jours précédents
        $prevRevenue = $orderModel->revenueBetween(
            date('Y-m-d', strtotime('-60 days')),
            date('Y-m-d', strtotime('-31 days'))
        );
        $growth = $prevRevenue > 0 ? (($revenue30d - $prevRevenue) / $prevRevenue) * 100 : 0;

        $this->viewAdmin('admin.dashboard', [
            'revenue30d'   => $revenue30d,
            'orders30d'    => $orders30d,
            'avgCart'      => $avgCart,
            'growth'       => $growth,
            'productCount' => $productModel->count(),
            'clientCount'  => $userModel->countClients(),
            'orderCount'   => $orderModel->count(),
            'totalRevenue' => $orderModel->totalRevenue(),
            'salesByDay'   => $orderModel->salesByDay(30),
            'topProducts'  => $orderModel->topProducts(5),
            'statusCounts' => $orderModel->countByStatus(),
            'recentOrders' => $orderModel->filter(['limit' => 6]),
            'lowStock'     => $productModel->lowStock(10),
            'pageTitle'    => 'Tableau de bord',
        ]);
    }

    // COMMANDES
    public function orders(): void
    {
        $orderModel = new Order();
        $filters = [
            'status'    => $_GET['status']    ?? '',
            'search'    => trim($_GET['q']    ?? ''),
            'date_from' => $_GET['date_from'] ?? '',
            'date_to'   => $_GET['date_to']   ?? '',
        ];

        $pager  = new Paginator($orderModel->countFiltered($filters), 20);
        $orders = $orderModel->filter($filters + ['limit' => $pager->perPage, 'offset' => $pager->offset()]);

        $this->viewAdmin('admin.orders.index', [
            'orders'       => $orders,
            'pager'        => $pager,
            'filters'      => $filters,
            'statusCounts' => $orderModel->countByStatus(),
            'pageTitle'    => 'Commandes',
        ]);
    }

    public function orderShow(string $id): void
    {
        $orderModel = new Order();
        $order = $orderModel->getFullDetail((int) $id);
        if (!$order) {
            Session::flash('error', 'Commande introuvable.');
            $this->redirect('/admin/orders');
        }

        $this->viewAdmin('admin.orders.show', [
            'order'     => $order,
            'pageTitle' => 'Commande ' . $order['reference'],
        ]);
    }

    // Change le statut d'une commande via la machine d'états (annulation = remise en stock)
    public function orderStatus(): void
    {
        $id       = (int) ($_POST['id'] ?? 0);
        $status   = $_POST['status'] ?? '';
        $redirect = $_POST['redirect'] ?? '/admin/orders';

        // Redirection limitée à l'espace admin
        if (strpos($redirect, '/admin/') !== 0) {
            $redirect = '/admin/orders';
        }

        $result = (new Order())->changeStatus($id, $status);
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect($redirect);
    }

    public function orderExport(): void
    {
        (new Order())->exportCsv([
            'status'    => $_GET['status']    ?? '',
            'search'    => trim($_GET['q']    ?? ''),
            'date_from' => $_GET['date_from'] ?? '',
            'date_to'   => $_GET['date_to']   ?? '',
        ]);
    }

    /**
     * Facture imprimable (HTML optimisé print).
     */
    public function orderInvoice(string $id): void
    {
        $order = (new Order())->getFullDetail((int) $id);
        if (!$order) {
            Session::flash('error', 'Commande introuvable.');
            $this->redirect('/admin/orders');
        }
        // Vue spéciale sans layout (printable)
        require BASE_PATH . '/views/admin/orders/invoice.php';
    }

    // PRODUITS
    
    public function products(): void
    {
        $productModel  = new Product();
        $categoryModel = new Category();

        $filters = [
            'search'       => trim($_GET['q']         ?? ''),
            'category_id'  => $_GET['category']        ?? '',
            'status'       => $_GET['status']          ?? '',
            'stock_filter' => $_GET['stock']           ?? '',
            'sort'         => $_GET['sort']            ?? 'recent',
        ];

        $allProducts = $productModel->adminFilter($filters);
        $pager       = new Paginator(count($allProducts), 25);

        $this->viewAdmin('admin.products.index', [
            'products'   => $pager->slice($allProducts),
            'pager'      => $pager,
            'categories' => $categoryModel->all('name ASC'),
            'filters'    => $filters,
            'lowStock'   => $productModel->lowStock(10),
            'pageTitle'  => 'Produits',
        ]);
    }

    public function productForm(string $id = ''): void
    {
        $productModel  = new Product();
        $categoryModel = new Category();

        $product = null;
        if ($id) {
            $product = $productModel->getWithDetails((int) $id);
            if (!$product) {
                Session::flash('error', 'Produit introuvable.');
                $this->redirect('/admin/products');
            }
        }

        $this->viewAdmin('admin.products.form', [
            'product'    => $product,
            'categories' => $categoryModel->all('name ASC'),
            'pageTitle'  => $id ? 'Modifier : ' . $product['name'] : 'Nouveau produit',
        ]);
    }

    public function productSave(): void
    {
        $productModel = new Product();
        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => (float) ($_POST['price'] ?? 0),
            'old_price'   => (float) ($_POST['old_price'] ?? 0),
            'stock'       => max(0, (int) ($_POST['stock'] ?? 0)),
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (empty($data['name']) || $data['price'] <= 0) {
            Session::flash('error', 'Le nom et le prix sont obligatoires.');
            $this->redirect($id ? "/admin/products/$id/edit" : '/admin/products/new');
        }

        if ($id) {
            $productModel->update($id, $data);
            $productId = $id;
            Session::flash('success', '✓ Produit mis à jour.');
        } else {
            $productId = $productModel->create($data);
            Session::flash('success', '✓ Produit créé.');
        }

        // Upload multiple d'images
        if (!empty($_FILES['images']['name'][0])) {
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
            $allowed = ['jpg','jpeg','png','webp','gif'];
            $existing = $productModel->getWithDetails($productId);
            $isFirst  = empty($existing['images']);

            $uploadedCount = 0;
            foreach ($_FILES['images']['name'] as $i => $name) {
                if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) continue;

                $filename = uniqid('prod_') . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['images']['tmp_name'][$i], UPLOAD_DIR . '/' . $filename)) {
                    $productModel->addImage($productId, $filename, $isFirst && $uploadedCount === 0);
                    $uploadedCount++;
                }
            }
            if ($uploadedCount > 0) {
                Session::flash('success', "✓ $uploadedCount image(s) ajoutée(s).");
            }
        }

        $this->redirect('/admin/products/' . $productId . '/edit');
    }

    public function productDeleteImage(): void
    {
        $imageId = (int) ($_POST['image_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        (new Product())->removeImage($imageId);
        Session::flash('success', 'Image supprimée.');
        $this->redirect('/admin/products/' . $productId . '/edit');
    }

    public function productSetPrimaryImage(): void
    {
        $imageId   = (int) ($_POST['image_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        $db = \App\Config\Database::getInstance();
        $db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?")->execute([$productId]);
        $db->prepare("UPDATE product_images SET is_primary = 1 WHERE id = ?")->execute([$imageId]);
        Session::flash('success', 'Image principale mise à jour.');
        $this->redirect('/admin/products/' . $productId . '/edit');
    }

    public function productDelete(): void
    {
        (new Product())->delete((int) ($_POST['id'] ?? 0));
        Session::flash('success', 'Produit supprimé.');
        $this->redirect('/admin/products');
    }

    public function productQuickUpdate(): void
    {
        $id    = (int) ($_POST['id'] ?? 0);
        $field = $_POST['field'] ?? '';
        $value = $_POST['value'] ?? 0;

        if ($field === 'is_active') {
            $value = (int) $value;
        } elseif (in_array($field, ['price','old_price'])) {
            $value = (float) $value;
        } else {
            $value = (int) $value;
        }

        $ok = (new Product())->quickUpdate($id, $field, $value);
        $this->json(['success' => $ok]);
    }

    public function productsBulk(): void
    {
        $ids    = $_POST['ids'] ?? [];
        $action = $_POST['action'] ?? '';

        if (empty($ids) || !$action) {
            Session::flash('error', 'Aucune sélection.');
            $this->redirect('/admin/products');
        }

        $count = (new Product())->bulkAction(array_map('intval', $ids), $action);
        Session::flash('success', "$count produit(s) modifié(s).");
        $this->redirect('/admin/products');
    }

    public function productsExport(): void
    {
        (new Product())->exportCsv();
    }

    // CATÉGORIES
    
    public function categories(): void
    {
        $this->viewAdmin('admin.categories.index', [
            'categories' => (new Category())->allWithCount(),
            'pageTitle'  => 'Catégories',
        ]);
    }

    public function categorySave(): void
    {
        $model = new Category();
        $id    = (int) ($_POST['id'] ?? 0);
        $name  = trim($_POST['name'] ?? '');
        $desc  = trim($_POST['description'] ?? '');

        if (empty($name)) {
            Session::flash('error', 'Le nom est obligatoire.');
            $this->redirect('/admin/categories');
        }

        if ($id) {
            $model->update($id, $name, $desc);
            Session::flash('success', '✓ Catégorie modifiée.');
        } else {
            $model->create($name, $desc);
            Session::flash('success', '✓ Catégorie créée.');
        }
        $this->redirect('/admin/categories');
    }

    public function categoryDelete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        // Refuser la suppression si des produits y sont rattachés
        $db = \App\Config\Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            Session::flash('error', 'Impossible : des produits sont rattachés à cette catégorie.');
            $this->redirect('/admin/categories');
        }
        (new Category())->delete($id);
        Session::flash('success', 'Catégorie supprimée.');
        $this->redirect('/admin/categories');
    }

    // CLIENTS
    public function clients(): void
    {
        $search = trim($_GET['q'] ?? '');
        $users = (new User())->allWithStats();

        if ($search) {
            $users = array_filter($users, function ($u) use ($search) {
                return stripos($u['name'], $search) !== false
                    || stripos($u['email'], $search) !== false;
            });
        }

        $pager = new Paginator(count($users), 20);
        $users = $pager->slice($users);

        $this->viewAdmin('admin.clients.index', [
            'clients'   => $users,
            'pager'     => $pager,
            'search'    => $search,
            'pageTitle' => 'Clients',
        ]);
    }

    public function clientShow(string $id): void
    {
        $user = (new User())->getDetail((int) $id);
        if (!$user) {
            Session::flash('error', 'Client introuvable.');
            $this->redirect('/admin/clients');
        }

        $this->viewAdmin('admin.clients.show', [
            'client'    => $user,
            'pageTitle' => $user['name'],
        ]);
    }

    public function clientRole(): void
    {
        $id   = (int) ($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? 'client';

        // Sécurité : ne pas se retirer soi-même les droits admin
        if ($id === Session::userId() && $role !== 'admin') {
            Session::flash('error', 'Vous ne pouvez pas retirer votre propre rôle admin.');
            $this->redirect('/admin/clients/' . $id);
        }

        (new User())->updateRole($id, $role);
        Session::flash('success', 'Rôle mis à jour.');
        $this->redirect('/admin/clients/' . $id);
    }
    public function coupons(): void
{
    $couponModel = new \App\Models\Coupon();
    $this->viewAdmin('admin.coupons.index', [
        'coupons'   => $couponModel->allOrdered(),
        'stats'     => $couponModel->stats(),
        'pageTitle' => 'Codes promo',
    ]);
}

// Enregistre un coupon après validation stricte (type, valeur, dates, code unique)
public function couponSave(): void
{
    $model = new \App\Models\Coupon();
    $id    = (int) ($_POST['id'] ?? 0);

    $data = [
        'code'            => strtoupper(trim($_POST['code'] ?? '')),
        'type'            => $_POST['type'] ?? 'fixed',
        'value'           => $_POST['value'] ?? 0,
        'min_order_total' => $_POST['min_order_total'] ?? 0,
        'max_uses'        => $_POST['max_uses'] ?? '',
        'per_user_limit'  => $_POST['per_user_limit'] ?? '',
        'starts_at'       => ($_POST['starts_at'] ?? '') ?: null,
        'ends_at'         => ($_POST['ends_at'] ?? '') ?: null,
        'is_active'       => isset($_POST['is_active']) ? 1 : 0,
    ];

    $error = \App\Models\Coupon::validateData($data);
    if (!$error) {
        $existing = $model->findByCode($data['code']);
        if ($existing && (int) $existing['id'] !== $id) {
            $error = 'Ce code existe déjà.';
        }
    }
    if ($error) {
        Session::flash('error', $error);
        $this->redirect('/admin/coupons');
    }

    if ($id) {
        $model->update($id, $data);
        Session::flash('success', '✓ Coupon mis à jour.');
    } else {
        $model->create($data);
        Session::flash('success', '✓ Coupon créé.');
    }
    $this->redirect('/admin/coupons');
}

public function couponDelete(): void
{
    $id = (int) ($_POST['id'] ?? 0);
    (new \App\Models\Coupon())->delete($id);
    Session::flash('success', 'Coupon supprimé.');
    $this->redirect('/admin/coupons');
}

public function couponToggle(): void
{
    $id = (int) ($_POST['id'] ?? 0);
    $db = \App\Config\Database::getInstance();
    $db->prepare("UPDATE coupons SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    Session::flash('success', 'Statut mis à jour.');
    $this->redirect('/admin/coupons');
}

// AVIS
public function reviews(): void
{
    $reviewModel = new \App\Models\Review();
    $db = \App\Config\Database::getInstance();

    $reviews = $db->query("
        SELECT r.*, u.name AS user_name, p.name AS product_name
        FROM reviews r
        JOIN users u ON u.id = r.user_id
        JOIN products p ON p.id = r.product_id
        ORDER BY r.is_approved ASC, r.created_at DESC
    ")->fetchAll();

    $this->viewAdmin('admin.reviews.index', [
        'reviews'   => $reviews,
        'pageTitle' => 'Avis clients',
    ]);
}

public function reviewApprove(): void
{
    $id = (int) ($_POST['id'] ?? 0);
    (new \App\Models\Review())->approve($id);
    Session::flash('success', 'Avis approuvé.');
    $this->redirect('/admin/reviews');
}

public function reviewReject(): void
{
    $id = (int) ($_POST['id'] ?? 0);
    (new \App\Models\Review())->reject($id);
    Session::flash('success', 'Avis supprimé.');
    $this->redirect('/admin/reviews');
}

// NEWSLETTER
public function newsletter(): void
{
    $model = new \App\Models\Newsletter();
    $this->viewAdmin('admin.newsletter.index', [
        'subscribers' => $model->all(),
        'activeCount' => $model->countActive(),
        'pageTitle'   => 'Newsletter',
    ]);
}

public function newsletterExport(): void
{
    (new \App\Models\Newsletter())->exportCsv();
}

public function newsletterDelete(): void
{
    $id = (int) ($_POST['id'] ?? 0);
    (new \App\Models\Newsletter())->delete($id);
    Session::flash('success', 'Abonné supprimé.');
    $this->redirect('/admin/newsletter');
}

// VENTES FLASH
public function flashSales(): void
{
    $db = \App\Config\Database::getInstance();
    $products = $db->query("
        SELECT p.*, 
               (SELECT filename FROM product_images WHERE product_id = p.id ORDER BY is_primary DESC LIMIT 1) AS main_image
        FROM products p
        WHERE p.is_active = 1
        ORDER BY p.is_flash_sale DESC, p.name ASC
    ")->fetchAll();

    $this->viewAdmin('admin.flash_sales.index', [
        'products'  => $products,
        'pageTitle' => 'Ventes flash',
    ]);
}

// Enregistre une vente flash : prix inférieur au prix normal et date de fin future obligatoires
public function flashSaleSave(): void
{
    $id         = (int) ($_POST['id'] ?? 0);
    $isFlash    = isset($_POST['is_flash_sale']) ? 1 : 0;
    $flashPrice = !empty($_POST['flash_sale_price']) ? (float) $_POST['flash_sale_price'] : null;
    $endsAt     = !empty($_POST['flash_sale_ends_at']) ? $_POST['flash_sale_ends_at'] : null;

    $db = \App\Config\Database::getInstance();

    if ($isFlash) {
        $stmt = $db->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $regular = $stmt->fetchColumn();

        if ($regular === false) {
            Session::flash('error', 'Produit introuvable.');
            $this->redirect('/admin/flash-sales');
        }
        if ($flashPrice === null || $flashPrice <= 0 || $flashPrice >= (float) $regular) {
            Session::flash('error', 'Le prix flash doit être supérieur à 0 et inférieur au prix normal.');
            $this->redirect('/admin/flash-sales');
        }
        if ($endsAt === null || strtotime($endsAt) <= time()) {
            Session::flash('error', 'La date de fin de la vente flash doit être dans le futur.');
            $this->redirect('/admin/flash-sales');
        }
    }

    $stmt = $db->prepare("
        UPDATE products
        SET is_flash_sale = ?, flash_sale_price = ?, flash_sale_ends_at = ?
        WHERE id = ?
    ");
    $stmt->execute([$isFlash, $flashPrice, $endsAt, $id]);

    Session::flash('success', 'Vente flash mise à jour.');
    $this->redirect('/admin/flash-sales');
}

// BANNIÈRE
public function settings(): void
{
    $model = new \App\Models\Setting();
    $this->viewAdmin('admin.settings', [
        'settings'  => $model->allKeyed(),
        'pageTitle' => 'Paramètres',
    ]);
}

public function settingsSave(): void
{
    $model = new \App\Models\Setting();
    $model->set('promo_banner_active', isset($_POST['promo_banner_active']) ? '1' : '0');
    $model->set('promo_banner_text',   trim($_POST['promo_banner_text'] ?? ''));
    $model->set('promo_banner_link',   trim($_POST['promo_banner_link'] ?? '/products'));
    Session::flash('success', 'Paramètres enregistrés.');
    $this->redirect('/admin/settings');
}
// ═══════════════════════════════════════════════
    // PAGES CMS
    // ═══════════════════════════════════════════════
    public function pages(): void
    {
        $this->viewAdmin('admin.pages.index', [
            'pages'     => (new \App\Models\Page())->allForAdmin(),
            'pageTitle' => 'Pages',
        ]);
    }

    public function pageForm(string $id = ''): void
    {
        $pageModel = new \App\Models\Page();
        $page = $id ? $pageModel->find((int) $id) : null;

        $this->viewAdmin('admin.pages.form', [
            'page'      => $page,
            'pageTitle' => $id ? 'Modifier la page' : 'Nouvelle page',
        ]);
    }

    public function pageSave(): void
    {
        $model = new \App\Models\Page();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'slug'             => trim($_POST['slug'] ?? ''),
            'title'            => trim($_POST['title'] ?? ''),
            'content'          => $_POST['content'] ?? '',
            'meta_description' => trim($_POST['meta_description'] ?? ''),
            'is_published'     => isset($_POST['is_published']) ? 1 : 0,
        ];

        if (empty($data['title'])) {
            Session::flash('error', 'Le titre est obligatoire.');
            $this->redirect($id ? "/admin/pages/$id/edit" : '/admin/pages/new');
        }

        if ($id) {
            $model->update($id, $data);
            Session::flash('success', '✓ Page mise à jour.');
        } else {
            $model->create($data);
            Session::flash('success', '✓ Page créée.');
        }
        $this->redirect('/admin/pages');
    }

    public function pageDelete(): void
    {
        (new \App\Models\Page())->delete((int) ($_POST['id'] ?? 0));
        Session::flash('success', 'Page supprimée.');
        $this->redirect('/admin/pages');
    }

    // ═══════════════════════════════════════════════
    // MESSAGES DE CONTACT
    // ═══════════════════════════════════════════════
    public function messages(): void
    {
        $model = new \App\Models\Contact();
        $this->viewAdmin('admin.messages.index', [
            'messages'   => $model->allOrdered(),
            'unreadCount' => $model->countUnread(),
            'pageTitle'  => 'Messages',
        ]);
    }

    public function messageShow(string $id): void
    {
        $model = new \App\Models\Contact();
        $msg = $model->find((int) $id);

        if (!$msg) {
            Session::flash('error', 'Message introuvable.');
            $this->redirect('/admin/messages');
        }

        if (!$msg['is_read']) {
            $model->markRead((int) $id);
        }

        $this->viewAdmin('admin.messages.show', [
            'message'   => $msg,
            'pageTitle' => 'Message de ' . $msg['name'],
        ]);
    }

    public function messageDelete(): void
    {
        (new \App\Models\Contact())->delete((int) ($_POST['id'] ?? 0));
        Session::flash('success', 'Message supprimé.');
        $this->redirect('/admin/messages');
    }

    // ═══════════════════════════════════════════════
    // JOURNAL DES EMAILS
    // ═══════════════════════════════════════════════
    public function emails(): void
    {
        $this->viewAdmin('admin.emails.index', [
            'emails'    => (new \App\Models\EmailLog())->recent(50),
            'pageTitle' => 'Emails envoyés',
        ]);
    }

    public function emailShow(string $id): void
    {
        $email = (new \App\Models\EmailLog())->find((int) $id);
        if (!$email) {
            Session::flash('error', 'Email introuvable.');
            $this->redirect('/admin/emails');
        }
        $this->viewAdmin('admin.emails.show', [
            'email'     => $email,
            'pageTitle' => $email['subject'],
        ]);
    }

    // ═══════════════════════════════════════════════
    // SITEMAP
    // ═══════════════════════════════════════════════
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Page d'accueil
        echo "  <url><loc>" . BASE_URL . "/</loc><priority>1.0</priority></url>\n";
        echo "  <url><loc>" . BASE_URL . "/products</loc><priority>0.9</priority></url>\n";

        // Produits
        $db = \App\Config\Database::getInstance();
        $products = $db->query("SELECT id, updated_at FROM products WHERE is_active = 1")->fetchAll();
        foreach ($products as $p) {
            echo "  <url><loc>" . BASE_URL . "/products/{$p['id']}</loc><lastmod>" 
                . date('Y-m-d', strtotime($p['updated_at'] ?? date('Y-m-d'))) . "</lastmod><priority>0.8</priority></url>\n";
        }

        // Catégories
        $cats = $db->query("SELECT id FROM categories")->fetchAll();
        foreach ($cats as $c) {
            echo "  <url><loc>" . BASE_URL . "/products?category={$c['id']}</loc><priority>0.6</priority></url>\n";
        }

        // Pages CMS
        $pages = $db->query("SELECT slug FROM pages WHERE is_published = 1")->fetchAll();
        foreach ($pages as $pg) {
            echo "  <url><loc>" . BASE_URL . "/page/{$pg['slug']}</loc><priority>0.5</priority></url>\n";
        }

        echo '</urlset>';
        exit;
    }
}

