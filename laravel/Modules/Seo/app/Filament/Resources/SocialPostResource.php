<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources;

use Modules\Seo\Filament\Resources\SocialPostResource\Pages\EditSocialPost;
use Modules\Seo\Filament\Resources\SocialPostResource\Pages\ListSocialPosts;
use Modules\Seo\Models\SocialPost;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Post per i canali ufficiali: bozze scritte dall'AI, che una persona corregge e approva prima della pubblicazione.
 */
class SocialPostResource extends XotBaseResource
{
    protected static ?string $model = SocialPost::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    /** Le bozze le prepara l'AI quando esce un contenuto; qui si correggono e si approvano. */
    public static function canCreate(): bool
    {
        return false;
    }

    /** @return array<string, mixed> */
    public static function getPages(): array
    {
        return [
            'index' => ListSocialPosts::route('/'),
            'edit' => EditSocialPost::route('/{record}/edit'),
        ];
    }
}
