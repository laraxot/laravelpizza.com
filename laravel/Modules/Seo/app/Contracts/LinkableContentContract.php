<?php

declare(strict_types=1);

namespace Modules\Seo\Contracts;

/**
 * Contenuti del sito che vale la pena proporre a chi scrive (report con dati, articoli): li usa l'outreach per
 * scegliere cosa proporre a un contatto. Un modulo li elenca registrando la sua classe sotto il tag:
 * `$this->app->tag([MiaFonte::class], LinkableContentContract::TAG)`. Seo non conosce i modelli degli altri moduli.
 */
interface LinkableContentContract
{
    public const string TAG = 'seo.linkable.content';

    /**
     * @return list<array{title: string, summary: string, url: string}> piu' recenti per primi
     */
    public function execute(string $locale): array;
}
