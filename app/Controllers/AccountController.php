<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;
use App\Models\Order;
use App\Models\Cart;

class AccountController extends Controller
{
    public function dashboard(): void
{
    $this->requireLogin();
    $userModel    = new User();
    $orderModel   = new Order();
    $addressModel = new Address();
    $cartModel    = new Cart();

    $user = $userModel->find(Session::userId());
    $cart = $cartModel->current();

    $this->view('account.dashboard', [
        'user'        => $user,
        'orders'      => $orderModel->byUser(Session::userId()),
        'addresses'   => $addressModel->byUser(Session::userId()),
        'cartCount'   => $cartModel->countItems((int) $cart['id']),
        'pageTitle'   => 'Mon compte',
    ]);
}


    public function update(): void
    {
        $this->requireLogin();
        $userModel = new User();
        $userModel->update(Session::userId(), [
            'name'        => trim($_POST['name']        ?? ''),
            'phone'       => trim($_POST['phone']       ?? ''),
            'address'     => trim($_POST['address']     ?? ''),
            'city'        => trim($_POST['city']        ?? ''),
            'postal_code' => trim($_POST['postal_code'] ?? ''),
            'country'     => trim($_POST['country']     ?? 'France'),
        ]);
        Session::set('user_name', trim($_POST['name'] ?? ''));
        Session::flash('success', 'Profil mis à jour.');
        $this->redirect('/account');
    }
}
