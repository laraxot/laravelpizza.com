<?php

declare(strict_types=1);

namespace Modules\AI\Mcp\Tools;

use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tool;
use Modules\Xot\Contracts\UserContract;

/**
 * Base dei tool MCP dei moduli (laravel/mcp).
 *
 * Un tool MCP e' una "porta" in piu' sulla stessa logica dell'app: valida l'input, chiama la Action del
 * modulo e formatta la risposta. Niente regole di business qui dentro, cosi' sito, pannello, client MCP e
 * (fase 2) l'agente in chat passano dalla stessa riga di codice.
 *
 * L'utente arriva dal token del client (guard `api`, Passport): ogni client agisce per conto di una
 * persona precisa.
 *
 * @see https://github.com/datomatic/laravelday-2026 (talk LaravelDay 2026: MCP, AG-UI, A2UI)
 */
abstract class XotBaseMcpTool extends Tool
{
    /**
     * Utente del token. Il server e' montato dietro `auth:api`, quindi manca solo se il tool viene
     * eseguito fuori da quella rotta (es. in-process senza login): in quel caso e' un errore di chi chiama.
     */
    protected function user(Request $request): UserContract
    {
        $user = $request->user();
        if (! $user instanceof UserContract) {
            throw new \RuntimeException('Tool MCP chiamato senza un utente autenticato.');
        }

        return $user;
    }

    protected function userId(Request $request): string
    {
        $key = $this->user($request)->getAuthIdentifier();

        return is_scalar($key) ? (string) $key : '';
    }
}
