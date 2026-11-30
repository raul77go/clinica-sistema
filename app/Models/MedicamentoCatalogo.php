<?php

namespace App\Models;

use App\Observers\MedicamentoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([MedicamentoObserver::class])]
class MedicamentoCatalogo extends Model
{
    use HasFactory;

    protected $table = 'medicamento_catalogo';

    protected $fillable = [
        'nombre',
        'concentracion',
        'unidad',
        'laboratorio',
        'precio_venta',
        'stock_minimo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_venta' => 'decimal:2',
            'stock_minimo' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function lotes()
    {
        return $this->hasMany(MedicamentoLote::class, 'catalogo_id');
    }

    public function lotesDisponibles()
    {
        return $this->hasMany(MedicamentoLote::class, 'catalogo_id')
            ->where('stock_disponible', '>', 0)
            ->where('activo', true)
            ->orderBy('fecha_vencimiento'); // FIFO: primero el que vence antes
    }

    /**
     * Stock total sumando todos los lotes disponibles.
     */
    public function getStockTotalAttribute(): int
    {
        return $this->lotes()
            ->where('stock_disponible', '>', 0)
            ->where('activo', true)
            ->sum('stock_disponible');
    }

    /**
     * Lote más próximo a vencer (para mostrar alerta).
     */
    public function getLoteProximoAVencerAttribute(): ?MedicamentoLote
    {
        return $this->lotes()
            ->where('stock_disponible', '>', 0)
            ->where('activo', true)
            ->whereNotNull('fecha_vencimiento')
            ->orderBy('fecha_vencimiento')
            ->first();
    }

    public function getStockBajoAttribute(): bool
    {
        return $this->stock_total <= $this->stock_minimo;
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->concentracion}");
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeStockBajo($query)
    {
        return $query->whereHas('lotes', function ($q) {
            $q->where('activo', true)
              ->where('stock_disponible', '>', 0);
        }, '<', 1)
        ->orWhereRaw('(
            SELECT COALESCE(SUM(stock_disponible), 0)
            FROM medicamento_lotes
            WHERE catalogo_id = medicamento_catalogo.id
            AND activo = 1
        ) <= stock_minimo');
    }
}