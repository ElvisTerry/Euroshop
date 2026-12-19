<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Mailer;
use App\Core\Validator;
use App\Models\Contact;
use App\Models\Cart;

class ContactController extends Controller
{
    public function index(): void
    {
        $cartModel = new Cart();
        $cart = $cartModel->current();

        $this->view('contact', [
            'cartCount' => $cartModel->countItems((int) $cart['id']),
            'pageTitle' => 'Contact',
        ]);
    }

    public function send(): void
    {
        $v = Validator::make($_POST)
            ->required('name', 'Le nom')->min('name', 'Le nom', 2)->max('name', 'Le nom', 100)
            ->required('email', "L'email")->email('email', "L'email")
            ->required('subject', 'Le sujet')->min('subject', 'Le sujet', 3)->max('subject', 'Le sujet', 150)
            ->required('message', 'Le message')->min('message', 'Le message', 10)->max('message', 'Le message', 5000);

        if ($v->fails()) {
            Session::flash('error', $v->all());
            Session::set('contact_old', $_POST);
            $this->redirect('/page/contact');
        }

        $name    = $v->get('name');
        $email   = $v->get('email');
        $subject = $v->get('subject');
        $message = $v->get('message');

        (new Contact())->create([
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message,
        ]);

        // Email de confirmation au client
        Mailer::send(
            $email,
            'Nous avons bien reçu votre message',
            '<h2 style="margin-top:0">Bonjour ' . htmlspecialchars($name) . ',</h2>' .
            '<p>Nous avons bien reçu votre message et vous répondrons dans les plus brefs délais (sous 24 à 48 heures).</p>' .
            '<p><strong>Votre message :</strong></p>' .
            '<blockquote style="border-left:3px solid #eee;margin:0;padding-left:16px;color:#666">' .
            nl2br(htmlspecialchars($message)) . '</blockquote>' .
            '<p style="margin-top:24px">Cordialement,<br>L\'équipe ' . APP_NAME . '</p>',
            $name
        );

        Session::flash('success', '✓ Votre message a bien été envoyé. Nous vous répondrons sous 24 à 48 heures.');
        $this->redirect('/page/contact');
    }
}
