<?php

declare(strict_types=1);

namespace Modules\Seo\Tests\Feature\IndexNow;

use Modules\Seo\Contracts\SitemapLastModifiedContract;
use Modules\Seo\Contracts\SitemapPathsContract;

/** Fonte di prova: una pagina con data di modifica nota. */
final class IndexNowProbeSource implements SitemapLastModifiedContract, SitemapPathsContract
{
    /** @return list<string> */
    public function execute(): array
    {
        return ['zz-probe/1'];
    }

    /** @return array<string, string> */
    public function lastModified(): array
    {
        return ['zz-probe/1' => '2026-03-01T00:00:00+00:00'];
    }
}
