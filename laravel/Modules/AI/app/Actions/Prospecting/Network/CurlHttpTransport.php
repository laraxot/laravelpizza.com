<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting\Network;

use CurlHandle;
use Modules\AI\Contracts\HttpTransportContract;
use RuntimeException;
use Safe\Exceptions\CurlException;

use function Safe\curl_exec;
use function Safe\curl_getinfo;
use function Safe\curl_init;
use function Safe\curl_setopt;

/**
 * One GET, connection pinned with CURLOPT_RESOLVE to the IP validated by the caller,
 * no proxy (a proxy would re-resolve the host and defeat the pinning), no redirects, no cookies.
 */
final class CurlHttpTransport implements HttpTransportContract
{
    private const int CONNECT_TIMEOUT = 5;

    /**
     * @return array{status: int, headers: array<string, string>, body: string, seconds: float}
     */
    public function get(string $url, string $host, int $port, string $ip, int $maxBytes, int $timeout, string $userAgent): array
    {
        if (! function_exists('curl_init')) {
            throw new RuntimeException('Recupero pagina non disponibile: estensione curl mancante.');
        }

        if ($url === '') {
            throw new RuntimeException('Recupero pagina non riuscito: URL vuoto.');
        }
        try {
            $handle = curl_init();
        } catch (CurlException) {
            throw new RuntimeException('Recupero pagina non riuscito: impossibile inizializzare curl.');
        }

        $pinnedIp = str_contains($ip, ':') ? '['.$ip.']' : $ip;
        /** @var array<string, string> $headers */
        $headers = [];
        $body = '';
        $tooLarge = false;

        // Niente proxy d'ambiente: il collegamento deve andare all'IP verificato. Gzip ammesso, byte contati decompressi.
        $options = [
            CURLOPT_PROXY => '',
            CURLOPT_ENCODING => '',
            CURLOPT_URL => $url,
            CURLOPT_RESOLVE => [$host.':'.$port.':'.$pinnedIp],
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_HTTPGET => true,
            CURLOPT_CONNECTTIMEOUT => min(self::CONNECT_TIMEOUT, $timeout),
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_HTTPHEADER => ['Accept: text/html, application/xhtml+xml;q=0.9'],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $ch, string $line) use (&$headers, &$tooLarge, $maxBytes): int {
                if (str_starts_with($line, 'HTTP/')) {
                    $headers = [];

                    return strlen($line);
                }
                $separator = strpos($line, ':');
                if ($separator !== false) {
                    $name = strtolower(trim(substr($line, 0, $separator)));
                    $value = trim(substr($line, $separator + 1));
                    $headers[$name] = $value;
                    if ($name === 'content-length' && ctype_digit($value) && (int) $value > $maxBytes) {
                        $tooLarge = true;

                        return 0;
                    }
                }

                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function (CurlHandle $ch, string $chunk) use (&$body, &$tooLarge, $maxBytes): int {
                if (strlen($body) + strlen($chunk) > $maxBytes) {
                    $tooLarge = true;

                    return 0;
                }
                $body .= $chunk;

                return strlen($chunk);
            },
        ];
        // Safe\curl_setopt: un'opzione rifiutata e' un'eccezione, non un false ignorato.
        foreach ($options as $option => $value) {
            curl_setopt($handle, $option, $value);
        }

        try {
            curl_exec($handle);
        } catch (CurlException) {
            throw new RuntimeException($tooLarge
                ? 'Pagina troppo grande: superato il limite di byte consentito.'
                : 'Recupero pagina non riuscito (errore di rete curl '.curl_errno($handle).').');
        }
        if ($tooLarge) {
            throw new RuntimeException('Pagina troppo grande: superato il limite di byte consentito.');
        }

        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $seconds = curl_getinfo($handle, CURLINFO_TOTAL_TIME);

        return [
            'status' => is_int($status) ? $status : 0,
            'headers' => $headers,
            'body' => $body,
            'seconds' => is_float($seconds) ? $seconds : 0.0,
        ];
    }
}
