<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Address;

class AddressController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $addressModel = new Address();
        $cartModel    = new Cart();
        $cart         = $cartModel->current();

        $this->view('account.addresses', [
            'addresses' => $addressModel->byUser(Session::userId()),
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => 'Mes adresses',
        ]);
    }

    public function save(): void
    {
        $this->requireLogin();
        $model = new Address();
        $id    = (int) ($_POST['id'] ?? 0);

        $data = [
            'label'       => trim($_POST['label']       ?? 'Mon adresse'),
            'full_name'   => trim($_POST['full_name']   ?? ''),
            'phone'       => trim($_POST['phone']       ?? ''),
            'address'     => trim($_POST['address']     ?? ''),
            'city'        => trim($_POST['city']        ?? ''),
            'postal_code' => trim($_POST['postal_code'] ?? ''),
            'country'     => trim($_POST['country']     ?? 'Cameroun'),
            'is_default'  => !empty($_POST['is_default']),
        ];

        if (!$data['full_name'] || !$data['phone'] || !$data['address'] || !$data['city']) {
            Session::flash('error', 'Veuillez remplir tous les champs obligatoires.');
            $this->redirect('/account/addresses');
        }

        if ($id) {
            $model->update($id, Session::userId(), $data);
            Session::flash('success', 'Adresse mise à jour.');
        } else {
            $model->create(Session::userId(), $data);
            Session::flash('success', 'Adresse ajoutée.');
        }
        $this->redirect('/account/addresses');
    }

    public function delete(): void
    {
        $this->requireLogin();
        $id = (int) ($_POST['id'] ?? 0);
        // Vérifier que l'adresse appartient bien à l'utilisateur
        $stmt = \App\Config\Database::getInstance()->prepare("SELECT user_id FROM addresses WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() == Session::userId()) {
            (new Address())->delete($id);
            Session::flash('success', 'Adresse supprimée.');
        }
        $this->redirect('/account/addresses');
    }
}
