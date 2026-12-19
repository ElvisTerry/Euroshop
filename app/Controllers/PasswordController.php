<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Core\Session;
use App\Models\User;
use App\Models\UserToken;

class PasswordController extends Controller
{
    // Formulaire "mot de passe oublié"
    public function showForgot(): void
    {
        $this->view('auth.forgot', ['pageTitle' => 'Mot de passe oublié']);
    }

    // Envoie le lien de réinitialisation (réponse identique que le compte existe ou non)
    public function sendLink(): void
    {
        $this->requireCsrf('/password/forgot');

        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Adresse email invalide.');
            $this->redirect('/password/forgot');
        }

        $user = (new User())->findByEmail($email);
        if ($user) {
            $tokens = new UserToken();
            $ip     = $_SERVER['REMOTE_ADDR'] ?? null;

            // Limite anti-abus : au-delà, on n'envoie rien mais la réponse reste identique
            if (!$tokens->isRateLimited((int) $user['id'], UserToken::TYPE_RESET, $ip)) {
                try {
                    $raw = $tokens->issue((int) $user['id'], UserToken::TYPE_RESET, UserToken::RESET_TTL_MIN, $ip);
                    Mailer::passwordReset($user['email'], $user['name'], BASE_URL . '/password/reset/' . $raw);
                } catch (\Throwable $e) {
                    error_log('Réinitialisation mot de passe : ' . $e->getMessage());
                }
            }
        }

        Session::flash('success', "Si un compte existe pour cette adresse, un email contenant un lien de réinitialisation vient d'être envoyé (valable " . UserToken::RESET_TTL_MIN . ' minutes).');
        $this->redirect('/login');
    }

    // Affiche le formulaire de nouveau mot de passe si le lien est valide (le jeton n'est pas consommé ici)
    public function showReset(string $token): void
    {
        if (!(new UserToken())->findValid($token, UserToken::TYPE_RESET)) {
            Session::flash('error', 'Ce lien est invalide ou a expiré. Faites une nouvelle demande.');
            $this->redirect('/password/forgot');
        }
        $this->view('auth.reset', ['token' => $token, 'pageTitle' => 'Nouveau mot de passe']);
    }

    // Enregistre le nouveau mot de passe et consomme le jeton (usage unique)
    public function reset(): void
    {
        $token    = (string) ($_POST['token'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        $this->requireCsrf('/password/forgot');

        $tokens = new UserToken();
        $row    = $tokens->findValid($token, UserToken::TYPE_RESET);
        if (!$row) {
            Session::flash('error', 'Ce lien est invalide ou a expiré. Faites une nouvelle demande.');
            $this->redirect('/password/forgot');
        }

        $back = '/password/reset/' . $token;
        if (mb_strlen($password) < 8) {
            Session::flash('error', 'Mot de passe : 8 caractères minimum.');
            $this->redirect($back);
        }
        if (strlen($password) > 72) {
            Session::flash('error', 'Mot de passe : 72 caractères maximum.');
            $this->redirect($back);
        }
        if ($password !== $confirm) {
            Session::flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect($back);
        }

        // Consommation atomique : un seul des deux envois simultanés peut réussir
        if (!$tokens->consume((int) $row['id'])) {
            Session::flash('error', 'Ce lien a déjà été utilisé. Faites une nouvelle demande.');
            $this->redirect('/password/forgot');
        }

        $userModel = new User();
        $userModel->updatePassword((int) $row['user_id'], $password);
        // Recevoir le lien prouve que la boîte email appartient au titulaire du compte
        $userModel->markEmailVerified((int) $row['user_id']);

        Session::flash('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
        $this->redirect('/login');
    }
}
