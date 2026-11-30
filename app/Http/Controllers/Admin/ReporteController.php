<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\MedicamentoCatalogo;
use App\Models\MedicamentoLote;
use App\Models\Paciente;
use App\Models\Pago;
use App\Models\VentaMedicamento;
use App\Models\Medico;
use App\Models\Especialidad;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Dashboard principal de reportes.
     */
    public function index(): View
    {
        return view('admin.reportes.index');
    }

    /**
     * Endpoint central que despacha los datos según el módulo solicitado.
     */
    public function datos(Request $request): JsonResponse
    {
        $request->validate([
            'modulo' => 'required|string',
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
            'agrupacion' => 'nullable|in:dia,semana,mes,anio',
        ]);

        $desde = Carbon::parse($request->desde)->startOfDay();
        $hasta = Carbon::parse($request->hasta)->endOfDay();
        $agrupacion = $request->agrupacion ?? 'dia';

        return match ($request->modulo) {
            'citas' => $this->datosCitas($desde, $hasta, $agrupacion),
            'ingresos' => $this->datosIngresos($desde, $hasta, $agrupacion),
            'pacientes' => $this->datosPacientes($desde, $hasta, $agrupacion),
            'productividad' => $this->datosProductividad($desde, $hasta),
            'inventario' => $this->datosInventario($desde, $hasta),
            'ocupacion' => $this->datosOcupacion($desde, $hasta),
            'cancelaciones' => $this->datosCancelaciones($desde, $hasta),
            'retencion' => $this->datosRetencion($desde, $hasta),
            default => response()->json(['error' => 'Módulo no encontrado'], 404),
        };
    }

    // -------------------------------------------------------------------------
    // MÓDULO: CITAS
    // -------------------------------------------------------------------------
    private function datosCitas(Carbon $desde, Carbon $hasta, string $agrupacion): JsonResponse
    {
        $citas = Cita::with(['especialidad', 'medico'])
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->get();

        // Tendencia por período
        $tendencia = $this->agruparPorPeriodo($citas, 'fecha', $agrupacion);

        // Por estado
        $porEstado = $citas->groupBy('estado')->map->count();

        // Por especialidad
        $porEspecialidad = $citas->groupBy('especialidad.nombre')->map->count()
            ->sortByDesc(fn($v) => $v)->take(8);

        // Por médico
        $porMedico = $citas->groupBy('medico.nombre_completo')->map->count()
            ->sortByDesc(fn($v) => $v)->take(8);

        // Por día de la semana
        $porDiaSemana = $citas->groupBy(fn($c) => Carbon::parse($c->fecha)->dayOfWeek)
            ->map->count();
        $diasNombres = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

        return response()->json([
            'resumen' => [
                'total' => $citas->count(),
                'atendidas' => $citas->where('estado', 'atendida')->count(),
                'canceladas' => $citas->where('estado', 'cancelada')->count(),
                'no_asistio' => $citas->where('estado', 'no_asistio')->count(),
                'pendientes' => $citas->whereIn('estado', ['pendiente', 'confirmada'])->count(),
            ],
            'tendencia' => $tendencia,
            'por_estado' => [
                'labels' => $porEstado->keys()->map(fn($k) => ucfirst(str_replace('_', ' ', $k)))->values(),
                'data' => $porEstado->values(),
            ],
            'por_especialidad' => [
                'labels' => $porEspecialidad->keys()->values(),
                'data' => $porEspecialidad->values(),
            ],
            'por_medico' => [
                'labels' => $porMedico->keys()->values(),
                'data' => $porMedico->values(),
            ],
            'por_dia_semana' => [
                'labels' => collect(range(0, 6))->map(fn($d) => $diasNombres[$d])->values(),
                'data' => collect(range(0, 6))->map(fn($d) => $porDiaSemana[$d] ?? 0)->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: INGRESOS
    // -------------------------------------------------------------------------
    private function datosIngresos(Carbon $desde, Carbon $hasta, string $agrupacion): JsonResponse
    {
        $pagos = Pago::with('pagable')
            ->where('estado', 'pagado')
            ->whereBetween('confirmado_en', [$desde, $hasta])
            ->get();

        $pagosConsultas = $pagos->filter(fn($p) => $p->pagable_type === \App\Models\Cita::class);
        $pagosMedicamentos = $pagos->filter(fn($p) => $p->pagable_type === VentaMedicamento::class);

        // Tendencia de ingresos por período
        $tendenciaConsultas = $this->agruparMontoPorPeriodo($pagosConsultas, 'confirmado_en', $agrupacion);
        $tendenciaMedicamentos = $this->agruparMontoPorPeriodo($pagosMedicamentos, 'confirmado_en', $agrupacion);

        // Todos los períodos combinados
        $todosLosPeriodos = collect($tendenciaConsultas['labels'])
            ->merge($tendenciaMedicamentos['labels'])
            ->unique()->sort()->values();

        // Por método de pago
        $porMetodo = $pagos->groupBy('metodo')->map(fn($g) => $g->sum('monto'));

        return response()->json([
            'resumen' => [
                'total' => $pagos->sum('monto'),
                'consultas' => $pagosConsultas->sum('monto'),
                'medicamentos' => $pagosMedicamentos->sum('monto'),
                'efectivo' => $pagos->where('metodo', 'efectivo')->sum('monto'),
                'qr' => $pagos->where('metodo', 'qr')->sum('monto'),
                'transacciones' => $pagos->count(),
            ],
            'tendencia' => [
                'labels' => $todosLosPeriodos,
                'consultas' => $todosLosPeriodos->map(fn($p) => $this->valorEnPeriodo($tendenciaConsultas, $p))->values(),
                'medicamentos' => $todosLosPeriodos->map(fn($p) => $this->valorEnPeriodo($tendenciaMedicamentos, $p))->values(),
            ],
            'por_metodo' => [
                'labels' => $porMetodo->keys()->map(fn($k) => $k === 'qr' ? 'QR' : 'Efectivo')->values(),
                'data' => $porMetodo->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: PACIENTES
    // -------------------------------------------------------------------------
    private function datosPacientes(Carbon $desde, Carbon $hasta, string $agrupacion): JsonResponse
    {
        $pacientesNuevos = Paciente::whereBetween('created_at', [$desde, $hasta])->get();

        // Por género
        $porGenero = $pacientesNuevos->groupBy('genero')->map->count();

        // Por rango de edad
        $porEdad = $pacientesNuevos->groupBy(function ($p) {
            $edad = $p->edad;
            if ($edad < 13) return '0-12 años';
            if ($edad < 18) return '13-17 años';
            if ($edad < 30) return '18-29 años';
            if ($edad < 45) return '30-44 años';
            if ($edad < 60) return '45-59 años';
            return '60+ años';
        })->map->count();

        // Tendencia de nuevos pacientes
        $tendencia = $this->agruparPorPeriodo($pacientesNuevos, 'created_at', $agrupacion);

        // Pacientes recurrentes (más de una cita en el período)
        $recurrentes = Cita::whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->where('estado', 'atendida')
            ->select('paciente_id', \DB::raw('COUNT(*) as total_citas'))
            ->groupBy('paciente_id')
            ->having('total_citas', '>', 1)
            ->count();

        $totalConCitas = Cita::whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->where('estado', 'atendida')
            ->distinct('paciente_id')
            ->count('paciente_id');

        // Tipo de sangre
        $porSangre = Paciente::whereNotNull('tipo_sangre')
            ->get()
            ->groupBy('tipo_sangre')
            ->map->count()
            ->sortByDesc(fn($v) => $v);

        return response()->json([
            'resumen' => [
                'nuevos' => $pacientesNuevos->count(),
                'total' => Paciente::count(),
                'recurrentes' => $recurrentes,
                'tasa_retencion' => $totalConCitas > 0 ? round(($recurrentes / $totalConCitas) * 100, 1) : 0,
            ],
            'tendencia' => $tendencia,
            'por_genero' => [
                'labels' => $porGenero->keys()->map(fn($k) => ucfirst($k))->values(),
                'data' => $porGenero->values(),
            ],
            'por_edad' => [
                'labels' => $porEdad->keys()->values(),
                'data' => $porEdad->values(),
            ],
            'por_sangre' => [
                'labels' => $porSangre->keys()->values(),
                'data' => $porSangre->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: PRODUCTIVIDAD MÉDICOS
    // -------------------------------------------------------------------------
    private function datosProductividad(Carbon $desde, Carbon $hasta): JsonResponse
    {
        $medicos = Medico::with(['especialidad', 'citas' => function ($q) use ($desde, $hasta) {
            $q->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()]);
        }])->activos()->get();

        $datos = $medicos->map(function ($medico) use ($desde, $hasta) {
            $citas = $medico->citas;
            $atendidas = $citas->where('estado', 'atendida');

            // Ingresos generados por este médico
            $ingresos = Pago::where('estado', 'pagado')
                ->where('pagable_type', Cita::class)
                ->whereIn('pagable_id', $atendidas->pluck('id'))
                ->sum('monto');

            // Tiempo promedio de espera (días entre created_at de cita y fecha de cita)
            $tiempoPromedio = $atendidas->avg(
                fn($c) =>
                Carbon::parse($c->created_at)->diffInDays(Carbon::parse($c->fecha))
            );

            return [
                'nombre' => $medico->nombre_completo,
                'especialidad' => $medico->especialidad->nombre,
                'total_citas' => $citas->count(),
                'atendidas' => $atendidas->count(),
                'canceladas' => $citas->where('estado', 'cancelada')->count(),
                'no_asistio' => $citas->where('estado', 'no_asistio')->count(),
                'ingresos' => round($ingresos, 2),
                'tiempo_promedio_espera' => round($tiempoPromedio ?? 0, 1),
                'tasa_asistencia' => $citas->count() > 0
                    ? round(($atendidas->count() / $citas->count()) * 100, 1)
                    : 0,
            ];
        })->sortByDesc('atendidas')->values();

        return response()->json([
            'medicos' => $datos,
            'ranking_consultas' => [
                'labels' => $datos->pluck('nombre')->values(),
                'data' => $datos->pluck('atendidas')->values(),
            ],
            'ranking_ingresos' => [
                'labels' => $datos->sortByDesc('ingresos')->pluck('nombre')->values(),
                'data' => $datos->sortByDesc('ingresos')->pluck('ingresos')->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: INVENTARIO/FARMACIA
    // -------------------------------------------------------------------------
    private function datosInventario(Carbon $desde, Carbon $hasta): JsonResponse
    {
        // Medicamentos más despachados
        $masVendidos = \App\Models\DetalleVenta::with('medicamento')
            ->whereHas('venta', fn($q) => $q->whereBetween('fecha_venta', [$desde->toDateString(), $hasta->toDateString()]))
            ->select('medicamento_id', \DB::raw('SUM(cantidad) as total_vendido'), \DB::raw('SUM(subtotal) as total_ingresos'))
            ->groupBy('medicamento_id')
            ->orderByDesc('total_vendido')
            ->take(10)
            ->get();

        // Stock crítico actual
        $stockCritico = MedicamentoCatalogo::activos()->get()->filter(fn($m) => $m->stock_total <= $m->stock_minimo);

        // Lotes por vencer en 30 días
        $porVencer = MedicamentoLote::with('catalogo')
            ->where('activo', true)
            ->where('stock_disponible', '>', 0)
            ->whereNotNull('fecha_vencimiento')
            ->whereDate('fecha_vencimiento', '<=', now()->addDays(30))
            ->orderBy('fecha_vencimiento')
            ->get();

        // Compras vs ventas en el período
        $totalCompras = \App\Models\CompraMedicamento::whereBetween('fecha_compra', [$desde->toDateString(), $hasta->toDateString()])->sum('total');
        $totalVentas = VentaMedicamento::whereBetween('fecha_venta', [$desde->toDateString(), $hasta->toDateString()])->sum('total');

        return response()->json([
            'resumen' => [
                'total_medicamentos' => MedicamentoCatalogo::activos()->count(),
                'stock_critico' => $stockCritico->count(),
                'por_vencer' => $porVencer->count(),
                'total_compras' => round($totalCompras, 2),
                'total_ventas' => round($totalVentas, 2),
                'margen' => round($totalVentas - $totalCompras, 2),
            ],
            'mas_vendidos' => [
                'labels' => $masVendidos->map(fn($d) => $d->medicamento?->nombre ?? 'N/A')->values(),
                'cantidades' => $masVendidos->pluck('total_vendido')->values(),
                'ingresos' => $masVendidos->pluck('total_ingresos')->values(),
            ],
            'stock_critico' => $stockCritico->map(fn($m) => [
                'nombre' => $m->nombre_completo,
                'stock' => $m->stock_total,
                'minimo' => $m->stock_minimo,
            ])->values(),
            'por_vencer' => $porVencer->map(fn($l) => [
                'nombre' => $l->catalogo->nombre_completo,
                'stock' => $l->stock_disponible,
                'vence' => $l->fecha_vencimiento->format('d/m/Y'),
                'dias' => now()->diffInDays($l->fecha_vencimiento, false),
            ])->values(),
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: TASA DE OCUPACIÓN
    // -------------------------------------------------------------------------
    private function datosOcupacion(Carbon $desde, Carbon $hasta): JsonResponse
    {
        $medicos = Medico::with(['especialidad', 'horarios' => fn($q) => $q->where('activo', true)])
            ->activos()->get();

        $datos = $medicos->map(function ($medico) use ($desde, $hasta) {
            $diasPeriodo = $desde->diffInDays($hasta) + 1;

            // Calcular slots totales disponibles en el período
            $slotsTotales = 0;
            $duracion = $medico->especialidad->duracion_consulta;

            foreach ($medico->horarios as $horario) {
                $diasConEsteHorario = 0;
                $fecha = $desde->copy();
                while ($fecha->lte($hasta)) {
                    if ($fecha->dayOfWeek == $horario->dia_semana) {
                        $diasConEsteHorario++;
                    }
                    $fecha->addDay();
                }
                $minutosBloque = Carbon::parse($horario->hora_inicio)->diffInMinutes(Carbon::parse($horario->hora_fin));
                $slotsTotales += intdiv($minutosBloque, $duracion) * $diasConEsteHorario;
            }

            $slotsUsados = Cita::where('medico_id', $medico->id)
                ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
                ->where('estado', 'atendida')
                ->count();

            return [
                'nombre' => $medico->nombre_completo,
                'especialidad' => $medico->especialidad->nombre,
                'slots_totales' => $slotsTotales,
                'slots_usados' => $slotsUsados,
                'tasa_ocupacion' => $slotsTotales > 0 ? round(($slotsUsados / $slotsTotales) * 100, 1) : 0,
            ];
        })->sortByDesc('tasa_ocupacion')->values();

        return response()->json([
            'medicos' => $datos,
            'grafico' => [
                'labels' => $datos->pluck('nombre')->values(),
                'ocupacion' => $datos->pluck('tasa_ocupacion')->values(),
                'disponible' => $datos->map(fn($d) => round(100 - $d['tasa_ocupacion'], 1))->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: ANÁLISIS DE CANCELACIONES
    // -------------------------------------------------------------------------
    private function datosCancelaciones(Carbon $desde, Carbon $hasta): JsonResponse
    {
        $canceladas = Cita::with(['especialidad', 'medico'])
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->whereIn('estado', ['cancelada', 'no_asistio'])
            ->get();

        $porEspecialidad = $canceladas->groupBy('especialidad.nombre')->map->count()->sortByDesc(fn($v) => $v);
        $porMedico = $canceladas->groupBy('medico.nombre_completo')->map->count()->sortByDesc(fn($v) => $v);
        $porEstado = $canceladas->groupBy('estado')->map->count();

        // Anticipación de cancelación (días entre creación y fecha de cita)
        $anticipacion = $canceladas->where('estado', 'cancelada')->map(
            fn($c) =>
            Carbon::parse($c->created_at)->diffInDays(Carbon::parse($c->fecha))
        );

        $totalCitas = Cita::whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])->count();

        return response()->json([
            'resumen' => [
                'total_canceladas' => $canceladas->where('estado', 'cancelada')->count(),
                'total_no_asistio' => $canceladas->where('estado', 'no_asistio')->count(),
                'tasa_cancelacion' => $totalCitas > 0 ? round(($canceladas->count() / $totalCitas) * 100, 1) : 0,
                'anticipacion_promedio' => round($anticipacion->avg() ?? 0, 1),
            ],
            'por_especialidad' => [
                'labels' => $porEspecialidad->keys()->values(),
                'data' => $porEspecialidad->values(),
            ],
            'por_medico' => [
                'labels' => $porMedico->keys()->values(),
                'data' => $porMedico->values(),
            ],
            'por_tipo' => [
                'labels' => $porEstado->keys()->map(fn($k) => $k === 'cancelada' ? 'Cancelada' : 'No Asistió')->values(),
                'data' => $porEstado->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // MÓDULO: RETENCIÓN DE PACIENTES
    // -------------------------------------------------------------------------
    private function datosRetencion(Carbon $desde, Carbon $hasta): JsonResponse
    {
        $citasAtendidas = Cita::where('estado', 'atendida')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->select('paciente_id', \DB::raw('COUNT(*) as visitas'))
            ->groupBy('paciente_id')
            ->get();

        $unaVisita = $citasAtendidas->where('visitas', 1)->count();
        $dosVisitas = $citasAtendidas->where('visitas', 2)->count();
        $tresMasVisitas = $citasAtendidas->where('visitas', '>=', 3)->count();

        // Especialidades con más retención
        $retencionEspecialidad = Cita::where('estado', 'atendida')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->with('especialidad')
            ->get()
            ->groupBy('paciente_id')
            ->filter(fn($g) => $g->count() > 1)
            ->flatMap(fn($g) => $g->pluck('especialidad.nombre'))
            ->groupBy(fn($n) => $n)
            ->map->count()
            ->sortByDesc(fn($v) => $v)
            ->take(5);

        return response()->json([
            'resumen' => [
                'total_pacientes_activos' => $citasAtendidas->count(),
                'una_visita' => $unaVisita,
                'dos_visitas' => $dosVisitas,
                'tres_mas_visitas' => $tresMasVisitas,
                'tasa_retencion' => $citasAtendidas->count() > 0
                    ? round((($dosVisitas + $tresMasVisitas) / $citasAtendidas->count()) * 100, 1)
                    : 0,
            ],
            'distribucion' => [
                'labels' => ['1 visita', '2 visitas', '3+ visitas'],
                'data' => [$unaVisita, $dosVisitas, $tresMasVisitas],
            ],
            'especialidades_retencion' => [
                'labels' => $retencionEspecialidad->keys()->values(),
                'data' => $retencionEspecialidad->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------------------------
    private function agruparPorPeriodo($coleccion, string $campo, string $agrupacion): array
    {
        $formato = match ($agrupacion) {
            'dia' => 'd/m/Y',
            'semana' => 'W/Y',
            'mes' => 'm/Y',
            'anio' => 'Y',
        };

        $agrupado = $coleccion->groupBy(
            fn($item) =>
            Carbon::parse($item->$campo)->format($formato)
        )->map->count();

        return [
            'labels' => $agrupado->keys()->values(),
            'data' => $agrupado->values(),
        ];
    }

    private function agruparMontoPorPeriodo($coleccion, string $campo, string $agrupacion): array
    {
        $formato = match ($agrupacion) {
            'dia' => 'd/m/Y',
            'semana' => 'W/Y',
            'mes' => 'm/Y',
            'anio' => 'Y',
        };

        $agrupado = $coleccion->groupBy(
            fn($item) =>
            Carbon::parse($item->$campo)->format($formato)
        )->map(fn($g) => round($g->sum('monto'), 2));

        return [
            'labels' => $agrupado->keys()->values(),
            'data' => $agrupado->values(),
        ];
    }

    private function valorEnPeriodo(array $tendencia, string $periodo): float
    {
        $index = array_search($periodo, $tendencia['labels']->toArray());
        return $index !== false ? $tendencia['data'][$index] : 0;
    }

    public function exportarPdf(Request $request)
    {
        $modulo = $request->modulo ?? 'citas';

        $desde = $request->desde ?? now()->startOfMonth()->toDateString();

        $hasta = $request->hasta ?? now()->toDateString();

        $datosResponse = $this->datos(new Request([
            'modulo' => $modulo,
            'desde' => $desde,
            'hasta' => $hasta,
            'agrupacion' => $request->agrupacion ?? 'dia',
        ]));

        $datos = json_decode($datosResponse->getContent(), true);

        $graficos = $request->graficos ?? [];

        $pdf = Pdf::loadView(
            'admin.reportes.pdf',
            compact(
                'datos',
                'modulo',
                'desde',
                'hasta',
                'graficos'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->stream("reporte.pdf");
    }
}
