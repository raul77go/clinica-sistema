<?php

use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Redirección de Dashboard (post-login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Rutas de Perfil (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| MÓDULO ADMINISTRADOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Usuarios y roles
        Route::resource('usuarios', \App\Http\Controllers\Admin\UsuarioController::class);

        // Especialidades
        Route::resource('especialidades', \App\Http\Controllers\Admin\EspecialidadController::class)
            ->except(['show'])
            ->parameters(['especialidades' => 'especialidad']);
        //Horarios
        Route::resource('horarios', \App\Http\Controllers\Admin\HorarioMedicoController::class)
            ->except(['show']);

        // Reportes
        Route::get('/reportes', [\App\Http\Controllers\Admin\ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/citas', [\App\Http\Controllers\Admin\ReporteController::class, 'citas'])->name('reportes.citas');
        Route::get('/reportes/ingresos', [\App\Http\Controllers\Admin\ReporteController::class, 'ingresos'])->name('reportes.ingresos');
        Route::get('/reportes/inventario', [\App\Http\Controllers\Admin\ReporteController::class, 'inventario'])->name('reportes.inventario');
        Route::get('/reportes/productividad', [\App\Http\Controllers\Admin\ReporteController::class, 'productividad'])->name('reportes.productividad');
        Route::get('/reportes/pacientes-nuevos', [\App\Http\Controllers\Admin\ReporteController::class, 'pacientesNuevos'])->name('reportes.pacientes-nuevos');
        Route::get('/reportes/{tipo}/exportar-pdf', [\App\Http\Controllers\Admin\ReporteController::class, 'exportarPdf'])->name('reportes.exportar-pdf');
        Route::get('/reportes/{tipo}/exportar-excel', [\App\Http\Controllers\Admin\ReporteController::class, 'exportarExcel'])->name('reportes.exportar-excel');

        // Auditoría
        Route::get('/auditoria', [\App\Http\Controllers\Admin\AuditoriaController::class, 'index'])->name('auditoria.index');

        // Configuración
        Route::get('/configuracion', [\App\Http\Controllers\Admin\ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::put('/configuracion', [\App\Http\Controllers\Admin\ConfiguracionController::class, 'update'])->name('configuracion.update');

        // Listados generales
        Route::get('/pacientes', [\App\Http\Controllers\Admin\PacienteController::class, 'index'])->name('pacientes.index');
        Route::get('/personal', [\App\Http\Controllers\Admin\PersonalController::class, 'index'])->name('personal.index');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO RECEPCIONISTA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:recepcionista'])
    ->prefix('recepcion')
    ->name('recepcion.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Recepcion\DashboardController::class, 'index'])->name('dashboard');

        // Pacientes
        Route::resource('pacientes', \App\Http\Controllers\Recepcion\PacienteController::class);
        Route::get('/pacientes/{paciente}/historial', [\App\Http\Controllers\Recepcion\PacienteController::class, 'historial'])->name('pacientes.historial');
        Route::post('/pacientes/{paciente}/crear-acceso', [\App\Http\Controllers\Recepcion\PacienteController::class, 'crearAcceso'])->name('pacientes.crear-acceso');

        // Agenda / disponibilidad
        Route::get('/agenda', [\App\Http\Controllers\Recepcion\AgendaController::class, 'index'])->name('agenda.index');
        Route::get('/agenda/disponibilidad', [\App\Http\Controllers\Recepcion\AgendaController::class, 'disponibilidad'])->name('agenda.disponibilidad');
        Route::get('/agenda/eventos', [\App\Http\Controllers\Recepcion\AgendaController::class, 'eventos'])->name('agenda.eventos');
        Route::get('/citas/medicos-por-especialidad', [\App\Http\Controllers\Recepcion\CitaController::class, 'medicosPorEspecialidad'])->name('citas.medicos-por-especialidad');
        Route::get('/citas/horarios-disponibles', [\App\Http\Controllers\Recepcion\CitaController::class, 'horariosDisponibles'])->name('citas.horarios-disponibles');

        // Citas
        Route::resource('citas', \App\Http\Controllers\Recepcion\CitaController::class);
        Route::patch('/citas/{cita}/confirmar', [\App\Http\Controllers\Recepcion\CitaController::class, 'confirmar'])->name('citas.confirmar');
        Route::patch('/citas/{cita}/cancelar', [\App\Http\Controllers\Recepcion\CitaController::class, 'cancelar'])->name('citas.cancelar');
        Route::patch('/citas/{cita}/no-asistio', [\App\Http\Controllers\Recepcion\CitaController::class, 'noAsistio'])->name('citas.no-asistio');

        // Caja / Pagos
        Route::get('/caja', [\App\Http\Controllers\Recepcion\CajaController::class, 'index'])->name('caja.index');
        Route::patch('/caja/pagos/{pago}/confirmar', [\App\Http\Controllers\Recepcion\CajaController::class, 'confirmarPago'])->name('caja.confirmar-pago');
        Route::patch('/caja/pagos/{pago}/rechazar', [\App\Http\Controllers\Recepcion\CajaController::class, 'rechazarPago'])->name('caja.rechazar-pago');
        Route::post('/caja/citas/{cita}/cobrar', [\App\Http\Controllers\Recepcion\CajaController::class, 'cobrarCita'])->name('caja.cobrar-cita');
        Route::get('/caja/recibo/{pago}', [\App\Http\Controllers\Recepcion\CajaController::class, 'recibo'])->name('caja.recibo');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO MÉDICO
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:medico'])
    ->prefix('medico')
    ->name('medico.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Medico\DashboardController::class, 'index'])->name('dashboard');

        // Agenda
        Route::get('/agenda', [\App\Http\Controllers\Medico\AgendaController::class, 'index'])->name('agenda.index');

        // Consultas
        Route::get('/consultas/{cita}', [\App\Http\Controllers\Medico\ConsultaController::class, 'show'])->name('consultas.show');
        Route::patch('/consultas/{cita}/iniciar', [\App\Http\Controllers\Medico\ConsultaController::class, 'iniciar'])->name('consultas.iniciar');
        Route::patch('/consultas/{cita}/finalizar', [\App\Http\Controllers\Medico\ConsultaController::class, 'finalizar'])->name('consultas.finalizar');
        Route::patch('/consultas/{cita}/no-asistio', [\App\Http\Controllers\Medico\ConsultaController::class, 'noAsistio'])->name('consultas.no-asistio');
        Route::put('/consultas/{consulta}', [\App\Http\Controllers\Medico\ConsultaController::class, 'update'])->name('consultas.update');

        // Historial clínico (lectura completa)
        Route::get('/pacientes/{paciente}/historial', [\App\Http\Controllers\Medico\HistorialController::class, 'show'])->name('pacientes.historial');

        // Recetas
        Route::get('/consultas/{consulta}/recetas/crear', [\App\Http\Controllers\Medico\RecetaController::class, 'create'])->name('recetas.create');
        Route::post('/consultas/{consulta}/recetas', [\App\Http\Controllers\Medico\RecetaController::class, 'store'])->name('recetas.store');
        Route::get('/recetas/{receta}', [\App\Http\Controllers\Medico\RecetaController::class, 'show'])->name('recetas.show');
        Route::get('/medicamentos/buscar', [\App\Http\Controllers\Medico\RecetaController::class, 'buscarMedicamentos'])->name('medicamentos.buscar');

        // Disponibilidad propia
        Route::get('/disponibilidad', [\App\Http\Controllers\Medico\DisponibilidadController::class, 'index'])->name('disponibilidad.index');
        Route::post('/disponibilidad', [\App\Http\Controllers\Medico\DisponibilidadController::class, 'store'])->name('disponibilidad.store');
        Route::delete('/disponibilidad/{horario}', [\App\Http\Controllers\Medico\DisponibilidadController::class, 'destroy'])->name('disponibilidad.destroy');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO FARMACÉUTICO
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:farmaceutico'])
    ->prefix('farmacia')
    ->name('farmacia.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Farmacia\DashboardController::class, 'index'])->name('dashboard');

        // Inventario
        Route::get('/inventario', [\App\Http\Controllers\Farmacia\InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/{inventario}/edit', [\App\Http\Controllers\Farmacia\InventarioController::class, 'edit'])->name('inventario.edit');
        Route::put('/inventario/{inventario}', [\App\Http\Controllers\Farmacia\InventarioController::class, 'update'])->name('inventario.update');
        Route::delete('/inventario/{inventario}', [\App\Http\Controllers\Farmacia\InventarioController::class, 'destroy'])->name('inventario.destroy');
        Route::get('/medicamentos/buscar', [\App\Http\Controllers\Farmacia\InventarioController::class, 'buscarMedicamentos'])->name('medicamentos.buscar');

        // Compras
        Route::get('/compras', [\App\Http\Controllers\Farmacia\CompraController::class, 'index'])->name('compras.index');
        Route::get('/compras/create', [\App\Http\Controllers\Farmacia\CompraController::class, 'create'])->name('compras.create');
        Route::post('/compras', [\App\Http\Controllers\Farmacia\CompraController::class, 'store'])->name('compras.store');
        Route::get('/compras/{compra}', [\App\Http\Controllers\Farmacia\CompraController::class, 'show'])->name('compras.show');

        // Despacho de recetas
        Route::get('/despacho', [\App\Http\Controllers\Farmacia\DespachoController::class, 'index'])->name('despacho.index');
        Route::get('/despacho/{receta}', [\App\Http\Controllers\Farmacia\DespachoController::class, 'show'])->name('despacho.show');
        Route::post('/despacho/{receta}/entregar', [\App\Http\Controllers\Farmacia\DespachoController::class, 'entregar'])->name('despacho.entregar');
        Route::patch('/despacho/{receta}/externo', [\App\Http\Controllers\Farmacia\DespachoController::class, 'marcarExterno'])->name('despacho.externo');

        // Caja farmacia
        Route::get('/caja', [\App\Http\Controllers\Farmacia\CajaController::class, 'index'])->name('caja.index');
        Route::patch('/caja/pagos/{pago}/confirmar', [\App\Http\Controllers\Farmacia\CajaController::class, 'confirmarPago'])->name('caja.confirmar-pago');
        Route::patch('/caja/pagos/{pago}/rechazar', [\App\Http\Controllers\Farmacia\CajaController::class, 'rechazarPago'])->name('caja.rechazar-pago');
        Route::get('/caja/recibo/{pago}', [\App\Http\Controllers\Farmacia\CajaController::class, 'recibo'])->name('caja.recibo');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO PACIENTE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:paciente'])
    ->prefix('paciente')
    ->name('paciente.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Paciente\DashboardController::class, 'index'])->name('dashboard');

        // Citas
        Route::get('/citas', [\App\Http\Controllers\Paciente\CitaController::class, 'index'])->name('citas.index');
        Route::get('/citas/solicitar', [\App\Http\Controllers\Paciente\CitaController::class, 'create'])->name('citas.create');
        Route::get('/citas/medicos-por-especialidad', [\App\Http\Controllers\Paciente\CitaController::class, 'medicosPorEspecialidad'])->name('citas.medicos-por-especialidad');
        Route::post('/citas', [\App\Http\Controllers\Paciente\CitaController::class, 'store'])->name('citas.store');
        Route::get('/citas/horarios-disponibles', [\App\Http\Controllers\Paciente\CitaController::class, 'horariosDisponibles'])->name('citas.horarios-disponibles');
        Route::patch('/citas/{cita}/cancelar', [\App\Http\Controllers\Paciente\CitaController::class, 'cancelar'])->name('citas.cancelar');

        // Recetas
        Route::get('/recetas', [\App\Http\Controllers\Paciente\RecetaController::class, 'index'])->name('recetas.index');
        Route::get('/recetas/{receta}', [\App\Http\Controllers\Paciente\RecetaController::class, 'show'])->name('recetas.show');

        // Historial clínico
        Route::get('/historial', [\App\Http\Controllers\Paciente\HistorialController::class, 'index'])->name('historial.index');

        // Pagos
        Route::get('/pagos', [\App\Http\Controllers\Paciente\PagoController::class, 'index'])->name('pagos.index');
        Route::post('/pagos/{pago}/subir-comprobante', [\App\Http\Controllers\Paciente\PagoController::class, 'subirComprobante'])->name('pagos.subir-comprobante');
    });

require __DIR__ . '/auth.php';
