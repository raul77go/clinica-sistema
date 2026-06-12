<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuracion extends Model
{
    use HasFactory;

    protected $table = 'configuracion';

    protected $fillable = [
        'clave',
        'valor',
        'tipo',
        'descripcion',
    ];

    /**
     * Obtiene un valor de configuración por su clave, con caché.
     */
    public static function obtener(string $clave, $default = null)
    {
        return Cache::rememberForever("config_{$clave}", function () use ($clave, $default) {
            $config = static::where('clave', $clave)->first();
            return $config?->valor ?? $default;
        });
    }

    /**
     * Establece (crea o actualiza) un valor de configuración.
     */
    public static function establecer(string $clave, $valor, string $tipo = 'texto', ?string $descripcion = null): void
    {
        static::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor, 'tipo' => $tipo, 'descripcion' => $descripcion]
        );

        Cache::forget("config_{$clave}");
    }
}