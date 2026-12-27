<?php

declare(strict_types=1);

namespace Modules\Seo\Contracts;

/**
 * Fonte della sitemap che sa quando ogni pagina e' cambiata davvero (es. un mercato, un articolo, un evento: `updated_at`).
 *
 * Una fonte gia' taggata con SitemapPathsContract::TAG che implementa anche questo contratto da' la data vera di ogni
 * percorso (`<lastmod>`). Google usa `<lastmod>` solo se e' "costantemente e verificabilmente accurato": una data
 * inventata o uguale per tutte le pagine viene ignorata, quindi un percorso senza data vera resta senza `<lastmod>`.
 * `seo:indexnow` usa le stesse date per reinviare solo le pagine cambiate.
 *
 * @see Modules/Seo/docs/adr/0002-search-engine-presence.md
 * @see Modules/Seo/docs/adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md
 */
interface SitemapLastModifiedContract extends SitemapPathsContract
{
    /**
     * @return array<string, string> percorso (come in execute()) => data ISO 8601 (W3C Datetime) dell'ultima modifica
     */
    public function lastModified(): array;
}
