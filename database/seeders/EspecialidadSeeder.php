<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        $especialidades = [
            [
                'nombre' => 'Medicina General',
                'descripcion' => 'Atención médica integral para diagnóstico y tratamiento de enfermedades comunes.',
                'precio_base' => 80.00,
                'duracion_consulta' => 30,
                'icono' => 'heart',
            ],
            [
                'nombre' => 'Pediatría',
                'descripcion' => 'Atención médica especializada para niños, niñas y adolescentes.',
                'precio_base' => 100.00,
                'duracion_consulta' => 30,
                'icono' => 'face-smile',
            ],
            [
                'nombre' => 'Ginecología',
                'descripcion' => 'Salud reproductiva y atención médica especializada para la mujer.',
                'precio_base' => 120.00,
                'duracion_consulta' => 30,
                'icono' => 'sparkles',
            ],
            [
                'nombre' => 'Cardiología',
                'descripcion' => 'Diagnóstico y tratamiento de enfermedades del corazón y sistema circulatorio.',
                'precio_base' => 150.00,
                'duracion_consulta' => 45,
                'icono' => 'heart',
            ],
            [
                'nombre' => 'Dermatología',
                'descripcion' => 'Diagnóstico y tratamiento de enfermedades de la piel, cabello y uñas.',
                'precio_base' => 110.00,
                'duracion_consulta' => 30,
                'icono' => 'sun',
            ],
            [
                'nombre' => 'Oftalmología',
                'descripcion' => 'Cuidado integral de la salud visual y tratamiento de enfermedades oculares.',
                'precio_base' => 100.00,
                'duracion_consulta' => 30,
                'icono' => 'eye',
            ],
            [
                'nombre' => 'Odontología',
                'descripcion' => 'Salud dental y bucal: revisiones, limpiezas y tratamientos odontológicos.',
                'precio_base' => 90.00,
                'duracion_consulta' => 30,
                'icono' => 'face-smile',
            ],
            [
                'nombre' => 'Traumatología',
                'descripcion' => 'Diagnóstico y tratamiento de lesiones óseas, musculares y articulares.',
                'precio_base' => 130.00,
                'duracion_consulta' => 30,
                'icono' => 'bolt',
            ],
        ];

        foreach ($especialidades as $especialidad) {
            Especialidad::updateOrCreate(
                ['nombre' => $especialidad['nombre']],
                $especialidad + ['activo' => true]
            );
        }
    }
}
