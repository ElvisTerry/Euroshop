<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;
use App\Models\Cart;

class AuthController extends Controller
{
    // Formulaire de connexion
    public function showLogin(): void
    {
        $this->view('auth.login', ['pageTitle' => 'Connexion']);
    }

    // Traite la connexion
    public function login(): void
    {
        $this->requireCsrf('/login');

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            Session::flash('error', 'Email et mot de passe requis.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Identifiants incorrects.');
            $this->redirect('/login');
        }

        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Fusionner le panier invité (avant le changement d'identifiant de session, qui sert à le retrouver)
        (new Cart())->mergeGuestCart((int) $user['id']);

        // Nouvel identifiant de session après connexion : empêche la fixation de session
        session_regenerate_id(true);

        Session::flash('success', 'Bienvenue, ' . $user['name'] . ' !');
        $this->redirect($user['role'] === 'admin' ? '/admin' : '/');
    }

    // Formulaire d'inscription
    public function showRegister(): void
    {
        $this->view('auth.register', ['pageTitle' => 'Inscription']);
    }

    // Traite l'inscription et envoie l'email de vérification
    public function register(): void
    {
        $this->requireCsrf('/register');

        $name     = trim($_POST['name'] ?? '');
        $email    = mb_strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        $errors = [];
        if (mb_strlen($name) < 2)                          $errors[] = 'Nom invalide.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))    $errors[] = 'Email invalide.';
        if (mb_strlen($password) < 8)                      $errors[] = 'Mot de passe : 8 caractères minimum.';
        if (strlen($password) > 72)                        $errors[] = 'Mot de passe : 72 caractères maximum.';
        if ($password !== $confirm)                        $errors[] = 'Les mots de passe ne correspondent pas.';

        $userModel = new User();
        if ($email && $userModel->findByEmail($email)) {
            $errors[] = 'Cet email est déjà utilisé.';
        }

        if ($errors) {
            Session::flash('error', implode(' ', $errors));
            Session::set('old_input', ['name' => $name, 'email' => $email]);
            $this->redirect('/register');
        }

        $userId = $userModel->create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
        ]);

        $user = $userModel->find($userId);
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        (new Cart())->mergeGuestCart((int) $user['id']);
        session_regenerate_id(true);

        // Email de vérification : un échec d'envoi ne doit jamais empêcher l'inscription
        try {
            EmailVerificationController::sendVerificationEmail($user);
        } catch (\Throwable $e) {
            error_log('Email de vérification (inscription) : ' . $e->getMessage());
        }

        Session::flash('success', 'Compte créé avec succès ! Un email de confirmation vous a été envoyé.');
        $this->redirect('/');
    }

    // Déconnexion
    public function logout(): void
    {
        session_destroy();
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}
