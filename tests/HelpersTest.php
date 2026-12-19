<?php
use App\Core\Csrf;
use App\Core\Logger;

same('&lt;b&gt;', e('<b>'), 'e() échappe le HTML');
same('&quot;x&quot;', e('"x"'), 'e() échappe les guillemets');
same('1 234 ' . CURRENCY, money(1234), 'money() formate en FCFA');
same('0 ' . CURRENCY, money(0), 'money(0)');
same(BASE_URL . '/products', url('/products'), 'url() préfixe BASE_URL');

// Protection CSRF
$_SESSION = [];
$token = Csrf::token();
same(64, strlen($token), 'jeton CSRF de 64 caractères');
same($token, Csrf::token(), 'le jeton est stable dans la session');
$_POST['_csrf'] = $token;
ok(Csrf::verify(), 'jeton valide accepté');
$_POST['_csrf'] = 'faux';
ok(!Csrf::verify(), 'jeton faux refusé');
unset($_POST['_csrf']);
ok(!Csrf::verify(), 'jeton absent refusé');

// Journal : les jetons secrets des URLs sont masqués
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/password/reset/' . str_repeat('a', 64);
Logger::info('test-phase3-journal');
$content = (string) @file_get_contents(BASE_PATH . '/storage/logs/app-' . date('Y-m-d') . '.log');
ok(str_contains($content, 'test-phase3-journal'), 'le journal enregistre le message');
ok(!str_contains($content, str_repeat('a', 64)), 'le jeton secret n\'apparaît pas dans le journal');
