<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ColombiaApiService
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.colombia.base_url'), '/');
        $this->timeout = 10;
    }

    /**
     * Fetch Colombian departments from the external API.
     *
     * @return array{ok: bool, data: array<int, mixed>, message: string|null}
     */
    public function getDepartments(): array
    {
        $cacheKey = 'colombia.departments';

        return Cache::remember($cacheKey, now()->addMinutes(10), function () {
            try {
                $response = Http::acceptJson()
                    ->timeout($this->timeout)
                    ->get($this->baseUrl.'/Department');

                if ($response->failed()) {
                    return [
                        'ok' => false,
                        'data' => [],
                        'message' => 'El servicio externo de departamentos no está disponible en este momento. Intenta nuevamente más tarde.',
                    ];
                }

                $data = $response->json();
                if (! is_array($data)) {
                    $data = [];
                }

                return [
                    'ok' => true,
                    'data' => $data,
                    'message' => null,
                ];
            } catch (\Throwable $e) {
                report($e);

                return [
                    'ok' => false,
                    'data' => [],
                    'message' => 'No fue posible consultar la API externa de departamentos. Por favor, inténtalo más tarde.',
                ];
            }
        });
    }
}
