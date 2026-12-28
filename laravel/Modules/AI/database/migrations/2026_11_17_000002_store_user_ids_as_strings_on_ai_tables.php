<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\AI\Models\AiThread;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Id utente come testo (36) anche in conversazioni, messaggi e log degli strumenti: in alcuni
 * progetti l'id e' un UUID e una colonna intera lo tronca a 0 (test UserIdColumnsAcceptUuidTest).
 * Le proposte sono gia' coperte da 2026_11_17_000001. Nullabilita' invariata.
 */
return new class extends XotBaseMigration
{
    // piu' tabelle in una migrazione: modello dichiarato per la connessione
    protected ?string $model_class = AiThread::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->string('created_by_user_id', 36)->change();
        }, 'ai_threads');
        $this->tableUpdate(function (Blueprint $table): void {
            $table->string('user_id', 36)->nullable()->change();
        }, 'ai_messages');
        $this->tableUpdate(function (Blueprint $table): void {
            $table->string('user_id', 36)->nullable()->change();
        }, 'ai_tool_logs');
    }
};
