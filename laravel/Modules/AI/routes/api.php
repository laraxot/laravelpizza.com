<?php

declare(strict_types=1);

/*
 * Rotte AI SPENTE (blocco commentato): AIController non esiste nel modulo e
 * queste rotte non devono registrare niente finche' non esiste.
 *
 * Decisione module_quaeris_fila5#157 (ADR Quaeris
 * docs/adr/0264-api-un-solo-meccanismo-di-autenticazione.md): Sanctum NON si
 * adotta. Non e' installato, il guard non esiste, e una seconda famiglia di
 * token accanto a Passport e' esattamente il difetto da cui nasce #157.
 * Alla riattivazione: Passport, come tutto il resto.
 * - Chiamate di un utente: guard `api` qui sotto, piu' uno scope dedicato
 *   registrato in Modules/User/config/passport.php e verificato nel
 *   middleware, e autorizzazione per tenant nel controller (il tenant si
 *   ricava dall'utente autenticato, mai da un id nel payload).
 * - Chiamate macchina-a-macchina di un gestore: alias `client` con scope
 *   dedicato, come le rotte di interoperabilita' Quaeris; il tenant si
 *   ricava dal proprietario del client.
 * Non riattivare copiando questo blocco cosi' com'e': mancano controller,
 * scope e controllo tenant.
 */
/*
use Illuminate\Support\Facades\Route;
use Modules\AI\App\Http\Controllers\Api\AIController;

Route::middleware(['auth:api', 'throttle:60,1'])->prefix('ai')->group(function(): void {
    // Classificazione e analisi
    Route::post('/classify', [AIController::class, 'classifyTicket']);
    Route::post('/sentiment', [AIController::class, 'analyzeSentiment']);
    Route::post('/priority', [AIController::class, 'predictPriority']);

    // Soluzioni e risposte
    Route::post('/solutions', [AIController::class, 'suggestSolutions']);
    Route::post('/auto-response', [AIController::class, 'generateAutoResponse']);

    // Ottimizzazione e routing
    Route::post('/routing', [AIController::class, 'optimizeRouting']);

    // Analisi avanzate
    Route::post('/patterns', [AIController::class, 'analyzePatterns']);
    Route::post('/improvements', [AIController::class, 'suggestImprovements']);

    // Processing automatico
    Route::post('/process-ticket/{ticket}', [AIController::class, 'processTicket']);

    // Statistiche
    Route::get('/stats', [AIController::class, 'getStats']);
});
*/
