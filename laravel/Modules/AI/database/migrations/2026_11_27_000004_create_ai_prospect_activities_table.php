<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Registro append-only di cio' che succede con un prospect: messaggi, risposte, chiamate, cambi di fase.
 * Le correzioni sono nuove righe, mai modifiche.
 */
return new class extends XotBaseMigration
{
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('workspace_id');
            $table->unsignedBigInteger('ai_prospect_id');
            $table->timestamp('occurred_at');
            $table->string('channel', 16);
            $table->string('type', 16);
            $table->string('direction', 3)->nullable();
            $table->string('subject')->nullable();
            $table->text('body')->nullable();
            $table->string('intent', 32)->nullable();
            $table->string('approved_by', 36)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->json('meta')->nullable();
            $table->index(['workspace_id', 'ai_prospect_id', 'occurred_at'], 'ai_prospect_activity_timeline');
            $this->updateTimestamps($table);
        });
    }
};
