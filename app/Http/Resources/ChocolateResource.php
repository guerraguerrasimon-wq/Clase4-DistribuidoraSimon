<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChocolateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'tipo' => $this->tipo,
            'precio' => $this->precio !== null ? (float) $this->precio : null,
            'porcentaje_cacao' => $this->porcentaje_cacao !== null ? (int) $this->porcentaje_cacao : null,
            'cantidad_disponible' => (int) $this->cantidad_disponible,
            // Presentación visual: cuando no hay ruta real, mostrar marcador [FaltaImagen].
            // No se guarda "[FaltaImagen]" como ruta en BD.
            'imagen' => $this->imagen ?: '[FaltaImagen]',
            'disponible' => (bool) $this->disponible,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
