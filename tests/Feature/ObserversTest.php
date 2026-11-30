<?php

namespace Tests\Feature;

use App\Models\Auditoria;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\DetalleCompra;
use App\Models\Especialidad;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Receta;
use App\Models\User;
use App\Notifications\CitaCancelada;
use App\Notifications\CitaConfirmada;
use App\Notifications\NuevaCitaAgendada;
use App\Notifications\StockBajo;
use App\Services\DisponibilidadService;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * No usa RefreshDatabase: una migración existente contiene "MODIFY COLUMN",
 * que solo funciona en MySQL. Se cargan todas las demás en SQLite en memoria.
 */
class ObserversTest extends TestCase
{
    private User $recepcionista;

    private User $farmaceutico;

    private User $usuarioMedico;

    private User $usuarioPaciente;

    private Medico $medico;

    private Paciente $paciente;

    protected function setUp(): void
    {
        parent::setUp();

        // Protección: estas pruebas nunca deben ejecutarse sobre la base de datos real
        if (DB::getDriverName() !== 'sqlite' || DB::getDatabaseName() !== ':memory:') {
            $this->markTestSkipped('Requiere SQLite en memoria.');
        }

        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Requiere la extensión pdo_sqlite.');
        }

        $migraciones = array_values(array_filter(
            glob(database_path('migrations/*.php')),
            fn (string $ruta) => ! str_contains($ruta, 'add_externo_estado_to_recetas_table')
        ));
        $this->artisan('migrate', ['--path' => $migraciones, '--realpath' => true])->assertSuccessful();

