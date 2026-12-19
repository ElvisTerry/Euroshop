<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Newsletter;

class NewsletterController extends Controller
{
    public function subscribe(): void
    {
        $email = trim($_POST['email'] ?? '');
        $result = (new Newsletter())->subscribe($email);

        Session::flash($result['success'] ? 'success' : 'error', $result['message']);

        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/';
        header('Location: ' . $referer);
        exit;
    }
}
