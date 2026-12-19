<?php
// =====================================================
// Lanceur de tests EuroShop (sans dépendance)
// Usage, depuis la racine du projet :   php tests/run.php
// Ces tests ne touchent pas à la base de données.
// =====================================================
require __DIR__ . '/../config.php';

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) return;
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($file)) require $file;
});

$GLOBALS['t_passed'] = 0;
$GLOBALS['t_failed'] = 0;

// Vérifie qu'une condition est vraie
function ok(bool $condition, string $label): void
{
    if ($condition) {
        $GLOBALS['t_passed']++;
        echo "  ✓ $label\n";
    } else {
        $GLOBALS['t_failed']++;
        echo "  ✗ ÉCHEC : $label\n";
    }
}

// Vérifie l'égalité stricte de deux valeurs
function same($expected, $actual, string $label): void
{
    ok($expected === $actual, $label . ($expected === $actual ? '' : ' (attendu : ' . var_export($expected, true) . ', obtenu : ' . var_export($actual, true) . ')'));
}

foreach (glob(__DIR__ . '/*Test.php') as $file) {
    echo "\n# " . basename($file) . "\n";
    require $file;
}

echo "\n{$GLOBALS['t_passed']} réussis, {$GLOBALS['t_failed']} échec(s)\n";
exit($GLOBALS['t_failed'] > 0 ? 1 : 0);
