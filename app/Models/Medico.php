<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'especialidad_id',
        'nombres',
        'apellidos',
        'ci',
        'numero_colegiado',
        'telefono',
        'biografia',
        'foto',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function horarios()
    {
        return $this->hasMany(HorarioMedico::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }

    public function getNombreCompletoAttribute()
    {
        return "Dr(a). {$this->nombres} {$this->apellidos}";
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}