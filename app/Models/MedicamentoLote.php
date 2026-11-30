<?php

namespace App\Models;

use App\Observers\MedicamentoLoteObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([MedicamentoLoteObserver::class])]
class MedicamentoLote extends Model
{
    use HasFactory;

    protected $table = 'medicamento_lotes';

    protected $fillable = [
        'catalogo_id',
        'compra_id',
        'numero_lote',
        'stock_inicial',
        'stock_disponible',
        'precio_compra',
        'fecha_vencimiento',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'stock_inicial' => 'integer',
            'stock_disponible' => 'integer',
            'precio_compra' => 'decimal:2',
            'fecha_vencimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function catalogo()
    {
        return $this->belongsTo(MedicamentoCatalogo::class, 'catalogo_id');
    }

    public function compra()
    {
        return $this->belongsTo(CompraMedicamento::class, 'compra_id');
    }

    public function getProximoAVencerAttribute(): bool
    {
        return $this->fecha_vencimiento
            && $this->fecha_vencimiento->lte(now()->addDays(30));
    }

    public function getVencidoAttribute(): bool
    {
        return $this->fecha_vencimiento
            && $this->fecha_vencimiento->lt(now()->startOfDay());
    }

    public function scopeDisponibles($query)
    {
        return $query->where('stock_disponible', '>', 0)
            ->where('activo', true)
            ->orderBy('fecha_vencimiento'); // FIFO
    }
}