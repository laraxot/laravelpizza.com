<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Arr\SaveArrayAction;
use Modules\Xot\Actions\Trans\ShouldWriteMissingTranslationsAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scrive una chiave nel file di lingua del modulo: `execute()` per le chiavi mancanti (solo dove l'interruttore lo
 * permette), `persist()` per il salvataggio voluto dal pannello di traduzione.
 *
 * @see Modules/Lang/docs/translation-files.md
 * @see Modules/Xot/docs/auto-label-write.md
 *
 * @contract docs/contracts/save-trans-action.md
 */
class SaveTransAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>|int|string|Htmlable|null  $data
     */
    public function execute(string $key, int|string|array|Htmlable|null $data): void
    {
        // Scrivere la chiave mancante aiuta chi sviluppa e rovina i test e la produzione: la suite
        // riscriverebbe i file di lingua dell'albero di lavoro, e in produzione un file riscritto a meta'
        // manda in 500 ogni pagina che lo carica (C-05, DCP-282). La decisione sta in un solo punto,
        // ShouldWriteMissingTranslationsAction (Xot): mai in produzione, mai sotto test, poi
        // `xot.auto_label.write`, poi la chiave storica `lang.save_missing_translations`, altrimenti solo in `local`.
        if (! app(ShouldWriteMissingTranslationsAction::class)->execute()) {
            return;
        }

        $this->persist($key, $data);
    }

    /**
     * Scrive davvero nel file di lingua, senza il filtro sulle chiavi mancanti.
     * Lo usa il pannello Lang quando il traduttore preme "Salva": li' la scrittura e'
     * voluta anche in produzione (prima il salvataggio era ignorato fuori da `local`).
     *
     * @param  array<string, mixed>|int|string|Htmlable|null  $data
     */
    public function persist(string $key, int|string|array|Htmlable|null $data): void
    {
        // Chiave senza nome file (`modulo::` o `modulo::.x`): GetTransPathAction darebbe `lang/it/.php`,
        // un file che nessun `trans()` legge. Segnalarlo e non scrivere (era successo in 14 moduli).
        if (Str::of($key)->after('::')->before('.')->toString() === '') {
            report(new \InvalidArgumentException('Chiave di lingua senza nome file: '.$key));

            return;
        }

        $cont = [];

        $filename = app(GetTransPathAction::class)->execute($key);

        if (! File::exists($filename)) {
            app(SaveArrayAction::class)->execute(
                data: $cont,
                filename: $filename,
            );
        }

        try {
            $cont = File::getRequire($filename);
        } catch (\Exception $e) {
            // File di lingua illeggibile: segnalarlo e non riscriverlo, altrimenti
            // il salvataggio sotto lo sostituirebbe con la sola chiave nuova.
            report($e);

            return;
        }

        if (! is_array($cont)) {
            $cont = [];
        }

        $piece = implode('.', array_slice(explode('.', $key), 1));
        if ($piece !== '') {
            Arr::set($cont, $piece, $data);
        } else {
            $cont = $data;
        }

        if (! is_array($cont)) {
            throw new \Exception('Error in SaveTransAction');
        }

        /** @var array<string, mixed> $saveData */
        $saveData = $cont;

        app(SaveArrayAction::class)->execute(
            data: $saveData,
            filename: $filename,
        );
    }
}
