<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Job\Models\JobManager;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * `job_managers`: created_at/updated_at (e autore) che il modello usa. `JobManager` ha i timestamp attivi e
 * `prunable()` cancella per `created_at`, come la tabella originale di mooxphp/jobs; la create
 * (2024_01_01_000000) non li aveva e ogni insert falliva con "Unknown column 'updated_at'".
 * Additiva e idempotente.
 *
 * @see Modules/Job/docs/factories.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = JobManager::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }

    public function down(): void {}
};
