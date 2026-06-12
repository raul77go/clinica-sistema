<?php

namespace Database\Seeders;

use App\Models\Medicamento;
use Illuminate\Database\Seeder;

class MedicamentoSeeder extends Seeder
{
    public function run(): void
    {
        $medicamentos = [
            [
                'nombre' => 'Paracetamol',
                'presentacion' => 'Tabletas',
                'concentracion' => '500mg',
                'laboratorio' => 'Farmindustria',
                'proveedor' => 'Distribuidora MedSalud',
                'stock' => 200,
                'stock_minimo' => 30,
                'precio_compra' => 0.30,
                'precio_venta' => 0.80,
                'fecha_vencimiento' => now()->addMonths(18),
            ],
            [
                'nombre' => 'Ibuprofeno',
                'presentacion' => 'Tabletas',
                'concentracion' => '400mg',
                'laboratorio' => 'Farmindustria',
                'proveedor' => 'Distribuidora MedSalud',
                'stock' => 150,
                'stock_minimo' => 25,
                'precio_compra' => 0.40,
                'precio_venta' => 1.00,
                'fecha_vencimiento' => now()->addMonths(20),
            ],
            [
                'nombre' => 'Amoxicilina',
                'presentacion' => 'Cápsulas',
                'concentracion' => '500mg',
                'laboratorio' => 'Lab. Boliviano',
                'proveedor' => 'Distribuidora MedSalud',
                'stock' => 80,
                'stock_minimo' => 20,
                'precio_compra' => 0.60,
                'precio_venta' => 1.50,
                'fecha_vencimiento' => now()->addMonths(12),
            ],
            [
                'nombre' => 'Loratadina',
                'presentacion' => 'Tabletas',
                'concentracion' => '10mg',
                'laboratorio' => 'Farmindustria',
                'proveedor' => 'Distribuidora Salud Total',
                'stock' => 100,
                'stock_minimo' => 15,
                'precio_compra' => 0.35,
                'precio_venta' => 0.90,
                'fecha_vencimiento' => now()->addMonths(15),
            ],
            [
                'nombre' => 'Omeprazol',
                'presentacion' => 'Cápsulas',
                'concentracion' => '20mg',
                'laboratorio' => 'Lab. Boliviano',
                'proveedor' => 'Distribuidora Salud Total',
                'stock' => 120,
                'stock_minimo' => 20,
                'precio_compra' => 0.50,
                'precio_venta' => 1.20,
                'fecha_vencimiento' => now()->addMonths(24),
            ],
            [
                'nombre' => 'Salbutamol',
                'presentacion' => 'Inhalador',
                'concentracion' => '100mcg',
                'laboratorio' => 'PharmaCorp',
                'proveedor' => 'Distribuidora MedSalud',
                'stock' => 25,
                'stock_minimo' => 10,
                'precio_compra' => 5.00,
                'precio_venta' => 12.00,
                'fecha_vencimiento' => now()->addMonths(10),
            ],
            [
                'nombre' => 'Ácido Fólico',
                'presentacion' => 'Tabletas',
                'concentracion' => '1mg',
                'laboratorio' => 'Farmindustria',
                'proveedor' => 'Distribuidora Salud Total',
                'stock' => 8, // a propósito, bajo el stock_minimo, para probar alertas
                'stock_minimo' => 15,
                'precio_compra' => 0.20,
                'precio_venta' => 0.50,
                'fecha_vencimiento' => now()->addMonths(14),
            ],
            [
                'nombre' => 'Suero Oral',
                'presentacion' => 'Sobres',
                'concentracion' => '27.9g',
                'laboratorio' => 'Lab. Boliviano',
                'proveedor' => 'Distribuidora MedSalud',
                'stock' => 60,
                'stock_minimo' => 10,
                'precio_compra' => 0.80,
                'precio_venta' => 2.00,
                'fecha_vencimiento' => now()->addDays(25), // próximo a vencer, para probar alertas
            ],
        ];

        foreach ($medicamentos as $medicamento) {
            Medicamento::firstOrCreate(
                ['nombre' => $medicamento['nombre'], 'concentracion' => $medicamento['concentracion']],
                $medicamento + ['activo' => true]
            );
        }
    }
}