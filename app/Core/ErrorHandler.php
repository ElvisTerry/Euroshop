<?php
namespace App\Core;

/**
 * Gestion globale des erreurs : journalisation + page 500 propre.
 * - exceptions non attrapées : log + page 500 ;
 * - erreurs fatales : log + page 500 ;
 * - avertissements/notices : log uniquement (PHP garde son comportement normal, affichage en mode debug seulement).
 */
class ErrorHandler
{
    private static bool $handling = false;

    public static function register(): void
    {
        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleError(int $errno, string $errstr, string $errfile = '', int $errline = 0): bool
    {
        // Erreur masquée par l'opérateur @ ou par error_reporting : on ne fait rien
        if (!(error_reporting() & $errno)) {
            return false;
        }
        Logger::warning(self::label($errno) . ' : ' . $errstr, [
            'file' => Logger::relative($errfile) . ':' . $errline,
        ]);
        return false; // PHP poursuit son traitement normal
    }

    public static function handleException(\Throwable $e): void
    {
        Logger::exception($e);
        self::render(
            $e->getMessage(),
            $e->getTraceAsString(),
            get_class($e) . ' dans ' . Logger::relative($e->getFile()) . ':' . $e->getLine()
        );
    }

    public static function handleShutdown(): void
    {
        $err = error_get_last();
        $fatal = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
        if ($err && in_array($err['type'], $fatal, true)) {
            Logger::error('FATAL : ' . $err['message'], [
                'file' => Logger::relative($err['file']) . ':' . $err['line'],
            ]);
            self::render($err['message'], '', 'Erreur fatale dans ' . Logger::relative($err['file']) . ':' . $err['line']);
        }
    }

    // Affiche la page 500 (détails techniques uniquement en mode debug)
    private static function render(string $message, string $trace, string $where): void
    {
        if (self::$handling) {
            return; // évite toute récursion
        }
        self::$handling = true;

        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, "Erreur : {$message}\n{$where}\n");
            return;
        }

        // Supprime la sortie partielle déjà générée
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        $requestId = Logger::requestId();
        $debug = (defined('APP_DEBUG') && APP_DEBUG)
            ? ['message' => $message, 'where' => $where, 'trace' => $trace]
            : null;

        $view = BASE_PATH . '/views/errors/500.php';
        if (is_file($view)) {
            require $view;
        } else {
            echo 'Erreur interne (réf. ' . htmlspecialchars($requestId) . ').';
        }
    }

    private static function label(int $errno): string
    {
        return match ($errno) {
            E_WARNING, E_USER_WARNING, E_CORE_WARNING, E_COMPILE_WARNING => 'Warning',
            E_NOTICE, E_USER_NOTICE                                      => 'Notice',
            E_DEPRECATED, E_USER_DEPRECATED                              => 'Deprecated',
            default                                                      => 'Erreur ' . $errno,
        };
    }
}
