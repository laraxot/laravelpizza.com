<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Builder;
use Modules\Meetup\Enums\EventAttendanceMode;
use Modules\Meetup\Enums\EventStatus;
use Modules\Meetup\Filament\Resources\PerformerResource\Schemas\PerformerForm;
use Modules\Meetup\Filament\Resources\SponsorResource\Schemas\SponsorForm;
use Modules\Meetup\Filament\Resources\VenueResource\Schemas\VenueForm;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\Policies\MeetupBasePolicy;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\User\Models\User;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Modulo evento a due colonne: a sinistra il contenuto (titolo, descrizione, copertina, relatori e sponsor), a destra
 * il pannello laterale con quando, dove (in presenza / online / mista, con i campi che servono a quella modalita') e
 * pubblicazione (stato, stato schema.org, lingua, posti). Date in formato italiano, senza i picker nativi del browser.
 * Il super-admin sceglie anche l'organizzatore.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
class EventForm extends XotBaseResourceForm
{
    /**
     * Tre colonne da `lg` in su (contenuto 2, laterale 1); sotto, una colonna sola.
     */
    public function getFormColumns(): int
    {
        return 3;
    }

    /**
     * @return array<int|string, Component>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     * @see Modules/Meetup/docs/back-office-authorization.md
     * @see Modules/UI/docs/media-upload.md
     */
    public function getFormSchema(): array
    {
        return [
            'main' => Group::make([
                'details' => Section::make('details')
                    ->schema([
                        'title' => TextInput::make('title')->required()->maxLength(255),
                        'description' => Textarea::make('description')->maxLength(65535)->rows(6)->autosize(),
                        // Dentro SafeImageUpload la chiave automatica sarebbe del modulo UI: etichetta esplicita del form evento.
                        'cover_image' => SafeImageUpload::make('cover_image')
                            ->label(__('meetup::event_form.fields.cover_image.label'))
                            ->helperText(__('meetup::event_form.fields.cover_image.helper_text'))
                            ->disk('public')
                            ->directory('events')
                            ->imageEditor(),
                    ]),
                // PRD FR-2: relatori e sponsor collegati all'evento.
                'people' => Section::make('people')
                    ->schema([
                        'performers' => Select::make('performers')
                            ->relationship('performers', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->createOptionForm(app(PerformerForm::class)->getFormSchema()),
                        'sponsors' => Select::make('sponsors')
                            ->relationship('sponsors', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->createOptionForm(app(SponsorForm::class)->getFormSchema()),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])->columnSpan(['lg' => 2]),

            'side' => Group::make([
                'when' => Section::make('when')
                    ->schema([
                        'start_date' => self::dateTimePicker('start_date')->required(),
                        // PRD FR-1: la fine viene dopo l'inizio.
                        'end_date' => self::dateTimePicker('end_date')->required()->after('start_date'),
                    ]),
                'where' => Section::make('where')
                    ->schema([
                        'event_attendance_mode' => ToggleButtons::make('event_attendance_mode')
                            ->options(EventAttendanceMode::class)
                            ->default(EventAttendanceMode::OFFLINE->value)
                            ->inline()
                            ->live()
                            ->required(),
                        // Sede strutturata (indirizzo, mappa, JSON-LD); si puo' crearne una nuova senza lasciare il form.
                        'location_id' => Select::make('location_id')
                            ->relationship('venue', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm(app(VenueForm::class)->getFormSchema())
                            ->visible(static fn (Get $get): bool => ! self::isMode($get, EventAttendanceMode::ONLINE)),
                        // Citta' obbligatoria solo per un evento in presenza senza sede salvata.
                        'location' => TextInput::make('location')
                            ->maxLength(255)
                            ->required(static fn (Get $get): bool => blank($get('location_id')) && ! self::isMode($get, EventAttendanceMode::ONLINE)),
                        'url' => TextInput::make('url')
                            ->url()
                            ->maxLength(2048)
                            ->prefixIcon('heroicon-m-link')
                            ->required(static fn (Get $get): bool => self::isMode($get, EventAttendanceMode::ONLINE))
                            ->visible(static fn (Get $get): bool => ! self::isMode($get, EventAttendanceMode::OFFLINE)),
                    ]),
                'publish' => Section::make('publish')
                    ->schema([
                        'status' => ToggleButtons::make('status')
                            ->options([
                                'draft' => __('meetup::event_form.fields.status.options.draft'),
                                'published' => __('meetup::event_form.fields.status.options.published'),
                                'cancelled' => __('meetup::event_form.fields.status.options.cancelled'),
                            ])
                            ->colors(['draft' => 'gray', 'published' => 'success', 'cancelled' => 'danger'])
                            ->icons(['draft' => 'heroicon-m-pencil', 'published' => 'heroicon-m-globe-alt', 'cancelled' => 'heroicon-m-x-circle'])
                            ->default('draft')
                            ->inline()
                            ->required(),
                        'event_status' => Select::make('event_status')
                            ->options(self::eventStatusOptions())
                            ->default(EventStatus::SCHEDULED->value)
                            ->selectablePlaceholder(false),
                        'in_language' => Select::make('in_language')
                            ->options(['it' => 'Italiano', 'en' => 'English'])
                            ->default('it')
                            ->selectablePlaceholder(false),
                        'organizer_id' => self::organizerField(),
                        // PRD FR-1: un evento non si salva senza una capienza valida.
                        'max_attendees' => TextInput::make('max_attendees')->numeric()->integer()->minValue(1)->required()->default(100),
                        // Contatore denormalizzato gestito solo dalle Action di iscrizione: in sola lettura, e solo in modifica.
                        'attendees_count' => TextEntry::make('attendees_count')
                            ->state(static fn (?Event $record): string => $record === null ? '0' : $record->attendees_count.' / '.$record->max_attendees)
                            ->hiddenOn('create'),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ];
    }

    /**
     * Picker non nativo: il formato dei picker del browser dipende dalla lingua del browser (mm/dd/yyyy, 07:00 PM),
     * non da quella del pannello.
     */
    private static function dateTimePicker(string $name): DateTimePicker
    {
        return DateTimePicker::make($name)
            ->native(false)
            ->displayFormat('d/m/Y H:i')
            ->seconds(false)
            ->firstDayOfWeek(1);
    }

    /**
     * Solo il super-admin sceglie chi organizza l'evento (e quindi chi lo vede nel pannello); per gli altri il campo non
     * c'e' e CreateEventAction mette l'utente corrente.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    private static function organizerField(): Select
    {
        return Select::make('organizer_id')
            ->options(static fn (?Event $record): array => self::organizerOptions($record))
            ->searchable()
            ->visible(static fn (): bool => Filament::auth()->user()?->hasRole('super-admin') === true);
    }

    /**
     * Utenti con un ruolo da organizzatore, piu' l'organizzatore attuale dell'evento (puo' essere il super-admin).
     *
     * @return array<string, string>
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    private static function organizerOptions(?Event $record): array
    {
        $options = [];
        $users = User::query()
            ->whereHas('roles', static fn (Builder $query): Builder => $query->whereIn('name', MeetupBasePolicy::ORGANIZER_ROLES))
            ->when($record?->organizer_id !== null, static fn (Builder $query): Builder => $query->orWhere('id', $record?->organizer_id))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        foreach ($users as $user) {
            $options[(string) $user->id] = (string) ($user->name ?? $user->email);
        }

        return $options;
    }

    private static function isMode(Get $get, EventAttendanceMode $mode): bool
    {
        $value = $get('event_attendance_mode');

        return ($value instanceof EventAttendanceMode ? $value->value : $value) === $mode->value;
    }

    /**
     * Gli stati schema.org che un organizzatore imposta davvero (programmato, rinviato, riprogrammato, spostato online,
     * annullato); gli altri casi dell'enum servono al sito, non al modulo.
     *
     * @return array<string, string>
     */
    private static function eventStatusOptions(): array
    {
        $options = [];
        foreach ([EventStatus::SCHEDULED, EventStatus::POSTPONED, EventStatus::RESCHEDULED, EventStatus::MOVED_ONLINE, EventStatus::CANCELLED] as $case) {
            $options[$case->value] = $case->getLabel();
        }

        return $options;
    }
}
