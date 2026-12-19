<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class SearchController extends Controller
{
    public function suggest(): void
    {
        $q = trim($_GET['q'] ?? '');
        if (mb_strlen($q) < 2) {
            $this->json(['results' => []]);
        }

        $productModel = new Product();
        $products = $productModel->paginateWithImages(6, 0, null, $q);

        $results = [];
        foreach ($products as $p) {
            $results[] = [
                'id'    => (int) $p['id'],
                'name'  => $p['name'],
                'price' => formatPrice((float) $p['price']),
                'image' => !empty($p['main_image'])
                    ? UPLOAD_URL . '/' . $p['main_image']
                    : null,
                'category' => $p['category_name'] ?? '',
            ];
        }
        $this->json(['results' => $results, 'query' => $q]);
    }
}

