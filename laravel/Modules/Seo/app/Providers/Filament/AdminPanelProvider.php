<?php

declare(strict_types=1);

namespace Modules\Seo\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

/**
 * Pannello /seo/admin: impostazioni SEO, post per i canali ufficiali, outreach. Prima Seo non aveva un pannello e
 * le sue pagine Filament (Dashboard, SettingPage) non erano raggiungibili.
 */
class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Seo';
}
