<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MedicamentoCatalogo;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $table = 'detalle_ventas';

    protected $fillable = [
        'venta_id',
        'medicamento_id',
        'receta_detalle_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function venta()
    {
        return $this->belongsTo(VentaMedicamento::class, 'venta_id');
    }

    public function medicamento()
    {
        return $this->belongsTo(MedicamentoCatalogo::class, 'medicamento_id');
    }

    public function recetaDetalle()
    {
        return $this->belongsTo(RecetaDetalle::class, 'receta_detalle_id');
    }
}
