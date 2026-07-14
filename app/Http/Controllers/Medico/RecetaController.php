<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Consulta;
use App\Models\Medicamento;
use App\Models\Receta;
use App\Models\RecetaDetalle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\MedicamentoCatalogo;

class RecetaController extends Controller
{
    public function create(Consulta $consulta): View
    {
        $this->autorizar($consulta);

        return view('medico.recetas.create', compact('consulta'));
    }
    
    public function store(Request $request, Consulta $consulta): RedirectResponse
    {
        $this->autorizar($consulta);

        $data = $request->validate([
            'indicaciones_generales' => 'nullable|string|max:1000',
            'medicamentos' => 'required|array|min:1',
            'medicamentos.*.medicamento_id' => 'required|exists:medicamento_catalogo,id',
            'medicamentos.*.dosis' => 'required|string|max:100',
            'medicamentos.*.via_administracion' => 'nullable|string|max:50',
            'medicamentos.*.duracion_dias' => 'nullable|integer|min:1|max:365',
            'medicamentos.*.cantidad_prescrita' => 'required|integer|min:1|max:1000',
            'medicamentos.*.indicaciones' => 'nullable|string|max:500',
        ]);

        $medico = Auth::user()->medico;

        $receta = Receta::create([
            'consulta_id' => $consulta->id,
            'medico_id' => $medico->id,
            'fecha_emision' => now()->toDateString(),
            'indicaciones_generales' => $data['indicaciones_generales'] ?? null,
            'estado_despacho' => 'pendiente',
        ]);

        foreach ($data['medicamentos'] as $med) {
            RecetaDetalle::create([
                'receta_id' => $receta->id,
                'medicamento_id' => $med['medicamento_id'],
                'dosis' => $med['dosis'],
                'via_administracion' => $med['via_administracion'] ?? null,
                'duracion_dias' => $med['duracion_dias'] ?? null,
                'cantidad_prescrita' => $med['cantidad_prescrita'],
                'cantidad_entregada' => 0,
                'indicaciones' => $med['indicaciones'] ?? null,
                'estado' => 'pendiente',
            ]);
        }

        Auditoria::registrar('crear', 'recetas', "Receta #{$receta->id} emitida para consulta #{$consulta->id}");

        return redirect()->route('medico.consultas.show', $consulta->cita)
            ->with('success', 'Receta emitida correctamente.');
    }

    /**
     * Busca medicamentos por nombre (AJAX, autocompletado).
     */
    public function buscarMedicamentos(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = trim($request->get('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $medicamentos = MedicamentoCatalogo::activos()
            ->where('nombre', 'like', "%{$query}%")
            ->orderBy('nombre')
            ->take(10)
            ->get();

        return response()->json($medicamentos->map(fn($m) => [
            'id' => $m->id,
            'nombre' => trim("{$m->nombre} {$m->concentracion}"),
            'unidad' => $m->unidad,
        ]));
    }

    public function show(Receta $receta): View
    {
        $receta->load(['detalles.medicamento', 'medico', 'consulta.cita.paciente']);

        $medico = Auth::user()->medico;
        if ($receta->medico_id !== $medico->id) {
            abort(403);
        }

        return view('medico.recetas.show', compact('receta'));
    }

    private function autorizar(Consulta $consulta): void
    {
        $medico = Auth::user()->medico;

        if ($consulta->cita->medico_id !== $medico->id) {
            abort(403, 'No tienes permiso para esta consulta.');
        }
    }
}
