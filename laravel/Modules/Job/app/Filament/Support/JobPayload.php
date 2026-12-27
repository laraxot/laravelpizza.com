<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Support;

use Illuminate\Support\Str;

use function Safe\json_decode;

/**
 * Nome leggibile di un job dal suo payload di coda (`displayName`, es. «SendMailJob» con la classe completa nel
 * tooltip): nelle tabelle dei job prima c'erano solo id e date, o colonne `name` che la tabella `jobs` non ha.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
final class JobPayload
{
    /**
     * Classe completa del job, o `null` se il payload non la dice.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function displayName(mixed $payload): ?string
    {
        if (is_string($payload)) {
            try {
                $payload = json_decode($payload, true);
            } catch (\JsonException) {
                return null;
            }
        }
        if (! is_array($payload)) {
            return null;
        }
        $name = $payload['displayName'] ?? $payload['job'] ?? null;

        return is_string($name) && $name !== '' ? $name : null;
    }

    /**
     * Solo il nome della classe («SendMailJob»).
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function shortName(mixed $payload): ?string
    {
        $name = self::displayName($payload);

        return $name === null ? null : class_basename(Str::before($name, '@'));
    }

    /**
     * Prima riga dell'eccezione («TransportException: Connection could not be established…»).
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function exceptionHeadline(?string $exception): ?string
    {
        if ($exception === null || $exception === '') {
            return null;
        }
        $line = Str::of($exception)->before("\n")->trim()->toString();

        return class_basename(Str::before($line, ':')).(str_contains($line, ':') ? ':'.Str::after($line, ':') : '');
    }
}
