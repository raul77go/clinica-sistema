<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraMedicamento extends Model
{
    use HasFactory;

    protected $table = 'compras_medicamentos';

    protected $fillable = [
        'numero_factura',
        'proveedor',
        'fecha_compra',
        'total',
        'registrado_por',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_compra' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }

    public function lotes()
    {
        return $this->hasMany(MedicamentoLote::class, 'compra_id');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public static function generarNumeroCompra(): string
    {
        $anio = now()->year;
        $prefijo = "CEV-{$anio}-";

        $ultima = static::where('numero_factura', 'like', "{$prefijo}%")
            ->orderByDesc('numero_factura')
            ->value('numero_factura');

        $correlativo = $ultima ? (int) substr($ultima, -5) + 1 : 1;

        return $prefijo . str_pad($correlativo, 5, '0', STR_PAD_LEFT);
    }

    public function recalcularTotal(): void
    {
        $this->update(['total' => $this->lotes()->sum('precio_compra')]);
    }
}