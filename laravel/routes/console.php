<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Modules\User\Models\AuthenticationLog;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Promemoria agli iscritti degli eventi del giorno dopo (Modules/Meetup SendEventRemindersAction): richiede
// il cron `* * * * * php artisan schedule:run` sul server (docs/deploy/runbook.md).
Schedule::command('meetup:send-reminders')->hourly()->withoutOverlapping()->onOneServer();

// Controlli di salute (AppServiceProvider::registerHealthChecks) e battito dello scheduler per ScheduleCheck.
Schedule::command('health:check')->everyMinute()->withoutOverlapping();
Schedule::command('health:schedule-check-heartbeat')->everyMinute();
// Battito della coda per QueueCheck: mette in coda un job ogni minuto; se il worker e' fermo il job non viene eseguito e
// health:check segnala la coda ferma (conferme, promemoria e contatti restano altrimenti in coda senza avviso).
Schedule::command('health:queue-check-heartbeat')->everyMinute();

// Pulizia delle tabelle che crescono senza limite (docs/deploy/runbook.md, sezione pulizia). Solo comandi che esistono
// davvero e tabelle presenti; le sessioni database le pulisce gia' Laravel (lotteria del session handler).
Schedule::command('queue:prune-failed --hours=168')->daily()->onOneServer();
Schedule::command('queue:prune-batches --hours=168')->daily()->onOneServer();
Schedule::command('passport:purge')->daily()->onOneServer();
Schedule::command('activitylog:clean --force')->daily()->onOneServer();
// Modelli con prunable() reale: AuthenticationLog (user.retention.authentication_log_days, default 365 giorni).
Schedule::command('model:prune', ['--model' => [AuthenticationLog::class]])->daily()->onOneServer();
