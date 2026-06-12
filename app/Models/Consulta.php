<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cita_id',
        'iniciada_en',
        'finalizada_en',
        'motivo_consulta',
        'diagnostico',
        'observaciones',
        'peso',
        'talla',
        'presion_sistolica',
        'presion_diastolica',
        'temperatura',
    ];

    protected function casts(): array
    {
        return [
            'iniciada_en' => 'datetime',
            'finalizada_en' => 'datetime',
            'peso' => 'decimal:2',
            'talla' => 'decimal:2',
            'presion_sistolica' => 'decimal:2',
            'presion_diastolica' => 'decimal:2',
            'temperatura' => 'decimal:1',
        ];
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }

    public function historialClinico()
    {
        return $this->hasMany(HistorialClinico::class);
    }

    public function getEnCursoAttribute()
    {
        return $this->iniciada_en !== null && $this->finalizada_en === null;
    }
}