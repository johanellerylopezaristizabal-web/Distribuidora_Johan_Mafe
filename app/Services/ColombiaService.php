<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ColombiaService
{
    public function departamentos(): ?array
    {
        $respuesta = Http::timeout(10)->get(
            config('services.colombia.url') . '/Department'
        );

        if ($respuesta->failed()) {
            return null;
        }

        return $respuesta->json();
    }

    public function ciudades(int $departamentoId): ?array
    {
        $respuesta = Http::timeout(10)->get(
            config('services.colombia.url') . "/Department/{$departamentoId}/cities"
        );

        if ($respuesta->failed()) {
            return null;
        }

        return $respuesta->json();
    }
}