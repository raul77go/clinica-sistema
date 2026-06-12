<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaMedicamento extends Model
{
    use HasFactory;

    protected $table = 'ventas_medicamentos';

    protected $fillable = [
        'paciente_id',
        'receta_id',
        'fecha_venta',
        'total',
        'vendido_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_venta' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }

    public function vendidoPor()
    {
        return $this->belongsTo(User::class, 'vendido_por');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }

    public function pagos()
    {
        return $this->morphMany(Pago::class, 'pagable');
    }

    public function recalcularTotal(): void
    {
        $this->update(['total' => $this->detalles()->sum('subtotal')]);
    }
}