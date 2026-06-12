<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'presentacion',
        'concentracion',
        'laboratorio',
        'proveedor',
        'stock',
        'stock_minimo',
        'precio_compra',
        'precio_venta',
        'fecha_vencimiento',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'stock_minimo' => 'integer',
            'precio_compra' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'fecha_vencimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function recetaDetalles()
    {
        return $this->hasMany(RecetaDetalle::class);
    }

    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class);
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function getStockBajoAttribute()
    {
        return $this->stock <= $this->stock_minimo;
    }

    public function getProximoAVencerAttribute()
    {
        return $this->fecha_vencimiento
            && $this->fecha_vencimiento->lte(now()->addDays(30));
    }

    public function scopeStockBajo($query)
    {
        return $query->whereColumn('stock', '<=', 'stock_minimo');
    }

    public function scopeProximosAVencer($query, $dias = 30)
    {
        return $query->whereNotNull('fecha_vencimiento')
            ->whereDate('fecha_vencimiento', '<=', now()->addDays($dias));
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}