        $this->withoutVite();
        $this->crearDatosBase();
    }

    public function test_confirmar_cita_avisa_una_vez_al_paciente_y_audita_una_vez(): void
    {
        $cita = $this->crearCita();
        $this->limpiarRegistros();

        $this->actingAs($this->recepcionista)
            ->patch(route('recepcion.citas.confirmar', $cita))
            ->assertSessionHas('success');

        $this->assertAvisos(1, $this->usuarioPaciente, CitaConfirmada::class);
        $this->assertSame(1, DB::table('notifications')->count());
        $this->assertAuditoria(['confirmar']);
        $this->assertSame($this->recepcionista->id, Auditoria::first()->user_id);
    }

    public function test_recepcion_crea_cita_confirmada_y_avisa_a_medico_y_paciente(): void
    {
        $this->mock(DisponibilidadService::class)
            ->shouldReceive('slotDisponible')->andReturnTrue();

        $this->actingAs($this->recepcionista)
            ->post(route('recepcion.citas.store'), [
                'paciente_id' => $this->paciente->id,
                'especialidad_id' => $this->medico->especialidad_id,
                'medico_id' => $this->medico->id,
                'fecha' => now()->addDays(3)->toDateString(),
                'hora_inicio' => '09:00',
                'hora_fin' => '09:30',
            ])
            ->assertSessionHas('success');

        $this->assertAvisos(1, $this->usuarioMedico, NuevaCitaAgendada::class);
        $this->assertAvisos(1, $this->usuarioPaciente, CitaConfirmada::class);
        $this->assertSame(2, DB::table('notifications')->count());
        $this->assertAuditoria(['crear']);
    }

    public function test_paciente_solicita_cita_y_solo_se_avisa_al_medico(): void
    {
        $this->mock(DisponibilidadService::class)
            ->shouldReceive('slotDisponible')->andReturnTrue();

        $this->actingAs($this->usuarioPaciente)
            ->post(route('paciente.citas.store'), [
                'especialidad_id' => $this->medico->especialidad_id,
                'medico_id' => $this->medico->id,
                'fecha' => now()->addDays(3)->toDateString(),
                'hora_inicio' => '09:00',
                'hora_fin' => '09:30',
            ])
            ->assertSessionHas('success');

        $this->assertAvisos(1, $this->usuarioMedico, NuevaCitaAgendada::class);
        $this->assertSame(1, DB::table('notifications')->count());
        $this->assertAuditoria(['crear']);
    }

    public function test_cancelar_cita_avisa_una_vez_al_medico(): void
    {
        $cita = $this->crearCita();
        $this->limpiarRegistros();

        $this->actingAs($this->recepcionista)
            ->patch(route('recepcion.citas.cancelar', $cita))
            ->assertSessionHas('success');

        $this->assertAvisos(1, $this->usuarioMedico, CitaCancelada::class);
        $this->assertSame(1, DB::table('notifications')->count());
        $this->assertAuditoria(['cancelar']);
    }

    public function test_editar_y_eliminar_cita_auditan_una_vez_sin_avisos(): void
    {
        $cita = $this->crearCita(['estado' => 'cancelada']);
        $this->limpiarRegistros();

        $cita->update(['motivo' => 'Control general']);
        $this->assertAuditoria(['actualizar']);

        $this->limpiarRegistros();
        $this->actingAs($this->recepcionista)
            ->delete(route('recepcion.citas.destroy', $cita))
            ->assertSessionHas('success');

        $this->assertAuditoria(['eliminar']);
        $this->assertSame(0, DB::table('notifications')->count());
    }

    public function test_paciente_sin_cuenta_web_se_omite_sin_error(): void
    {
        $this->paciente->update(['user_id' => null]);

        $this->crearCita()->update(['estado' => 'confirmada']);

        $this->assertSame(0, DB::table('notifications')->where('type', CitaConfirmada::class)->count());
        $this->assertAvisos(1, $this->usuarioMedico, NuevaCitaAgendada::class);
    }

    public function test_cita_revertida_no_genera_aviso_ni_auditoria(): void
    {
        $this->revertir(fn () => $this->crearCita());

        $this->assertSame(0, Cita::count());
        $this->assertSame(0, DB::table('notifications')->count());
        $this->assertAuditoria([]);
    }

    public function test_stock_bajo_avisa_a_todos_los_farmaceuticos_una_vez_por_cruce(): void
    {
        $otro = $this->crearUsuario('farmaceutico');
        $lote = $this->crearLote($this->crearMedicamento(), 12);

        $lote->decrement('stock_disponible', 1);
        $this->assertSame(0, DB::table('notifications')->count());

        // 11 → 10: llega justo al mínimo y cruza
        $lote->decrement('stock_disponible', 1);
        $lote->decrement('stock_disponible', 3);
        $this->assertAvisos(1, $this->farmaceutico, StockBajo::class);
        $this->assertAvisos(1, $otro, StockBajo::class);
        $this->assertSame(2, DB::table('notifications')->count());

        // Se repone y vuelve a cruzar, ahora con save(): corresponde un aviso nuevo
        $lote->increment('stock_disponible', 10);
        $lote->stock_disponible = 5;
        $lote->save();
        $this->assertAvisos(2, $this->farmaceutico, StockBajo::class);
    }

    public function test_despacho_con_varios_lotes_genera_un_solo_aviso(): void
    {
        $medicamento = $this->crearMedicamento();
        // Con los datos posteriores al commit, este reparto no detectaría el cruce
        foreach ([3, 3, 3, 5] as $i => $stock) {
            $this->crearLote($medicamento, $stock, now()->addMonths($i + 1)->toDateString());
        }

        $consulta = Consulta::create(['cita_id' => $this->crearCita()->id]);
        $receta = Receta::create([
            'consulta_id' => $consulta->id,
            'medico_id' => $this->medico->id,
            'fecha_emision' => today(),
        ]);
        $detalle = $receta->detalles()->create([
            'medicamento_id' => $medicamento->id,
            'dosis' => '1 cada 8 horas',
            'cantidad_prescrita' => 20,
        ]);
        $this->limpiarRegistros();

        $entregar = fn (int $cantidad) => $this->actingAs($this->farmaceutico)
            ->post(route('farmacia.despacho.entregar', $receta), [
                'detalles' => [['receta_detalle_id' => $detalle->id, 'cantidad_entregar' => $cantidad]],
            ])
            ->assertSessionHas('success');

        $entregar(9);
        $this->assertSame(5, $medicamento->stock_total);
        $this->assertAvisos(1, $this->farmaceutico, StockBajo::class);

        $entregar(2);
        $this->assertSame(3, $medicamento->stock_total);
        $this->assertAvisos(1, $this->farmaceutico, StockBajo::class);
        $this->assertAuditoria(['despacho', 'despacho']);
    }

    public function test_ajustar_lotes_sin_cambiar_el_total_no_avisa(): void
    {
        // Un total por encima del mínimo y otro que ya estaba en el mínimo
        foreach ([6, 4] as $stockDestino) {
            $medicamento = $this->crearMedicamento("Medicamento {$stockDestino}");
            $origen = $this->crearLote($medicamento, 6);
            $destino = $this->crearLote($medicamento, $stockDestino);

            $this->actingAs($this->farmaceutico)
                ->post(route('farmacia.inventario.ajustar-lote', $medicamento), [
                    'lote_origen_id' => $origen->id,
                    'lote_destino_id' => $destino->id,
                    'cantidad' => 3,
                    'motivo' => 'Corrección',
                ])
                ->assertSessionHas('success');

            $this->assertSame(6 + $stockDestino, $medicamento->stock_total);
        }

        $this->assertSame(0, DB::table('notifications')->count());
    }

    public function test_descuento_revertido_no_avisa(): void
    {
        $lote = $this->crearLote($this->crearMedicamento(), 12);

        $this->revertir(fn () => $lote->decrement('stock_disponible', 5));

        $this->assertSame(12, $lote->fresh()->stock_disponible);
        $this->assertSame(0, DB::table('notifications')->count());
    }

    public function test_compra_fallida_no_genera_avisos_ni_auditoria(): void
    {
        DetalleCompra::creating(fn () => throw new RuntimeException('Fallo simulado'));

        $this->actingAs($this->farmaceutico)
            ->post(route('farmacia.compras.store'), [
                'proveedor' => 'Proveedor',
                'fecha_compra' => today()->toDateString(),
                'items' => [[
                    'nombre' => 'Nuevo',
                    'unidad' => 'tabletas',
                    'precio_compra' => 1,
                    'precio_venta' => 2,
                    'stock_minimo' => 10,
                    'cantidad' => 5,
                ]],
            ])
            ->assertServerError();

        $this->assertSame(0, MedicamentoCatalogo::count());
        $this->assertSame(0, DB::table('notifications')->count());
        $this->assertAuditoria([]);
    }

    public function test_compra_de_medicamento_nuevo_se_registra(): void
    {
        $this->actingAs($this->farmaceutico)
            ->post(route('farmacia.compras.store'), [
                'proveedor' => 'Proveedor',
                'fecha_compra' => today()->toDateString(),
                'items' => [[
                    'nombre' => 'Nuevo',
                    'unidad' => 'tabletas',
                    'precio_compra' => 1,
                    'precio_venta' => 2,
                    'stock_minimo' => 10,
                    'cantidad' => 50,
                ]],
            ])
            ->assertSessionHas('success');

        $medicamento = MedicamentoCatalogo::sole();
        $this->assertSame(0, DB::table('medicamentos')->count());
        $this->assertSame(50, $medicamento->stock_total);
        $this->assertTrue(DetalleCompra::sole()->medicamento->is($medicamento));
        $this->assertAuditoria(['crear', 'crear']); // medicamento y resumen de la compra
    }

    public function test_pantalla_de_despacho_muestra_los_lotes_del_medicamento_recetado(): void
    {
        $this->crearLote($this->crearMedicamento('Ácido Fólico'), 465);
        $recetado = MedicamentoCatalogo::create([
            'nombre' => 'Ácido Fólico',
            'concentracion' => '1mg',
            'unidad' => 'tabletas',
            'activo' => true,
        ]);
        $lote = $this->crearLote($recetado, 8);

        $consulta = Consulta::create(['cita_id' => $this->crearCita()->id]);
        $receta = Receta::create([
            'consulta_id' => $consulta->id,
            'medico_id' => $this->medico->id,
            'fecha_emision' => today(),
        ]);
        $detalle = $receta->detalles()->create([
            'medicamento_id' => $recetado->id,
            'dosis' => '1 al día',
            'cantidad_prescrita' => 20,
        ]);

        $this->actingAs($this->farmaceutico)
            ->get(route('farmacia.despacho.show', $receta))
            ->assertOk()
            ->assertViewHas('lotesDisponibles', fn (array $lotes) => $lotes[$detalle->id]->modelKeys() === [$lote->id]);
    }

    public function test_crear_editar_y_eliminar_medicamento_auditan_una_vez(): void
    {
        $medicamento = $this->crearMedicamento();
        $this->assertAuditoria(['crear']);

        $this->limpiarRegistros();
        $this->actingAs($this->farmaceutico)
            ->put(route('farmacia.inventario.update', $medicamento), ['precio_venta' => 9, 'stock_minimo' => 10])
            ->assertSessionHas('success');
        $this->assertAuditoria(['actualizar']);

        $this->limpiarRegistros();
        $medicamento->delete();
        $this->assertAuditoria(['eliminar']);
    }

    public function test_campanita_se_muestra_y_marca_como_leidas_solo_las_propias(): void
    {
        $this->crearCita(['estado' => 'confirmada']);

        $this->actingAs($this->usuarioPaciente)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Cita confirmada')
            ->assertSee('Marcar como leídas');

        $this->patch(route('notificaciones.leidas'))->assertRedirect();

        $this->assertSame(0, $this->usuarioPaciente->unreadNotifications()->count());
        $this->assertSame(1, $this->usuarioMedico->unreadNotifications()->count());
        $this->get(route('profile.edit'))
            ->assertSee('Cita confirmada')
            ->assertDontSee('Marcar como leídas');
    }

    public function test_marcar_como_leidas_funciona_para_todos_los_roles_y_exige_sesion(): void
    {
        $this->patch(route('notificaciones.leidas'))->assertRedirect(route('login'));

        foreach (Role::pluck('name') as $rol) {
            $this->actingAs($this->crearUsuario($rol))
                ->from('/profile')
                ->patch(route('notificaciones.leidas'))
                ->assertRedirect('/profile');
        }
    }

    private function crearDatosBase(): void
    {
        foreach (['administrador', 'recepcionista', 'medico', 'farmaceutico', 'paciente'] as $rol) {
            Role::create(['name' => $rol]);
        }

        $this->recepcionista = $this->crearUsuario('recepcionista');
        $this->farmaceutico = $this->crearUsuario('farmaceutico');
        $this->usuarioMedico = $this->crearUsuario('medico');
        $this->usuarioPaciente = $this->crearUsuario('paciente');

        $especialidad = Especialidad::create(['nombre' => 'Medicina General', 'precio_base' => 100]);

        $this->medico = Medico::create([
            'user_id' => $this->usuarioMedico->id,
            'especialidad_id' => $especialidad->id,
            'nombres' => 'Ana',
            'apellidos' => 'Médica',
            'ci' => '100',
        ]);

        $this->paciente = Paciente::create([
            'user_id' => $this->usuarioPaciente->id,
            'nombres' => 'Luis',
            'apellidos' => 'Paciente',
            'ci' => '200',
            'fecha_nacimiento' => '1990-01-01',
            'genero' => 'otro',
        ]);
    }

    private function crearUsuario(string $rol): User
    {
        return User::factory()->create()->assignRole($rol);
    }

    private function crearCita(array $datos = []): Cita
    {
        return Cita::create([
            'paciente_id' => $this->paciente->id,
            'medico_id' => $this->medico->id,
            'especialidad_id' => $this->medico->especialidad_id,
            'fecha' => now()->addDays(5)->toDateString(),
            'hora_inicio' => '10:00',
            'hora_fin' => '10:30',
            'estado' => 'pendiente',
            ...$datos,
        ]);
    }

    private function crearMedicamento(string $nombre = 'Paracetamol'): MedicamentoCatalogo
    {
        return MedicamentoCatalogo::create([
            'nombre' => $nombre,
            'unidad' => 'tabletas',
            'precio_venta' => 2,
            'stock_minimo' => 10,
            'activo' => true,
        ]);
    }

    private function crearLote(MedicamentoCatalogo $medicamento, int $stock, ?string $vence = null): MedicamentoLote
    {
        return MedicamentoLote::create([
            'catalogo_id' => $medicamento->id,
            'stock_inicial' => $stock,
            'stock_disponible' => $stock,
            'fecha_vencimiento' => $vence,
            'activo' => true,
        ]);
    }

    private function limpiarRegistros(): void
    {
        DB::table('notifications')->delete();
        DB::table('auditoria')->delete();
    }

    private function revertir(callable $accion): void
    {
        try {
            DB::transaction(function () use ($accion) {
                $accion();
                throw new RuntimeException('Fallo simulado');
            });
        } catch (RuntimeException $e) {
            $this->assertSame('Fallo simulado', $e->getMessage());
        }
    }

    private function assertAvisos(int $cantidad, User $usuario, string $tipo): void
    {
        $this->assertSame($cantidad, $usuario->notifications()->where('type', $tipo)->count());
    }

    private function assertAuditoria(array $acciones): void
    {
        $this->assertSame($acciones, Auditoria::orderBy('id')->pluck('accion')->all());
    }
}
