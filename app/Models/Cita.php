<?php

namespace App\Models;

use App\Observers\CitaObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([CitaObserver::class])]
class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'medico_id',
        'especialidad_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado',
        'motivo',
        'notas_cancelacion',
        'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function consulta()
    {
        return $this->hasOne(Consulta::class);
    }

    public function pagos()
    {
        return $this->morphMany(Pago::class, 'pagable');
    }

    // Scopes para filtros frecuentes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeConfirmadas($query)
    {
        return $query->where('estado', 'confirmada');
    }

    public function scopeDelDia($query, $fecha = null)
    {
        return $query->whereDate('fecha', $fecha ?? now()->toDateString());
    }

    public function scopeEntreFechas($query, $desde, $hasta)
    {
        return $query->whereBetween('fecha', [$desde, $hasta]);
    }

    // Colores para FullCalendar según estado
    public function getColorEstadoAttribute()
    {
        return match ($this->estado) {
            'pendiente' => '#F59E0B',   // ámbar
            'confirmada' => '#3B82F6',  // azul
            'atendida' => '#10B981',    // verde
            'cancelada' => '#EF4444',   // rojo
            'no_asistio' => '#6B7280',  // gris
            default => '#9CA3AF',
        };
    }

    public function getEstadoLabelAttribute()
    {
        return match ($this->estado) {
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada',
            'atendida' => 'Atendida',
            'cancelada' => 'Cancelada',
            'no_asistio' => 'No Asistió',
            default => $this->estado,
        };
    }
}