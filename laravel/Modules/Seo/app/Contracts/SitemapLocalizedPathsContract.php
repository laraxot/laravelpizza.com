<?php

declare(strict_types=1);

namespace Modules\Seo\Contracts;

/**
 * Fonte della sitemap che sa in quali lingue esiste ogni pagina (es. un mercato tradotto solo in it ed en).
 *
 * Senza, ogni percorso finiva in sitemap in tutte le lingue del sito, anche dove la pagina mostra il testo della
 * lingua di riserva (contenuto duplicato sotto `hreflang="de"`). Un percorso assente dalla mappa vale per tutte le lingue.
 */
interface SitemapLocalizedPathsContract extends SitemapPathsContract
{
    /**
     * @return array<string, list<string>> percorso (come in execute()) => lingue in cui e' scritto
     */
    public function writtenLocales(): array;
}
