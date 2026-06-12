<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ---------- PERMISOS ----------
        $permisos = [
            // Usuarios y roles
            'usuarios.ver', 'usuarios.crear', 'usuarios.editar', 'usuarios.eliminar',
            'roles.gestionar',

            // Especialidades
            'especialidades.ver', 'especialidades.crear', 'especialidades.editar', 'especialidades.eliminar',

            // Horarios médicos
            'horarios.ver', 'horarios.gestionar',

            // Pacientes
            'pacientes.ver', 'pacientes.crear', 'pacientes.editar',

            // Citas
            'citas.ver', 'citas.crear', 'citas.editar', 'citas.cancelar', 'citas.confirmar',

            // Consultas / clínico
            'consultas.gestionar', 'historial.ver', 'recetas.crear', 'recetas.ver',

            // Inventario / farmacia
            'inventario.ver', 'inventario.gestionar', 'compras.gestionar',
            'recetas.despachar', 'ventas.gestionar',

            // Caja / pagos
            'pagos.confirmar', 'pagos.ver',

            // Reportes y auditoría
            'reportes.ver', 'auditoria.ver',

            // Configuración
            'configuracion.gestionar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // ---------- ROLES ----------
        $admin = Role::firstOrCreate(['name' => 'administrador']);
        $recepcionista = Role::firstOrCreate(['name' => 'recepcionista']);
        $medico = Role::firstOrCreate(['name' => 'medico']);
        $farmaceutico = Role::firstOrCreate(['name' => 'farmaceutico']);
        $paciente = Role::firstOrCreate(['name' => 'paciente']);

        // Administrador: todos los permisos
        $admin->syncPermissions(Permission::all());

        // Recepcionista
        $recepcionista->syncPermissions([
            'pacientes.ver', 'pacientes.crear', 'pacientes.editar',
            'citas.ver', 'citas.crear', 'citas.editar', 'citas.cancelar', 'citas.confirmar',
            'horarios.ver',
            'historial.ver',
            'pagos.confirmar', 'pagos.ver',
            'reportes.ver',
        ]);

        // Médico
        $medico->syncPermissions([
            'citas.ver', 'citas.editar',
            'consultas.gestionar',
            'historial.ver',
            'recetas.crear', 'recetas.ver',
            'horarios.ver', 'horarios.gestionar',
        ]);

        // Farmacéutico
        $farmaceutico->syncPermissions([
            'inventario.ver', 'inventario.gestionar', 'compras.gestionar',
            'recetas.ver', 'recetas.despachar',
            'ventas.gestionar',
            'pagos.confirmar', 'pagos.ver',
        ]);

        // Paciente
        $paciente->syncPermissions([
            'citas.ver', 'citas.crear',
            'recetas.ver',
            'historial.ver',
            'pagos.ver',
        ]);
    }
}