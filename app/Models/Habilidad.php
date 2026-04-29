<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\CategoriaHabilidad;

class Habilidad extends Model
{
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

    public function investigadores()
    {
        return $this->belongsToMany(Investigador::class, 'habilidad_investigador')
                    ->withPivot('valor_actual', 'marcada_para_experiencia')
                    ->withTimestamps();
    }
}