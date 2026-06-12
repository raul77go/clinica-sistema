<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    use HasFactory;

    protected $table = 'especialidades';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_base',
        'duracion_consulta',
        'icono',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_base' => 'decimal:2',
            'duracion_consulta' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function medicos()
    {
        return $this->hasMany(Medico::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }
}