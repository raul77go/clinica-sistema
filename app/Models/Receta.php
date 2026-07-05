<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    protected $fillable = [
        'consulta_id',
        'medico_id',
        'fecha_emision',
        'indicaciones_generales',
        'estado_despacho',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
        ];
    }

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalle::class);
    }

    public function paciente()
    {
        return $this->consulta?->cita?->paciente;
    }

    /**
     * Recalcula el estado_despacho en base al estado de los detalles.
     */
    public function recalcularEstadoDespacho(): void
    {
        $estados = $this->detalles()->pluck('estado');

        if ($estados->every(fn($e) => $e === 'entregado')) {
            $nuevo = 'completo';
        } elseif ($estados->contains('parcial') || $estados->contains('entregado')) {
            $nuevo = 'parcial';
        } else {
            $nuevo = 'pendiente';
        }

        if ($nuevo !== $this->estado_despacho) {
            $this->update(['estado_despacho' => $nuevo]);
        }
    }

    public function getEstadoDespachoLabelAttribute()
    {
        return match ($this->estado_despacho) {
            'pendiente' => 'Pendiente',
            'parcial' => 'Entrega Parcial',
            'completo' => 'Completo',
            'externo' => 'Retirado Externamente',
            default => $this->estado_despacho,
        };
    }
}
