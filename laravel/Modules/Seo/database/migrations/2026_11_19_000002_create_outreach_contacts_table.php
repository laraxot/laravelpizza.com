<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Contatti per l'outreach (blog, giornalisti, newsletter) inseriti da una persona: l'AI prepara la bozza dell'email,
 * l'invio lo fa una persona dal proprio client. Si traccia la risposta e il link ottenuto.
 */
return new class extends XotBaseMigration
{
    protected $connection = 'seo';

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('website', 500)->nullable();
            $table->string('topic', 100)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->string('draft_subject')->nullable();
            $table->text('draft_body')->nullable();
            $table->string('pitch_url', 500)->nullable();
            $table->string('earned_link', 500)->nullable();
            $table->timestamp('contacted_at')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
