<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller
{
    public function store(): void
    {
        $this->requireLogin();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $rating    = (int) ($_POST['rating'] ?? 5);
        $title     = trim($_POST['title'] ?? '');
        $comment   = trim($_POST['comment'] ?? '');

        if (!$productId || strlen($comment) < 10) {
            Session::flash('error', 'Le commentaire doit faire au moins 10 caractères.');
            $this->redirect('/products/' . $productId);
        }

        $reviewModel = new Review();
        if ($reviewModel->userHasReviewed(Session::userId(), $productId)) {
            Session::flash('error', 'Vous avez déjà laissé un avis sur ce produit.');
            $this->redirect('/products/' . $productId);
        }

        $reviewModel->create([
            'product_id' => $productId,
            'user_id'    => Session::userId(),
            'rating'     => $rating,
            'title'      => $title,
            'comment'    => $comment,
        ]);

        Session::flash('success', 'Merci ! Votre avis sera publié après validation.');
        $this->redirect('/products/' . $productId);
    }
}


