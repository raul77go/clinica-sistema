<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Configuracion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ConfiguracionController extends Controller
{
    public function index(): View
    {
        $configuraciones = Configuracion::orderBy('clave')->get()->groupBy(function ($item) {
            return explode('_', $item->clave)[0];
        });

        return view('admin.configuracion.index', compact('configuraciones'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'configuraciones' => 'required|array',
            'configuraciones.*' => 'nullable|string|max:2000',
            'qr_imagen' => 'nullable|image|max:2048',
        ]);

        foreach ($request->configuraciones as $clave => $valor) {
            Configuracion::establecer($clave, $valor ?? '');
        }

        // Subir imagen QR si viene
        if ($request->hasFile('qr_imagen')) {
            $path = $request->file('qr_imagen')->store('qr', 'public');
            Configuracion::establecer('qr_imagen', $path, 'imagen', 'Imagen QR de pago');
        }

        // Limpiar toda la caché de configuración
        Cache::flush();

        Auditoria::registrar('actualizar', 'configuracion', 'Configuración del sistema actualizada');

        return redirect()->route('admin.configuracion.index')
            ->with('success', 'Configuración guardada correctamente.');
    }
}