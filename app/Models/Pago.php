<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'pagable_type',
        'pagable_id',
        'monto',
        'metodo',
        'estado',
        'comprobante',
        'referencia',
        'confirmado_por',
        'confirmado_en',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'confirmado_en' => 'datetime',
        ];
    }

    public function pagable()
    {
        return $this->morphTo();
    }

    public function confirmadoPor()
    {
        return $this->belongsTo(User::class, 'confirmado_por');
    }

    /**
     * Marca el pago como confirmado.
     */
    public function confirmar(User $usuario): void
    {
        $this->update([
            'estado' => 'pagado',
            'confirmado_por' => $usuario->id,
            'confirmado_en' => now(),
        ]);
    }

    public function rechazar(User $usuario): void
    {
        $this->update([
            'estado' => 'rechazado',
            'confirmado_por' => $usuario->id,
            'confirmado_en' => now(),
        ]);
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function getEstadoLabelAttribute()
    {
        return match ($this->estado) {
            'pendiente' => 'Pendiente',
            'pagado' => 'Pagado',
            'rechazado' => 'Rechazado',
            default => $this->estado,
        };
    }

    public function getMetodoLabelAttribute()
    {
        return match ($this->metodo) {
            'efectivo' => 'Efectivo',
            'qr' => 'Pago QR',
            default => $this->metodo,
        };
    }
}