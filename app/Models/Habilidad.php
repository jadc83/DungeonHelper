<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\CategoriaHabilidad;

class Habilidad extends Model
{
    /** @use HasFactory<\Database\Factories\HabilidadFactory> */
    use HasFactory;
    protected $table = 'habilidades';
    protected $fillable = [
        'nombre',
        'categoria',
        'valor_base',
        'es_combate',
    ];

    protected $casts = [
        'categoria' => CategoriaHabilidad::class,
        'es_combate' => 'boolean',
    ];
}
