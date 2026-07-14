<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\HistorialClinico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Notifications\RecetaEmitida;

class ConsultaController extends Controller
{
    /**
     * Muestra la pantalla de atención de la consulta (datos del paciente,
     * formulario de diagnóstico, signos vitales, recetas).
     */
    public function show(Cita $cita): View
    {
        $this->autorizar($cita);

        $cita->load(['paciente', 'especialidad', 'consulta.recetas.detalles.medicamento']);

        // Historial clínico previo del paciente (consultas anteriores)
        $historialPrevio = HistorialClinico::where('paciente_id', $cita->paciente_id)
            ->where('consulta_id', '!=', $cita->consulta?->id)
            ->with('consulta')
            ->ordenadoReciente()
            ->take(5)
            ->get();

        return view('medico.consultas.show', compact('cita', 'historialPrevio'));
    }

    /**
     * Inicia la consulta: crea el registro en `consultas` y marca hora de inicio.
     */
    public function iniciar(Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);

        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede iniciarse.');
        }

        $consulta = $cita->consulta ?? Consulta::create([
            'cita_id' => $cita->id,
        ]);

        if (! $consulta->iniciada_en) {
            $consulta->update(['iniciada_en' => now()]);
        }

        Auditoria::registrar('iniciar_consulta', 'consultas', "Consulta iniciada para cita #{$cita->id}");

        return redirect()->route('medico.consultas.show', $cita);
    }

    /**
     * Guarda diagnóstico, observaciones y signos vitales (puede llamarse varias veces mientras la consulta está en curso).
     */
    public function update(Request $request, Consulta $consulta): RedirectResponse
    {
        $cita = $consulta->cita;
        $this->autorizar($cita);

        $data = $request->validate([
            'motivo_consulta' => 'nullable|string|max:1000',
            'diagnostico' => 'nullable|string|max:2000',
            'observaciones' => 'nullable|string|max:2000',
            'peso' => 'nullable|numeric|min:0|max:999',
            'talla' => 'nullable|numeric|min:0|max:999',
            'presion_sistolica' => 'nullable|numeric|min:0|max:999',
            'presion_diastolica' => 'nullable|numeric|min:0|max:999',
            'temperatura' => 'nullable|numeric|min:0|max:99.9',
        ]);

        $consulta->update($data);

        return back()->with('success', 'Información de la consulta guardada.');
    }

    /**
     * Finaliza la consulta: marca hora fin, actualiza estado de la cita a "atendida"
     * y registra entrada en el historial clínico del paciente.
     */
    public function finalizar(Request $request, Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);

        $consulta = $cita->consulta;

        if (! $consulta || ! $consulta->iniciada_en) {
            return back()->with('error', 'Debes iniciar la consulta antes de finalizarla.');
        }

        if (empty($consulta->diagnostico)) {
            return back()->with('error', 'Debes registrar un diagnóstico antes de finalizar la consulta.');
        }

        $consulta->update(['finalizada_en' => now()]);

        $cita->update(['estado' => 'atendida']);

        // Registrar en historial clínico
        HistorialClinico::create([
            'paciente_id' => $cita->paciente_id,
            'consulta_id' => $consulta->id,
            'fecha' => $cita->fecha,
            'tipo' => 'consulta',
            'descripcion' => "Consulta de {$cita->especialidad->nombre} con {$cita->medico->nombre_completo}. Diagnóstico: {$consulta->diagnostico}",
            'registrado_por' => Auth::id(),
        ]);

        Auditoria::registrar('finalizar_consulta', 'consultas', "Consulta finalizada para cita #{$cita->id}");

        $consulta->load('recetas.detalles.medicamento');
        foreach ($consulta->recetas as $receta) {
            if ($cita->paciente->user) {
                $cita->paciente->user->notify(new RecetaEmitida($receta));
            }
        }

        return redirect()->route('medico.agenda.index')
            ->with('success', 'Consulta finalizada correctamente.');
    }

    /**
     * Marca la cita como "no asistió" (paciente no se presentó).
     */
    public function noAsistio(Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);

        if (! in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no puede marcarse como no asistió.');
        }

        $cita->update(['estado' => 'no_asistio']);

        // Si tenía pago confirmado, convertirlo en crédito (válido 30 días)
        $pagoConfirmado = $cita->pagos()->where('estado', 'pagado')->first();
        if ($pagoConfirmado) {
            $paciente = $cita->paciente;
            $paciente->update([
                'credito' => $paciente->credito + $pagoConfirmado->monto,
                'credito_expira_en' => now()->addDays(30),
            ]);

            Auditoria::registrar(
                'credito',
                'citas',
                "Crédito de Bs. {$pagoConfirmado->monto} asignado a paciente #{$paciente->id} por no-show en cita #{$cita->id}"
            );
        }

        Auditoria::registrar('no_asistio', 'citas', "Cita #{$cita->id} marcada como no asistió por el médico");

        return redirect()->route('medico.agenda.index')
            ->with('success', 'Cita marcada como no asistió.');
    }

    /**
     * Verifica que la cita pertenezca al médico autenticado.
     */
    private function autorizar(Cita $cita): void
    {
        $medico = Auth::user()->medico;

        if ($cita->medico_id !== $medico->id) {
            abort(403, 'No tienes permiso para acceder a esta cita.');
        }
    }
}
