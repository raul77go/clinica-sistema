<?php

namespace Database\Seeders;

use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use Illuminate\Database\Seeder;

class MedicamentoSeeder extends Seeder
{
    public function run(): void
    {
        $medicamentos = [
            ['nombre' => 'Paracetamol', 'concentracion' => '500mg', 'unidad' => 'tabletas', 'laboratorio' => 'Farmindustria', 'precio_venta' => 0.80, 'stock_minimo' => 30, 'stock' => 200, 'precio_compra' => 0.30, 'vence' => now()->addMonths(18)],
            ['nombre' => 'Ibuprofeno', 'concentracion' => '400mg', 'unidad' => 'tabletas', 'laboratorio' => 'Farmindustria', 'precio_venta' => 1.00, 'stock_minimo' => 25, 'stock' => 150, 'precio_compra' => 0.40, 'vence' => now()->addMonths(20)],
            ['nombre' => 'Amoxicilina', 'concentracion' => '500mg', 'unidad' => 'cápsulas', 'laboratorio' => 'Lab. Boliviano', 'precio_venta' => 1.50, 'stock_minimo' => 20, 'stock' => 80, 'precio_compra' => 0.60, 'vence' => now()->addMonths(12)],
            ['nombre' => 'Loratadina', 'concentracion' => '10mg', 'unidad' => 'tabletas', 'laboratorio' => 'Farmindustria', 'precio_venta' => 0.90, 'stock_minimo' => 15, 'stock' => 100, 'precio_compra' => 0.35, 'vence' => now()->addMonths(15)],
            ['nombre' => 'Omeprazol', 'concentracion' => '20mg', 'unidad' => 'cápsulas', 'laboratorio' => 'Lab. Boliviano', 'precio_venta' => 1.20, 'stock_minimo' => 20, 'stock' => 120, 'precio_compra' => 0.50, 'vence' => now()->addMonths(24)],
            ['nombre' => 'Salbutamol', 'concentracion' => '100mcg', 'unidad' => 'frascos', 'laboratorio' => 'PharmaCorp', 'precio_venta' => 12.00, 'stock_minimo' => 10, 'stock' => 25, 'precio_compra' => 5.00, 'vence' => now()->addMonths(10)],
            ['nombre' => 'Ácido Fólico', 'concentracion' => '1mg', 'unidad' => 'tabletas', 'laboratorio' => 'Farmindustria', 'precio_venta' => 0.50, 'stock_minimo' => 15, 'stock' => 8, 'precio_compra' => 0.20, 'vence' => now()->addMonths(14)],
            ['nombre' => 'Suero Oral', 'concentracion' => '27.9g', 'unidad' => 'sobres', 'laboratorio' => 'Lab. Boliviano', 'precio_venta' => 2.00, 'stock_minimo' => 10, 'stock' => 60, 'precio_compra' => 0.80, 'vence' => now()->addDays(25)],
        ];

        foreach ($medicamentos as $med) {
            $catalogo = MedicamentoCatalogo::firstOrCreate(
                ['nombre' => $med['nombre'], 'concentracion' => $med['concentracion'], 'laboratorio' => $med['laboratorio']],
                [
                    'unidad' => $med['unidad'],
                    'precio_venta' => $med['precio_venta'],
                    'stock_minimo' => $med['stock_minimo'],
                    'activo' => true,
                ]
            );

            // Crear lote inicial del seeder
            MedicamentoLote::firstOrCreate(
                ['catalogo_id' => $catalogo->id, 'fecha_vencimiento' => $med['vence']->toDateString()],
                [
                    'numero_lote' => 'SEED-001',
                    'stock_inicial' => $med['stock'],
                    'stock_disponible' => $med['stock'],
                    'precio_compra' => $med['precio_compra'],
                    'activo' => true,
                ]
            );
        }
    }
}