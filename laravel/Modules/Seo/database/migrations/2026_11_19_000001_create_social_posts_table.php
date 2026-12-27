<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Post per i canali ufficiali del sito (Telegram, X, LinkedIn...): l'AI scrive la bozza, una persona la approva.
 */
return new class extends XotBaseMigration
{
    protected $connection = 'seo';

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('channel', 30)->index();
            $table->text('text');
            $table->string('url', 500)->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->nullableMorphs('source');
            $table->timestamp('published_at')->nullable();
            $table->string('external_id')->nullable();
            $table->text('error')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
