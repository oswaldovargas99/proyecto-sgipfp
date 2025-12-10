<?php

namespace App\Http\Controllers;

use App\Models\OtroRubro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtroRubroController extends Controller
{
    /** Listado y total del usuario autenticado */
    public function index()
    {
        $userId = Auth::id();

        $rubros = OtroRubro::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate(5);

        $totalMonto = OtroRubro::where('user_id', $userId)->sum('monto');

        return view('usuario.otros-rubros.index', compact('rubros', 'totalMonto'));
    }

    public function create()
    {
        return view('usuario.otros-rubros.create');
    }

    /** Guardar registro */
    public function store(Request $request)
    {
        $request->validate([
            'rubro'    => ['required', 'string', 'max:255'],
            // concepto es OPCIONAL
            'concepto' => ['nullable', 'string', 'max:255'],
            'monto'    => ['required', 'numeric', 'min:0'],
        ]);

        OtroRubro::create([
            'user_id'  => Auth::id(),
            'rubro'    => trim((string) $request->rubro),
            'concepto' => $this->normalizeConcepto($request->input('concepto')),
            'monto'    => $this->toFloat($request->input('monto')),
        ]);

        return redirect()->route('otros-rubros.index')
            ->with('success', 'Rubro registrado correctamente.');
    }

    public function show(OtroRubro $otros_rubro)
    {
        $this->ensureOwner($otros_rubro);
        return view('usuario.otros-rubros.show', compact('otros_rubro'));
    }

    public function edit(OtroRubro $otros_rubro)
    {
        $this->ensureOwner($otros_rubro);
        return view('usuario.otros-rubros.edit', compact('otros_rubro'));
    }

    /** Actualizar registro */
    public function update(Request $request, OtroRubro $otros_rubro)
    {
        $this->ensureOwner($otros_rubro);

        $request->validate([
            'rubro'    => ['required', 'string', 'max:255'],
            // concepto es OPCIONAL
            'concepto' => ['nullable', 'string', 'max:255'],
            'monto'    => ['required', 'numeric', 'min:0'],
        ]);

        $otros_rubro->update([
            'rubro'    => trim((string) $request->rubro),
            'concepto' => $this->normalizeConcepto($request->input('concepto')),
            'monto'    => $this->toFloat($request->input('monto')),
        ]);

        return redirect()->route('otros-rubros.index')
            ->with('warning', 'Rubro editado correctamente.');
    }

    /** Eliminar registro */
    public function destroy(OtroRubro $otros_rubro)
    {
        $this->ensureOwner($otros_rubro);
        $otros_rubro->delete();

        return redirect()->route('otros-rubros.index')
            ->with('danger', 'Rubro eliminado correctamente.');
    }

    /** --- Helpers privados --- */

    /** Asegura que el registro pertenezca al usuario autenticado */
    private function ensureOwner(OtroRubro $modelo): void
    {
        if ($modelo->user_id !== Auth::id()) {
            abort(403, 'No autorizado.');
        }
    }

    /** Normaliza concepto: null si viene vacío o solo espacios */
    private function normalizeConcepto(?string $concepto): ?string
    {
        if ($concepto === null) return null;
        $t = trim($concepto);
        return $t === '' ? null : $t;
    }

    /** Convierte a float evitando problemas con comas/puntos */
    private function toFloat($value): float
    {
        if (is_null($value)) return 0.0;
        // Quita separadores de miles y respeta el punto decimal.
        $v = str_replace([' ', ','], ['', ''], (string)$value);
        return (float) $v;
    }
}
