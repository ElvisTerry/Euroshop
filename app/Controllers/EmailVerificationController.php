<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Core\Session;
use App\Models\User;
use App\Models\UserToken;

class EmailVerificationController extends Controller
{
    // Génère un lien de vérification et l'envoie ; retourne false si l'envoi échoue
    public static function sendVerificationEmail(array $user): bool
    {
        $raw = (new UserToken())->issue(
            (int) $user['id'],
            UserToken::TYPE_VERIFY,
            UserToken::VERIFY_TTL_MIN,
            $_SERVER['REMOTE_ADDR'] ?? null
        );
        return Mailer::emailVerification($user['email'], $user['name'], BASE_URL . '/email/verify/' . $raw);
    }

    // Valide l'adresse via le lien reçu par email (le jeton n'est pas consommé : les scanners de liens ne le brûlent pas)
    public function verify(string $token): void
    {
        $row  = (new UserToken())->findValid($token, UserToken::TYPE_VERIFY);
        $next = Session::isLoggedIn() ? '/account' : '/login';

        if (!$row) {
            Session::flash('error', 'Lien de vérification invalide ou expiré. Connectez-vous pour en demander un nouveau.');
            $this->redirect($next);
        }

        (new User())->markEmailVerified((int) $row['user_id']);
        Session::flash('success', 'Votre adresse email est confirmée. Merci !');
        $this->redirect($next);
    }

    // Renvoie l'email de vérification à l'utilisateur connecté (limité à 3 par heure)
    public function resend(): void
    {
        $this->requireLogin();
        $this->requireCsrf('/account');

        $userId = (int) Session::userId();
        if (User::isEmailVerified($userId)) {
            Session::flash('success', 'Votre adresse email est déjà confirmée.');
            $this->redirect('/account');
        }

        $user = (new User())->find($userId);
        if (!$user) {
            $this->redirect('/logout');
        }

        $tokens = new UserToken();
        if ($tokens->isRateLimited($userId, UserToken::TYPE_VERIFY, $_SERVER['REMOTE_ADDR'] ?? null)) {
            Session::flash('error', 'Trop de demandes. Réessayez dans une heure.');
            $this->redirect('/account');
        }

        try {
            self::sendVerificationEmail($user);
            Session::flash('success', 'Email de vérification envoyé à ' . $user['email'] . '.');
        } catch (\Throwable $e) {
            error_log('Renvoi vérification email : ' . $e->getMessage());
            Session::flash('error', "L'email n'a pas pu être envoyé. Réessayez plus tard.");
        }
        $this->redirect('/account');
    }
}
