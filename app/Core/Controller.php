<?php
namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = BASE_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            die("Vue introuvable : {$viewFile}");
        }
        require BASE_PATH . '/views/layouts/header.php';
        require $viewFile;
        require BASE_PATH . '/views/layouts/footer.php';
    }

    protected function viewAdmin(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = BASE_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            die("Vue introuvable : {$viewFile}");
        }
        require BASE_PATH . '/views/layouts/admin_header.php';
        require $viewFile;
        require BASE_PATH . '/views/layouts/admin_footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    protected function json(array $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Vous devez être connecté.');
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (!Session::isAdmin()) {
            Session::flash('error', 'Accès réservé à l\'administration.');
            $this->redirect('/login');
        }
    }

    // Refuse la requête POST si le jeton CSRF est absent ou faux
    protected function requireCsrf(string $backPath): void
    {
        if (!Csrf::verify()) {
            Session::flash('error', 'Session expirée ou requête invalide. Veuillez réessayer.');
            $this->redirect($backPath);
        }
    }

    // Exige un email confirmé avant de commander (actif seulement si REQUIRE_EMAIL_VERIFICATION = true)
    protected function requireVerifiedEmail(): void
    {
        if (!defined('REQUIRE_EMAIL_VERIFICATION') || !REQUIRE_EMAIL_VERIFICATION) {
            return;
        }
        $this->requireLogin();
        if (!\App\Models\User::isEmailVerified((int) Session::userId())) {
            Session::flash('error', 'Confirmez votre adresse email avant de commander (lien reçu par email, ou bouton « Renvoyer »).');
            $this->redirect('/account');
        }
    }
}
