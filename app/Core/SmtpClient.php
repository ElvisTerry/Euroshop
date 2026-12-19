<?php
namespace App\Core;

/**
 * Client SMTP minimal (SSL implicite, STARTTLS, AUTH LOGIN), sans dépendance externe.
 * Compatible Mailpit/MailHog, Gmail (mot de passe d'application), Brevo, Mailjet, etc.
 */
class SmtpClient
{
    /** @var resource|null */
    private $socket = null;

    public function __construct(
        private string $host,
        private int $port,
        private string $encryption = '',   // 'ssl' (port 465), 'tls' (port 587, STARTTLS) ou ''
        private string $username = '',
        private string $password = '',
        private int $timeout = 10
    ) {
    }

    // Envoie un email multipart (texte + HTML) ; retourne ['ok' => bool, 'error' => string]
    public function send(
        string $fromAddress, string $fromName,
        string $toAddress, string $toName,
        string $subject, string $html, string $text
    ): array {
        try {
            $fromAddress = $this->cleanAddress($fromAddress);
            $toAddress   = $this->cleanAddress($toAddress);

            $this->connect();
            $this->handshake();
            $this->command('MAIL FROM:<' . $fromAddress . '>', [250]);
            $this->command('RCPT TO:<' . $toAddress . '>', [250, 251]);
            $this->command('DATA', [354]);
            $message = $this->buildMessage($fromAddress, $fromName, $toAddress, $toName, $subject, $html, $text);
            $this->write($message . ".\r\n");
            $this->expect([250]);
            $this->quit();
            return ['ok' => true, 'error' => ''];
        } catch (\Throwable $e) {
            $this->quit();
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    // Ouvre la connexion (SSL implicite si demandé) et lit l'accueil du serveur
    private function connect(): void
    {
        $scheme  = $this->encryption === 'ssl' ? 'ssl://' : 'tcp://';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
                'peer_name'        => $this->host,
            ],
        ]);

        $this->socket = @stream_socket_client(
            $scheme . $this->host . ':' . $this->port,
            $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $context
        );
        if (!$this->socket) {
            throw new \RuntimeException('Connexion SMTP impossible (' . $errstr . ').');
        }
        stream_set_timeout($this->socket, $this->timeout);
        $this->expect([220]);
    }

    // EHLO, STARTTLS éventuel puis authentification
    private function handshake(): void
    {
        $this->command('EHLO ' . $this->ehloName(), [250]);

        if ($this->encryption === 'tls') {
            $this->command('STARTTLS', [220]);
            if (!@stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new \RuntimeException('Échec de la négociation TLS (STARTTLS).');
            }
            $this->command('EHLO ' . $this->ehloName(), [250]);
        }

        if ($this->username !== '') {
            $this->command('AUTH LOGIN', [334]);
            $this->command(base64_encode($this->username), [334]);
            $this->command(base64_encode($this->password), [235]);
        }
    }

    // Nom envoyé dans EHLO (caractères sûrs uniquement)
    private function ehloName(): string
    {
        $name = preg_replace('/[^A-Za-z0-9.-]/', '', (string) gethostname());
        return $name !== '' ? $name : 'localhost';
    }

    // Construit les en-têtes et le corps MIME (multipart/alternative en base64)
    private function buildMessage(
        string $from, string $fromName, string $to, string $toName,
        string $subject, string $html, string $text
    ): string {
        $domain   = substr((string) strrchr($from, '@'), 1) ?: 'localhost';
        $boundary = 'eshop_' . bin2hex(random_bytes(12));

        $headers = [
            'Date: ' . date('r'),
            'From: ' . $this->formatAddress($fromName, $from),
            'To: ' . $this->formatAddress($toName, $to),
            'Subject: ' . $this->encodeHeader($subject),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        ];

        $body  = '--' . $boundary . "\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($text), 76, "\r\n");
        $body .= '--' . $boundary . "\r\n";
        $body .= "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($html), 76, "\r\n");
        $body .= '--' . $boundary . "--\r\n";

        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }

    // "Nom <adresse>" avec encodage RFC 2047 si nécessaire
    private function formatAddress(string $name, string $address): string
    {
        $name = trim(str_replace(["\r", "\n"], ' ', $name));
        if ($name === '') {
            return '<' . $address . '>';
        }
        return $this->encodeHeader($name, true) . ' <' . $address . '>';
    }

    // Encode un en-tête non ASCII en base64 (RFC 2047) ; protège contre l'injection d'en-têtes
    private function encodeHeader(string $value, bool $isName = false): string
    {
        $value = trim(str_replace(["\r", "\n"], ' ', $value));
        if (preg_match('/[^\x20-\x7E]/', $value)) {
            return '=?UTF-8?B?' . base64_encode($value) . '?=';
        }
        return $isName ? '"' . addcslashes($value, "\"\\") . '"' : $value;
    }

    // Nettoie et valide une adresse email
    private function cleanAddress(string $address): string
    {
        $address = trim(str_replace(["\r", "\n", '<', '>'], '', $address));
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Adresse email invalide : ' . $address);
        }
        return $address;
    }

    // Envoie une commande et vérifie le code de réponse
    private function command(string $command, array $expectedCodes): string
    {
        $this->write($command . "\r\n");
        return $this->expect($expectedCodes);
    }

    // Écrit toutes les données sur la socket
    private function write(string $data): void
    {
        $length  = strlen($data);
        $written = 0;
        while ($written < $length) {
            $n = @fwrite($this->socket, substr($data, $written));
            if ($n === false || $n === 0) {
                throw new \RuntimeException('Écriture SMTP interrompue.');
            }
            $written += $n;
        }
    }

    // Lit une réponse (éventuellement multiligne) et vérifie son code
    private function expect(array $expectedCodes): string
    {
        $response = '';
        $last     = '';
        while (($line = fgets($this->socket, 2048)) !== false) {
            $response .= $line;
            $last      = $line;
            // La dernière ligne d'une réponse est "CODE texte" (espace en 4e position)
            if (preg_match('/^\d{3}( |\r?\n?$)/', $line)) {
                break;
            }
        }
        if ($last === '') {
            throw new \RuntimeException('Aucune réponse du serveur SMTP (délai dépassé).');
        }
        $code = (int) substr($last, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new \RuntimeException('Réponse SMTP inattendue : ' . trim($response));
        }
        return $response;
    }

    // Ferme proprement la connexion
    private function quit(): void
    {
        if (is_resource($this->socket)) {
            @fwrite($this->socket, "QUIT\r\n");
            @fclose($this->socket);
        }
        $this->socket = null;
    }
}
