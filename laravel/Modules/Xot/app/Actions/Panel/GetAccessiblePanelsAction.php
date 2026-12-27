<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Panel;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

/**
 * I pannelli dei moduli (`{modulo}::...`) in cui l'utente puo' entrare, gia' pronti per l'hub di `/admin`:
 * id, titolo e descrizione tradotti dal modulo, icona, URL. Ordine: prima quelli elencati in `xra.admin_hub`, poi
 * gli altri per titolo. Il pannello principale `admin` non e' mai nell'elenco.
 *
 * Testi e icona della scheda da `<modulo>::panel.hub_card.{title,description,icon}`; senza traduzione il titolo e'
 * quello della sidebar (`panelTitle()`), nessuna descrizione e un'icona generica. Chiavi nuove: per gli altri progetti
 * non cambia niente fuori dall'hub.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class GetAccessiblePanelsAction
{
    use QueueableAction;

    /**
     * @return list<array{id: string, title: string, description: string, icon: string, url: string}>
     */
    public function execute(?Authenticatable $user): array
    {
        if (! $user instanceof FilamentUser) {
            return [];
        }

        $panels = [];
        foreach (Filament::getPanels() as $id => $panel) {
            if ($id === 'admin' || ! str_contains($id, '::') || ! $this->canAccess($user, $panel)) {
                continue;
            }

            // Descrizione e icona del modulo valgono per il suo pannello `admin`, non per quelli trasversali.
            $card = Str::after($id, '::') === 'admin' ? Str::before($id, '::').'::panel.hub_card.' : null;
            $panels[] = [
                'id' => $id,
                'title' => self::panelTitle($id),
                'description' => ($card !== null ? $this->translated($card.'description') : null) ?? '',
                'icon' => ($card !== null ? $this->translated($card.'icon') : null) ?? 'heroicon-o-squares-2x2',
                'url' => $panel->getUrl() ?? url($panel->getPath()),
            ];
        }

        $order = array_flip(XotData::make()->admin_hub);
        usort($panels, static function (array $a, array $b) use ($order): int {
            $posA = $order[$a['id']] ?? PHP_INT_MAX;
            $posB = $order[$b['id']] ?? PHP_INT_MAX;

            return $posA === $posB ? strcasecmp($a['title'], $b['title']) : $posA <=> $posB;
        });

        return $panels;
    }

    /**
     * Titolo leggibile del pannello (sidebar e hub): `<modulo>::panel.sidebar_title`, poi `<modulo>::panel.hub_card.title`
     * (solo per `{modulo}::admin`), altrimenti il nome del modulo seguito dal tipo di pannello tradotto
     * (`xot::panel.sidebar_types.<tipo>`).
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public static function panelTitle(string $panelId): string
    {
        $module = Str::before($panelId, '::');
        // Solo per il pannello `admin` del modulo: un pannello trasversale (`roosko::customer`) tiene il suo tipo.
        $keys = Str::after($panelId, '::') === 'admin'
            ? [$module.'::panel.sidebar_title', $module.'::panel.hub_card.title']
            : [$module.'::panel.sidebar_title'];
        foreach ($keys as $key) {
            $custom = __($key);
            if (\is_string($custom) && $custom !== $key && $custom !== '') {
                return $custom;
            }
        }

        $type = Str::after($panelId, '::');
        $typeKey = 'xot::panel.sidebar_types.'.$type;
        $typeLabel = __($typeKey);

        return Str::of($module)->replace('-', ' ')->title()->toString()
            .' · '.(\is_string($typeLabel) && $typeLabel !== $typeKey ? $typeLabel : Str::of($type)->replace('-', ' ')->title()->toString());
    }

    private function canAccess(FilamentUser $user, Panel $panel): bool
    {
        try {
            return $user->canAccessPanel($panel);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    private function translated(string $key): ?string
    {
        $value = __($key);

        return \is_string($value) && $value !== $key && $value !== '' ? $value : null;
    }
}
