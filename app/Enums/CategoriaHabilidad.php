<?php

namespace App\Enums;

enum CategoriaHabilidad: string
{
   case ARTE_ARTESANIA = 'Arte/Artesania';
   case CIENCIA = 'Ciencia';
   case ARMAS_FUEGO = 'Armas de fuego';
   case SUPERVIVENCIA = 'Supervivencia';
   case COMBATE = 'Combate (Pelea)';
}
