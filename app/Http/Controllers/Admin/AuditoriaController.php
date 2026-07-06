<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Auditoria::with('user')->orderByDesc('fecha');

        if ($request->filled('usuario_id')) {
            $query->where('user_id', $request->usuario_id);
        }

        if ($request->filled('modulo')) {
            $query->where('modulo', $request->modulo);
        }

        if ($request->filled('accion')) {
            $query->where('accion', $request->accion);
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->hasta);
        }

        if ($request->filled('buscar')) {
            $query->where('descripcion', 'like', '%'.$request->buscar.'%');
        }

        $registros = $query->paginate(25)->withQueryString();

        // Datos para filtros
        $usuarios = User::orderBy('name')->get(['id', 'name']);
        $modulos = Auditoria::distinct()->orderBy('modulo')->pluck('modulo');
        $acciones = Auditoria::distinct()->orderBy('accion')->pluck('accion');

        // Stats rápidos
        $stats = [
            'hoy' => Auditoria::whereDate('fecha', today())->count(),
            'esta_semana' => Auditoria::whereBetween('fecha', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'este_mes' => Auditoria::whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->count(),
            'total' => Auditoria::count(),
        ];

        return view('admin.auditoria.index', compact(
            'registros', 'usuarios', 'modulos', 'acciones', 'stats'
        ));
    }
}