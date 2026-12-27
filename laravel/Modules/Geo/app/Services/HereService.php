<?php

declare(strict_types=1);

namespace Modules\Geo\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Tenant\Actions\Config\ResolveTenantConfigValueAction;

class HereService
{
    public string $base_url = 'https://router.hereapi.com/v8/routes';

    // https://router.hereapi.com/v8/routes?transportMode=car&origin=52.5308,13.3847&destination=52.5323,13.3789&return=summary

    /**
     * Durata e lunghezza del percorso in auto tra due punti (HERE Routing v8). `null` se HERE non restituisce un
     * percorso (chiave errata, quota, punti irraggiungibili): la risposta va nel log, non a schermo.
     *
     * @see Modules/Xot/docs/no-debug-calls-in-app-code.md
     *
     * @return array<string, mixed>|null
     */
    public static function getDurationAndLength(float $lat1, float $lon1, float $lat2, float $lon2): ?array
    {
        $api_key = app(ResolveTenantConfigValueAction::class)->execute('services.here.api_key');

        $data = [
            'transportMode' => 'car',
            'origin' => $lat1.','.$lon1,
            'destination' => $lat2.','.$lon2,
            'return' => 'summary',
            'apiKey' => $api_key,
        ];

        // dddx(app(ResolveTenantConfigValueAction::class)->execute('services.here'));

        $base_url = 'https://router.hereapi.com/v8/routes';
        $response = Http::get($base_url, $data);
        if (! method_exists($response, 'json')) {
            throw new \Exception('['.__LINE__.']['.__FILE__.']');
        }
        $json = $response->json();
        if (! \is_array($json)) {
            throw new \Exception('['.__LINE__.']['.__FILE__.']');
        }

        if (! isset($json['routes'])) {
            // Prima dddx($json): in produzione fermava la richiesta mostrando la risposta di HERE all'utente.
            Log::warning('HERE routing: risposta senza percorsi', ['response' => $json]);

            return null;
        }
        if (! is_array($json['routes'])) {
            return null;
        }
        if (! isset($json['routes'][0]) || ! is_array($json['routes'][0])) {
            return null;
        }

        $sections = $json['routes'][0]['sections'] ?? null;
        if (! is_array($sections) || ! isset($sections[0]) || ! is_array($sections[0])) {
            return null;
        }

        $summary = $sections[0]['summary'] ?? null;
        if (! is_array($summary)) {
            return null;
        }

        $res = [];
        foreach ($summary as $key => $value) {
            if (\is_string($key)) {
                $res[$key] = $value;
            }
        }

        return $res;
    }
}
