<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;

/**
 * Debito di governance dichiarato dal progetto ospite, non dal modulo.
 *
 * I test di governance di Xot (niente Services, niente Livewire nei moduli, docs agnostiche, ADR numerati...) girano in
 * ogni progetto che usa i moduli condivisi. Dove la copia dei moduli di un progetto e' indietro rispetto ai repository
 * `module_*_fila5`, le violazioni sono debito noto di quel progetto: si elencano, voce per voce, in
 * `docs/quality/governance-baseline.json` alla radice del repository ospite. Senza quel file vale il default scritto nel
 * test (di solito zero): i progetti che non dichiarano nulla si comportano come prima.
 *
 * Il debito puo' solo scendere: una violazione nuova fa fallire il test, e cosi' una voce che non viola piu' (va tolta).
 *
 * @see Modules/Xot/docs/governance-baseline.md
 */
final class GovernanceBaseline
{
    /** @var array<string, mixed>|null */
    private static ?array $data = null;

    public static function path(): string
    {
        return dirname(__DIR__, 5).'/docs/quality/governance-baseline.json';
    }

    /**
     * Voci ammesse per una regola (lista di stringhe confrontate esattamente con gli offender del test).
     * Con il file del progetto vale solo il file (regola assente = nessun debito); senza, `$default`.
     *
     * @param  list<string>  $default
     * @return list<string>
     */
    public static function entries(string $rule, array $default = []): array
    {
        if (! is_file(self::path())) {
            return $default;
        }

        $rules = self::data()['rules'] ?? [];
        $entries = is_array($rules) && isset($rules[$rule]) && is_array($rules[$rule]) ? ($rules[$rule]['entries'] ?? []) : [];

        return is_array($entries) ? array_values(array_filter($entries, is_string(...))) : [];
    }

    /**
     * Soglia numerica del progetto (tetto o minimo di una regola a conteggio); `$default` se il progetto non la dichiara.
     */
    public static function number(string $rule, int $default): int
    {
        $ceilings = self::data()['ceilings'] ?? [];
        $value = is_array($ceilings) && isset($ceilings[$rule]) && is_array($ceilings[$rule]) ? ($ceilings[$rule]['value'] ?? null) : null;

        return is_int($value) ? $value : $default;
    }

    /**
     * Le violazioni trovate devono essere esattamente il debito dichiarato: niente di nuovo, niente di gia' risolto.
     *
     * @param  list<string>  $offenders
     * @param  list<string>  $default  debito ammesso quando il progetto non ha il file di baseline
     */
    public static function assertWithin(string $rule, array $offenders, string $message = '', array $default = []): void
    {
        $allowed = self::entries($rule, $default);
        $new = array_values(array_diff($offenders, $allowed));
        $fixed = array_values(array_diff($allowed, $offenders));
        sort($new);
        sort($fixed);

        Assert::assertSame([], $new, trim($message."\nViolazioni nuove (regola {$rule}); il debito noto e' in docs/quality/governance-baseline.json"));
        Assert::assertSame([], $fixed, "Voci risolte: toglile da docs/quality/governance-baseline.json (regola {$rule})");
    }

    /**
     * @return array<string, mixed>
     */
    private static function data(): array
    {
        if (self::$data !== null) {
            return self::$data;
        }

        $path = self::path();
        if (! is_file($path)) {
            return self::$data = [];
        }

        $decoded = json_decode(file_get_contents($path), true);

        /** @var array<string, mixed> $data */
        $data = is_array($decoded) ? $decoded : [];

        return self::$data = $data;
    }
}
