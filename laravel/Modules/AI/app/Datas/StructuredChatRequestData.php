<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Spatie\LaravelData\Data;

/**
 * Richiesta generica di risposta strutturata (JSON conforme a uno schema) a un modello.
 *
 * Agnostica: il modulo che la usa decide istruzioni, testo e schema. Esempi: il mercato del giorno
 * in Predict, la classificazione di un ticket in un altro progetto.
 */
final class StructuredChatRequestData extends Data
{
    /**
     * @param  array<string, mixed>  $schema  JSON Schema dell'oggetto atteso (radice "type": "object")
     * @param  list<string>|null  $models  modelli da usare al posto di quelli configurati (il primo e' il principale)
     * @param  bool  $webSearchRequired  con webSearch: true = solo provider con ricerca web (fatti da verificare);
     *                                   false = la ricerca e' un aiuto, un provider senza puo' rispondere lo stesso
     * @param  list<string>|null  $searchQueries  domande per la ricerca gratuita di riserva (Wikipedia); null = le propone il modello
     */
    public function __construct(
        public string $system,
        public string $user,
        public string $schemaName,
        public array $schema,
        public bool $webSearch = false,
        public float $temperature = 0.4,
        public int $maxTokens = 4000,
        public ?array $models = null,
        public ?string $provider = null,
        public bool $webSearchRequired = true,
        public ?array $searchQueries = null,
    ) {}
}
