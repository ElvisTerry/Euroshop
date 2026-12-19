<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;

class CouponController extends Controller
{
    public function apply(): void
    {
        $code = trim($_POST['code'] ?? '');
        if (empty($code)) {
            Session::flash('error', 'Veuillez entrer un code.');
            $this->redirect('/cart');
        }

        $cartModel = new Cart();
        $result = $cartModel->applyCoupon($code);

        if ($result['valid']) {
            Session::flash('success', '✓ ' . $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        (new Cart())->removeCoupon();
        Session::flash('success', 'Code promo retiré.');
        $this->redirect('/cart');
    }
}
