<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use App\Models\HorarioMedico;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosDemoSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- ADMINISTRADOR ----------
        $admin = User::firstOrCreate(
            ['email' => 'admin@clinica.com'],
            [
                'name' => 'Administrador General',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'activo' => true,
            ]
        );
        $admin->syncRoles(['administrador']);

        // ---------- RECEPCIONISTAS ----------
        $recepcionistas = [
            ['name' => 'Laura Méndez', 'email' => 'recepcion1@clinica.com'],
            ['name' => 'Carlos Rojas', 'email' => 'recepcion2@clinica.com'],
        ];

        foreach ($recepcionistas as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'activo' => true,
                ]
            );
            $user->syncRoles(['recepcionista']);
        }

        // ---------- FARMACÉUTICO ----------
        $farmaceutico = User::firstOrCreate(
            ['email' => 'farmacia@clinica.com'],
            [
                'name' => 'Ana Quispe',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'activo' => true,
            ]
        );
        $farmaceutico->syncRoles(['farmaceutico']);

        // ---------- MÉDICOS ----------
        $especialidades = Especialidad::pluck('id', 'nombre');

        $medicosData = [
            [
                'nombres' => 'Juan',
                'apellidos' => 'Pérez',
                'email' => 'medico1@clinica.com',
                'ci' => '5551001',
                'especialidad' => 'Medicina General',
                'colegiado' => 'MG-1001',
                'biografia' => 'Médico general con más de 10 años de experiencia en atención primaria.',
                'horarios' => [
                    ['dia_semana' => 1, 'hora_inicio' => '08:00', 'hora_fin' => '12:00'],
                    ['dia_semana' => 2, 'hora_inicio' => '08:00', 'hora_fin' => '12:00'],
                    ['dia_semana' => 3, 'hora_inicio' => '08:00', 'hora_fin' => '12:00'],
                    ['dia_semana' => 4, 'hora_inicio' => '08:00', 'hora_fin' => '12:00'],
                    ['dia_semana' => 5, 'hora_inicio' => '08:00', 'hora_fin' => '12:00'],
                ],
            ],
            [
                'nombres' => 'María',
                'apellidos' => 'González',
                'email' => 'medico2@clinica.com',
                'ci' => '5551002',
                'especialidad' => 'Pediatría',
                'colegiado' => 'PE-2002',
                'biografia' => 'Pediatra especializada en desarrollo infantil y vacunación.',
                'horarios' => [
                    ['dia_semana' => 1, 'hora_inicio' => '14:00', 'hora_fin' => '18:00'],
                    ['dia_semana' => 3, 'hora_inicio' => '14:00', 'hora_fin' => '18:00'],
                    ['dia_semana' => 5, 'hora_inicio' => '14:00', 'hora_fin' => '18:00'],
                ],
            ],
            [
                'nombres' => 'Ricardo',
                'apellidos' => 'Fernández',
                'email' => 'medico3@clinica.com',
                'ci' => '5551003',
                'especialidad' => 'Cardiología',
                'colegiado' => 'CA-3003',
                'biografia' => 'Cardiólogo intervencionista con enfoque en prevención cardiovascular.',
                'horarios' => [
                    ['dia_semana' => 2, 'hora_inicio' => '09:00', 'hora_fin' => '13:00'],
                    ['dia_semana' => 4, 'hora_inicio' => '09:00', 'hora_fin' => '13:00'],
                ],
            ],
            [
                'nombres' => 'Patricia',
                'apellidos' => 'Salazar',
                'email' => 'medico4@clinica.com',
                'ci' => '5551004',
                'especialidad' => 'Ginecología',
                'colegiado' => 'GI-4004',
                'biografia' => 'Ginecóloga obstetra con experiencia en salud reproductiva integral.',
                'horarios' => [
                    ['dia_semana' => 1, 'hora_inicio' => '09:00', 'hora_fin' => '13:00'],
                    ['dia_semana' => 3, 'hora_inicio' => '09:00', 'hora_fin' => '13:00'],
                    ['dia_semana' => 5, 'hora_inicio' => '09:00', 'hora_fin' => '13:00'],
                ],
            ],
        ];

        foreach ($medicosData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => "Dr(a). {$data['nombres']} {$data['apellidos']}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'activo' => true,
                ]
            );
            $user->syncRoles(['medico']);

            $medico = Medico::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'especialidad_id' => $especialidades[$data['especialidad']],
                    'nombres' => $data['nombres'],
                    'apellidos' => $data['apellidos'],
                    'ci' => $data['ci'],
                    'numero_colegiado' => $data['colegiado'],
                    'biografia' => $data['biografia'],
                    'activo' => true,
                ]
            );

            foreach ($data['horarios'] as $horario) {
                HorarioMedico::firstOrCreate(
                    [
                        'medico_id' => $medico->id,
                        'dia_semana' => $horario['dia_semana'],
                        'hora_inicio' => $horario['hora_inicio'],
                    ],
                    [
                        'hora_fin' => $horario['hora_fin'],
                        'consultorio' => 'Consultorio ' . $medico->id,
                        'activo' => true,
                    ]
                );
            }
        }

        // ---------- PACIENTES ----------
        $pacientesData = [
            [
                'nombres' => 'Pedro',
                'apellidos' => 'Vargas',
                'email' => 'paciente1@clinica.com',
                'ci' => '7771001',
                'fecha_nacimiento' => '1990-05-12',
                'genero' => 'masculino',
                'tipo_sangre' => 'O+',
            ],
            [
                'nombres' => 'Lucía',
                'apellidos' => 'Torres',
                'email' => 'paciente2@clinica.com',
                'ci' => '7771002',
                'fecha_nacimiento' => '1985-11-30',
                'genero' => 'femenino',
                'tipo_sangre' => 'A+',
                'alergias' => 'Penicilina',
            ],
            [
                'nombres' => 'Andrés',
                'apellidos' => 'Castro',
                'email' => 'paciente3@clinica.com',
                'ci' => '7771003',
                'fecha_nacimiento' => '2015-02-20',
                'genero' => 'masculino',
                'tipo_sangre' => 'B+',
            ],
        ];

        foreach ($pacientesData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => "{$data['nombres']} {$data['apellidos']}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'activo' => true,
                ]
            );
            $user->syncRoles(['paciente']);

            Paciente::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nombres' => $data['nombres'],
                    'apellidos' => $data['apellidos'],
                    'ci' => $data['ci'],
                    'fecha_nacimiento' => $data['fecha_nacimiento'],
                    'genero' => $data['genero'],
                    'tipo_sangre' => $data['tipo_sangre'] ?? null,
                    'alergias' => $data['alergias'] ?? null,
                    'activo' => true,
                ]
            );
        }
    }
}

//password