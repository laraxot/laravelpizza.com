<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources;

use Modules\Seo\Filament\Resources\OutreachContactResource\Pages\CreateOutreachContact;
use Modules\Seo\Filament\Resources\OutreachContactResource\Pages\EditOutreachContact;
use Modules\Seo\Filament\Resources\OutreachContactResource\Pages\ListOutreachContacts;
use Modules\Seo\Models\OutreachContact;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Outreach: contatti inseriti a mano, bozza dell'email dall'AI, invio dalla casella di chi scrive, esito e link ottenuto.
 */
class OutreachContactResource extends XotBaseResource
{
    protected static ?string $model = OutreachContact::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    /** @return array<string, mixed> */
    public static function getPages(): array
    {
        return [
            'index' => ListOutreachContacts::route('/'),
            'create' => CreateOutreachContact::route('/create'),
            'edit' => EditOutreachContact::route('/{record}/edit'),
        ];
    }
}
