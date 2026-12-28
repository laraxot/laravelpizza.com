<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Spatie\LaravelData\Data;

/**
 * Risposta strutturata gia' decodificata e controllata (chiavi obbligatorie dello schema presenti).
 */
final class StructuredChatResultData extends Data
{
    /**
     * @param  array<string, mixed>  $data  oggetto JSON restituito dal modello
     * @param  list<array{url: string, title: string}>  $citations  pagine citate dalla ricerca web
     * @param  array<string, mixed>  $usage  token e costi riportati dal provider
     * @param  string|null  $grounding  da dove vengono i fatti: `web` (ricerca web del provider), `wikipedia`
     *                                  (ricerca gratuita di riserva, estratti nel prompt) o null (nessuna ricerca)
     * @param  list<array{url: string, title: string, text: string}>  $evidence  estratti dati al modello (solo grounding
     *                                                                           `wikipedia`): chi chiama può controllare che la risposta li usi
     */
    public function __construct(
        public array $data,
        public string $model,
        public array $citations = [],
        public array $usage = [],
        public ?string $grounding = null,
        public array $evidence = [],
    ) {}
}
