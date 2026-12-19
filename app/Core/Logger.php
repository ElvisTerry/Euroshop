<?php
namespace App\Core;

/**
 * Journal applicatif : storage/logs/app-AAAA-MM-JJ.log (un fichier par jour, 30 jours conservés).
 * Chaque ligne porte un identifiant de requête (#abcd1234) affiché aussi sur la page d'erreur,
 * pour retrouver facilement l'incident signalé par un utilisateur. Le journal ne lève jamais d'exception.
 */
class Logger
{
    private static ?string $requestId = null;

    // Identifiant court propre à la requête en cours
    public static function requestId(): string
    {
        if (self::$requestId === null) {
            self::$requestId = bin2hex(random_bytes(4));
        }
        return self::$requestId;
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    public static function warning(string $message, array $context = []): void
    {
        self::write('WARN', $message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    // Journalise une exception avec sa localisation et le début de sa trace
    public static function exception(\Throwable $e): void
    {
        self::write('ERROR', get_class($e) . ' : ' . $e->getMessage(), [
            'file'  => self::relative($e->getFile()) . ':' . $e->getLine(),
            'trace' => mb_substr($e->getTraceAsString(), 0, 1800),
        ]);
    }

    // Chemin relatif au projet (évite d'exposer l'arborescence du serveur)
    public static function relative(string $path): string
    {
        return str_replace('\\', '/', str_replace(BASE_PATH, '', $path));
    }

    private static function write(string $level, string $message, array $context): void
    {
        try {
            $dir = BASE_PATH . '/storage/logs';
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }

            $uri = ($_SERVER['REQUEST_METHOD'] ?? 'CLI') . ' ' . ($_SERVER['REQUEST_URI'] ?? '-');
            // Les jetons secrets présents dans les URLs ne doivent jamais être écrits dans les logs
            $uri  = preg_replace('#/(reset|verify)/[a-f0-9]{64}#i', '/$1/[masqué]', $uri);
            $user = $_SESSION['user_id'] ?? '-';

            // Une entrée = une ligne (empêche l'injection de fausses lignes de log)
            $message = str_replace(["\r", "\n"], ' ', $message);
            $ctx = $context
                ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR)
                : '';
            $ctx = str_replace(["\r", "\n"], ' ', (string) $ctx);

            $line = sprintf("[%s] %s #%s user=%s %s | %s%s\n", date('Y-m-d H:i:s'), $level, self::requestId(), $user, $uri, $message, $ctx);
            @file_put_contents($dir . '/app-' . date('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);

            if (random_int(1, 100) === 1) {
                self::purge($dir);
            }
        } catch (\Throwable $e) {
            // Le journal ne doit jamais casser l'application
        }
    }

    // Supprime les journaux de plus de 30 jours
    private static function purge(string $dir): void
    {
        foreach (glob($dir . '/app-*.log') ?: [] as $file) {
            if (@filemtime($file) < time() - 30 * 86400) {
                @unlink($file);
            }
        }
    }
}
