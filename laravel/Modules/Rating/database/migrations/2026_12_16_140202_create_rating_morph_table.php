<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Rating\Models\Rating;
use Modules\Rating\Models\RatingMorph;
use Modules\Xot\Database\Migrations\XotBaseMigration;
use Modules\Xot\Datas\XotData;

/**
 * Migrazione unica del modello RatingMorph (tabella `rating_morph`, connessione `rating`).
 *
 * Rigira con timestamp nuovo (prima 2026_07_27_100005) per assorbire `2026_03_27_000001_add_percentage_to_rating_morph_table`
 * (connessione di default) e `2026_03_27_000002_add_percentage_to_rating_morph_table_on_rating_connection`: la colonna
 * `percentage` vive sulla connessione del modello. `tableCreate()` non fa nulla se la tabella c'e' gia' e ogni modifica
 * in `tableUpdate()` ha una guardia (story Xot 0413, ADR Xot 0075).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = RatingMorph::class;

    public function up(): void
    {
        $userClass = XotData::make()->getUserClass();

        $this->tableCreate(
            static function (Blueprint $table) use ($userClass): void {
                $table->id();
                $table->foreignIdFor(Rating::class, 'rating_id')->nullable();
                $table->nullableMorphs('model');
                $table->foreignIdFor($userClass, 'user_id')->nullable()->index();
                $table->decimal('value', 10, 3)->nullable();
                $table->decimal('percentage', 10, 3)->nullable()->comment('Percentuale calcolata per il rating');
                $table->text('note')->nullable();
            }
        );

        $this->tableUpdate(
            function (Blueprint $table) use ($userClass): void {
                if (! $this->hasColumn('model_id')) {
                    $table->nullableMorphs('model');
                }

                if (! $this->hasColumn('rating_id')) {
                    $table->foreignIdFor(Rating::class, 'rating_id')->nullable();
                }

                if (! $this->hasColumn('user_id')) {
                    $table->foreignIdFor($userClass, 'user_id')->nullable()->index();
                }

                if (! $this->hasColumn('note')) {
                    $table->text('note')->nullable();
                }

                if (! $this->hasColumn('is_winner')) {
                    $table->boolean('is_winner')->default(0);
                }

                if (! $this->hasColumn('reward')) {
                    $table->decimal('reward', 10, 3)->default(0);
                }

                if (! $this->hasColumn('value')) {
                    $table->decimal('value', 10, 3)->nullable();
                } elseif ($this->isNotNullableDecimal103('value')) {
                    $table->decimal('value', 10, 3)->nullable()->change();
                }

                if (! $this->hasColumn('percentage')) {
                    $percentage = $table->decimal('percentage', 10, 3)
                        ->nullable()
                        ->comment('Percentuale calcolata per il rating');
                    if ($this->hasColumn('value')) {
                        $percentage->after('value');
                    }
                }

                $this->updateTimestamps(table: $table, hasSoftDeletes: true);
            }
        );
    }

    /**
     * True solo se la colonna e' gia' decimal(10,3) NOT NULL: renderla NULLABLE non tocca i dati.
     * Altri tipi/precisioni restano come sono (mai restringere una colonna con dati).
     */
    private function isNotNullableDecimal103(string $column): bool
    {
        foreach ($this->getConn()->getColumns($this->getTable()) as $definition) {
            if ($definition['name'] === $column) {
                return ! $definition['nullable'] && strtolower($definition['type']) === 'decimal(10,3)';
            }
        }

        return false;
    }
};
