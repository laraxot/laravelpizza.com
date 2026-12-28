<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Proposte di azione dell'AI anche "di sistema" e con utenti dall'id UUID.
 *
 * - ai_thread_id facoltativo: una proposta creata da un lavoro pianificato (es. "risultato del
 *   mercato" in Predict) non nasce da una conversazione.
 * - proposed_by_user_id / confirmed_by_user_id come testo (36): alcuni progetti hanno utenti con id
 *   numerico, altri UUID. Prima la conferma salvava (int) di un UUID = 0. Proposta di sistema:
 *   proposed_by_user_id NULL.
 */
return new class extends XotBaseMigration
{
    protected ?string $table_name = 'ai_action_proposals';

    // il nome del file non segue create_<tabella>_table: modello dichiarato
    protected ?string $model_class = AiActionProposal::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('ai_thread_id')->nullable()->change();
            $table->string('proposed_by_user_id', 36)->nullable()->change();
            $table->string('confirmed_by_user_id', 36)->nullable()->change();
        });
    }
};
