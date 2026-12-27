<?php

declare(strict_types=1);

namespace Modules\AI\Contracts;

/**
 * Facoltativo, accanto ad {@see AiActionHandlerContract}: nome leggibile del tipo di proposta
 * (es. "Risultato di un mercato") mostrato nel pannello al posto della chiave tecnica.
 * Gli handler che non lo implementano mostrano la chiave (`type()`), come prima.
 */
interface AiActionHandlerLabelContract
{
    public function label(): string;
}
