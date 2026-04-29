<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investigador extends Model
{
    use HasFactory;

    protected $table = 'investigadores';
    protected $fillable = [
        'nombre', 
        'edad', 
        'ocupacion', 
        'lugar_residencia', 
        'lugar_nacimiento',
        'fue', 'des', 'pod', 'con', 'apa', 'edu', 'tam', 'int',
        'pv_actuales', 'pv_maximos', 
        'herida_grave', 'moribundo',
        'cordura_actual', 'cordura_inicial', 'cordura_maxima',
        'locura_temporal', 'locura_indefinida',
        'magia_actual', 'magia_maxima', 
        'suerte',
        'pos_x', 'pos_y', 'color_token',
    ];

    protected $casts = [
        'herida_grave' => 'boolean',
        'moribundo' => 'boolean',
        'locura_temporal' => 'boolean',
        'locura_indefinida' => 'boolean',
        'pos_x' => 'float',
        'pos_y' => 'float',
    ];

    public function habilidades()
    {
        return $this->belongsToMany(Habilidad::class, 'habilidad_investigador')
                    ->withPivot('valor_actual', 'marcada_para_experiencia')
                    ->withTimestamps();
    }
}