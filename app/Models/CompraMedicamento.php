<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraMedicamento extends Model
{
    use HasFactory;

    protected $table = 'compras_medicamentos';

    protected $fillable = [
        'numero_factura',
        'proveedor',
        'fecha_compra',
        'total',
        'registrado_por',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_compra' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /**
     * Recalcula el total en base a los detalles.
     */
    public function recalcularTotal(): void
    {
        $this->update(['total' => $this->detalles()->sum('subtotal')]);
    }
}