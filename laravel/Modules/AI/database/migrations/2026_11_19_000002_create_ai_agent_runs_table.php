<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    /**
     * Run degli agenti in pausa (EloquentPersistence di neuron-ai): un'azione che chiede approvazione
     * ferma il run, la decisione lo riprende in una richiesta successiva.
     * partition/key: fino a 510 caratteri esadecimali, in ascii perche' l'indice unico stia nei limiti di MySQL.
     * Charset e collation solo su MySQL/MariaDB: SQLite non conosce `ascii_bin` e la migrazione falliva.
     *
     * @see Modules/AI/docs/agents.md
     */
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            $partition = $table->string('partition', 510);
            $key = $table->string('key', 510);
            if ($this->isMysqlFamilyDriver()) {
                $partition->charset('ascii')->collation('ascii_bin');
                $key->charset('ascii')->collation('ascii_bin');
            }

            $table->longText('value');

            $table->unique(['partition', 'key']);

            $table->timestamps();
        });
    }
};
