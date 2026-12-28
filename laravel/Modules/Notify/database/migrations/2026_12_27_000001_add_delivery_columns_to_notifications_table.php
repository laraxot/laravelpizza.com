<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\Notification;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * `notifications` della connessione Notify: le colonne che `Models\Notification` scrive davvero.
 * `SendNotificationAction::sendDatabase()` salva messaggio, utente, canali, stato e data di invio; il trait
 * `HasTenantNotifications` aggiunge `tenant_id` a ogni insert. La create (2022_10_12_133532) ha solo lo schema
 * delle database notification di Laravel: ogni insert falliva con "Unknown column 'tenant_id'".
 * `notifiable_id` diventa stringa: i destinatari (utenti) hanno chiave UUID.
 * Additiva e idempotente.
 *
 * @see Modules/Notify/docs/factories.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Notification::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (in_array($this->getColumnType('notifiable_id'), ['integer', 'bigint'], true)) {
                $table->string('notifiable_id', 36)->change();
            }

            if (! $this->hasColumn('tenant_id')) {
                $table->string('tenant_id', 36)->nullable()->index();
            }

            if (! $this->hasColumn('user_id')) {
                $table->string('user_id', 36)->nullable()->index();
            }

            if (! $this->hasColumn('message')) {
                $table->text('message')->nullable();
            }

            if (! $this->hasColumn('subject_type')) {
                $table->string('subject_type')->nullable();
            }

            if (! $this->hasColumn('subject_id')) {
                $table->string('subject_id', 36)->nullable();
            }

            if (! $this->hasColumn('channels')) {
                $table->json('channels')->nullable();
            }

            if (! $this->hasColumn('status')) {
                $table->string('status', 32)->nullable()->index();
            }

            if (! $this->hasColumn('sent_at')) {
                $table->timestamp('sent_at')->nullable();
            }
        });
    }

    public function down(): void {}
};
