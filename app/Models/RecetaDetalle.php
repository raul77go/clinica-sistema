<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaDetalle extends Model
{
    use HasFactory;

    protected $table = 'receta_detalle';

    protected $fillable = [
        'receta_id',
        'medicamento_id',
        'dosis',
        'via_administracion',
        'duracion_dias',
        'cantidad_prescrita',
        'cantidad_entregada',
        'indicaciones',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'duracion_dias' => 'integer',
            'cantidad_prescrita' => 'integer',
            'cantidad_entregada' => 'integer',
        ];
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }

    public function medicamento()
    {
        return $this->belongsTo(MedicamentoCatalogo::class, 'medicamento_id');
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function getCantidadPendienteAttribute()
    {
        return $this->cantidad_prescrita - $this->cantidad_entregada;
    }

    /**
     * Registra una entrega (parcial o total) y actualiza el estado.
     */
    public function registrarEntrega(int $cantidad): void
    {
        $this->cantidad_entregada += $cantidad;

        if ($this->cantidad_entregada >= $this->cantidad_prescrita) {
            $this->cantidad_entregada = $this->cantidad_prescrita;
            $this->estado = 'entregado';
        } elseif ($this->cantidad_entregada > 0) {
            $this->estado = 'parcial';
        }

        $this->save();
        $this->receta->recalcularEstadoDespacho();
    }
}
