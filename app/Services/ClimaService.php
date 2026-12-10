<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ClimaService
{
    public function actual(float $lat, float $lon): ?array
    {
        $respuesta = Http::timeout(10)->get(
            config('services.clima.url'),
            [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true,
            ]
        );

        if ($respuesta->failed()) {
            return null;
        }

        return $respuesta->json('current_weather');
    }
}