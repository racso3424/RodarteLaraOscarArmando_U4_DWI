<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestamo extends Model
{
    protected $fillable = [
        'libro_id', 'socio_id', 'user_id',
        'fecha_prestamo', 'fecha_limite', 'fecha_devolucion', 'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_prestamo' => 'date',
            'fecha_limite' => 'date',
            'fecha_devolucion' => 'date',
        ];
    }

    // ---------- Relaciones ----------
    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class);
    }

    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class);
    }

    public function bibliotecario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ---------- Scopes ----------
    public function scopeActivos(Builder $query): Builder
    {
        return $query->whereNull('fecha_devolucion');
    }

    public function scopeVencidos(Builder $query): Builder
    {
        return $query->whereNull('fecha_devolucion')->whereDate('fecha_limite', '<', today());
    }

    public function scopeDevueltos(Builder $query): Builder
    {
        return $query->whereNotNull('fecha_devolucion');
    }

    // ---------- Atributos calculados ----------
    protected function estado(): Attribute
    {
        return Attribute::get(function () {
            if ($this->fecha_devolucion) {
                return 'Devuelto';
            }

            return $this->fecha_limite->lt(today()) ? 'Vencido' : 'Activo';
        });
    }

    protected function diasRetraso(): Attribute
    {
        return Attribute::get(function () {
            $referencia = $this->fecha_devolucion ?? today();

            return max(0, (int) $this->fecha_limite->diffInDays($referencia, false));
        });
    }
}
