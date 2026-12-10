<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chocolate extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'precio',
        'porcentaje_cacao',
        'cantidad_disponible',
        'imagen',
        'disponible',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'porcentaje_cacao' => 'integer',
            'cantidad_disponible' => 'integer',
            'disponible' => 'boolean',
        ];
    }
}
