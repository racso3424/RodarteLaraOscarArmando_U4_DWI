<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    public const CATEGORIAS = [
        'Literatura', 'Ciencia', 'Tecnología', 'Historia',
        'Filosofía', 'Arte', 'Infantil', 'Otro',
    ];

    protected $fillable = [
        'titulo', 'autor', 'isbn', 'editorial', 'anio_publicacion',
        'categoria', 'ejemplares_totales', 'ejemplares_disponibles',
    ];

    protected function casts(): array
    {
        return [
            'anio_publicacion' => 'integer',
            'ejemplares_totales' => 'integer',
            'ejemplares_disponibles' => 'integer',
        ];
    }

    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class);
    }
}
