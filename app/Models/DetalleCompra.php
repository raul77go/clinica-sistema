<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    use HasFactory;

    protected $table = 'detalle_compras';

    protected $fillable = [
        'compra_id',
        'medicamento_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'fecha_vencimiento',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'fecha_vencimiento' => 'date',
        ];
    }

    public function lote()
    {
        return $this->belongsTo(MedicamentoLote::class, 'lote_id');
    }

    public function compra()
    {
        return $this->belongsTo(CompraMedicamento::class, 'compra_id');
    }

    public function medicamento()
    {
        return $this->belongsTo(MedicamentoCatalogo::class, 'medicamento_id');
    }
}
