<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombres',
        'apellidos',
        'ci',
        'fecha_nacimiento',
        'genero',
        'telefono',
        'direccion',
        'tipo_sangre',
        'alergias',
        'enfermedades_cronicas',
        'contacto_emergencia_nombre',
        'contacto_emergencia_telefono',
        'activo',
        'credito',
        'credito_expira_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
            'credito' => 'decimal:2',
            'credito_expira_en' => 'datetime',
        ];
    }

    public function getCreditoVigenteAttribute(): float
    {
        if (! $this->credito_expira_en || $this->credito_expira_en->isPast()) {
            return 0;
        }
        return (float) $this->credito;
    }

    public function tieneCreditoVigente(): bool
    {
        return $this->credito_vigente > 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function historialClinico()
    {
        return $this->hasMany(HistorialClinico::class);
    }

    public function ventasMedicamentos()
    {
        return $this->hasMany(VentaMedicamento::class);
    }

    public function getNombreCompletoAttribute()
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function getEdadAttribute()
    {
        return $this->fecha_nacimiento?->age;
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
