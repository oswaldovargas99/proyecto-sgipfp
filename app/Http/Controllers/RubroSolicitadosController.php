<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// MODELOS
use App\Models\Rubro;                 // pfp_rubros (catálogo)
use App\Models\RubroCategoria;        // pfp_rubros_categorias (catálogo)
use App\Models\RubroSolicitado;       // pfp_rubros_solicitados (snapshot por usuario)
use App\Models\OtroRubro;             // pfp_otros_rubros
use App\Models\DatosGenerales;        // opcional: fallback histórico

class RubroSolicitadosController extends Controller
{
    /** =========================
     *  Helpers
     *  ========================= */
    /** Normaliza concepto: null si viene vacío o solo espacios */
    private function normalizeConcepto(?string $concepto): ?string
    {
        if ($concepto === null) return null;
        $t = trim($concepto);
        return $t === '' ? null : $t;
    }

    protected function obtenerMontoAsignado(): float
    {
        $conv = null;
        if (Schema::hasTable('pfp_convocatorias')) {
            $conv = DB::table('pfp_convocatorias')
                ->when(Schema::hasColumn('pfp_convocatorias', 'id_status'), fn($q) => $q->where('id_status', 1))
                ->orderByDesc(DB::raw('COALESCE(updated_at, created_at)'))
                ->first();
        }

        $monto = null;
        if ($conv) {
            if (Schema::hasColumn('pfp_convocatorias', 'monto_asignado') && isset($conv->monto_asignado)) {
                $monto = (float) $conv->monto_asignado;
            } elseif (Schema::hasColumn('pfp_convocatorias', 'monto_total') && isset($conv->monto_total)) {
                $monto = (float) $conv->monto_total;
            } elseif (Schema::hasColumn('pfp_convocatorias', 'monto_maximo') && isset($conv->monto_maximo)) {
                $monto = (float) $conv->monto_maximo;
            }
        }

        if ($monto === null && Schema::hasTable('pfp_datos_generales') && Schema::hasColumn('pfp_datos_generales', 'monto_asignado')) {
            $monto = (float) (DB::table('pfp_datos_generales')
                ->where('user_id', Auth::id())
                ->value('monto_asignado'));
        }

        return $monto ?: 150000.00;
    }

    /** =========================
     *  Vistas
     *  ========================= */
    public function create()
    {
        $userId = Auth::id();

        $categorias = RubroCategoria::orderBy('categoria')
            ->get(['id', 'categoria', 'descripcion']);

        $rubros = Rubro::select('id', 'rubro', 'concepto', 'categoria_id')
            ->orderBy('rubro')
            ->get();

        $montoAsignado = $this->obtenerMontoAsignado();

        // Rubros solicitados previos (catálogo → snapshot por código)
        $prev = RubroSolicitado::where('user_id', $userId)->get(['rubro', 'monto']);
        $codes = $prev->pluck('rubro')->unique()->filter()->values();
        $codeToId = Rubro::whereIn('rubro', $codes)->pluck('id', 'rubro');

        $rubrosMontosPrev = [];
        foreach ($prev as $row) {
            $rid = $codeToId[$row->rubro] ?? null;
            if ($rid) {
                $rubrosMontosPrev[$rid] = (float) $row->monto;
            }
        }

        // Otros rubros previos (asegurar clave 'concepto' presente)
        $otrosRubrosPrev = OtroRubro::where('user_id', $userId)
            ->select('rubro', 'concepto', 'monto')
            ->get()
            ->map(function ($r) {
                return [
                    'rubro'    => $r->rubro,
                    'concepto' => $r->concepto ?? null,
                    'monto'    => (float) $r->monto,
                ];
            })
            ->toArray();

        $totalRubrosBD = (float) RubroSolicitado::where('user_id', $userId)->sum('monto');
        $totalOtrosBD  = (float) OtroRubro::where('user_id', $userId)->sum('monto');

        return view('usuario.rubros-solicitados.edit', [
            'isEdit'           => true,
            'registroId'       => $userId,
            'categorias'       => $categorias,
            'rubros'           => $rubros,
            'montoAsignado'    => $montoAsignado,
            'rubrosMontosPrev' => $rubrosMontosPrev,
            'otrosRubrosPrev'  => $otrosRubrosPrev,
            'totalRubrosBD'    => $totalRubrosBD,
            'totalOtrosBD'     => $totalOtrosBD,
        ]);
    }

    public function edit($rubros_solicitado)
    {
        $userId = Auth::id();

        $categorias = RubroCategoria::orderBy('categoria')
            ->get(['id', 'categoria', 'descripcion']);

        $rubros = Rubro::select('id', 'rubro', 'concepto', 'categoria_id')
            ->orderBy('rubro')
            ->get();

        $montoAsignado = $this->obtenerMontoAsignado();

        $prev = RubroSolicitado::where('user_id', $userId)->get(['rubro', 'monto']);
        $codes = $prev->pluck('rubro')->unique()->filter()->values();
        $codeToId = Rubro::whereIn('rubro', $codes)->pluck('id', 'rubro');

        $rubrosMontosPrev = [];
        foreach ($prev as $row) {
            $rid = $codeToId[$row->rubro] ?? null;
            if ($rid) {
                $rubrosMontosPrev[$rid] = (float) $row->monto;
            }
        }

        $otrosRubrosPrev = OtroRubro::where('user_id', $userId)
            ->select('rubro', 'concepto', 'monto')
            ->get()
            ->map(function ($r) {
                return [
                    'rubro'    => $r->rubro,
                    'concepto' => $r->concepto ?? null,
                    'monto'    => (float) $r->monto,
                ];
            })
            ->toArray();

        $totalRubrosBD = (float) RubroSolicitado::where('user_id', $userId)->sum('monto');
        $totalOtrosBD  = (float) OtroRubro::where('user_id', $userId)->sum('monto');

        return view('usuario.rubros-solicitados.edit', [
            'isEdit'           => true,
            'registroId'       => $rubros_solicitado ?: $userId,
            'categorias'       => $categorias,
            'rubros'           => $rubros,
            'montoAsignado'    => $montoAsignado,
            'rubrosMontosPrev' => $rubrosMontosPrev,
            'otrosRubrosPrev'  => $otrosRubrosPrev,
            'totalRubrosBD'    => $totalRubrosBD,
            'totalOtrosBD'     => $totalOtrosBD,
        ]);
    }

    /** =========================
     *  Guardados integrales
     *  ========================= */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'rubros'                   => ['nullable', 'array'],
            'rubros.*.id'              => ['required_with:rubros.*.monto', 'integer', 'exists:pfp_rubros,id'],
            'rubros.*.monto'           => ['nullable', 'numeric', 'min:0'],

            'otros'                    => ['nullable', 'array'],
            'otros.*.rubro'            => ['required_with:otros.*.monto', 'string', 'max:100'],
            // concepto OPCIONAL
            'otros.*.concepto'         => ['nullable', 'string', 'max:255'],
            'otros.*.monto'            => ['nullable', 'numeric', 'min:0'],

            'monto_asignado'           => ['nullable', 'numeric', 'min:0'],
        ]);

        $rubrosInput = collect($validated['rubros'] ?? [])
            ->filter(fn ($r) => $r['monto'] !== null && $r['monto'] !== '')
            ->map(fn ($r) => ['id' => (int) $r['id'], 'monto' => (float) $r['monto']])
            ->values();

        $otrosInput = collect($validated['otros'] ?? [])
            ->values()
            ->filter(fn ($o) => $o['monto'] !== null && $o['monto'] !== '' && isset($o['rubro']) && trim($o['rubro']) !== '')
            ->map(function ($o) {
                return [
                    'rubro'    => trim($o['rubro']),
                    'concepto' => $this->normalizeConcepto($o['concepto'] ?? null),
                    'monto'    => (float) $o['monto'],
                ];
            })
            ->values();

        $sumaTotal = $rubrosInput->sum('monto') + $otrosInput->sum('monto');
        $cap = (float) $this->obtenerMontoAsignado();

        if ($sumaTotal > $cap) {
            return back()->withInput()->withErrors(['monto_asignado' => 'La suma total excede el monto asignado de la convocatoria.']);
        }

        $catalog = Rubro::whereIn('id', $rubrosInput->pluck('id'))
            ->get(['id', 'rubro', 'concepto'])
            ->keyBy('id');

        DB::transaction(function () use ($userId, $rubrosInput, $otrosInput, $catalog) {
            RubroSolicitado::where('user_id', $userId)->delete();
            OtroRubro::where('user_id', $userId)->delete();

            foreach ($rubrosInput as $r) {
                if ($cat = $catalog->get($r['id'])) {
                    RubroSolicitado::create([
                        'user_id'  => $userId,
                        'rubro'    => $cat->rubro,
                        'concepto' => $cat->concepto,
                        'monto'    => $r['monto'],
                    ]);
                }
            }

            foreach ($otrosInput as $o) {
                OtroRubro::create([
                    'user_id'  => $userId,
                    'rubro'    => $o['rubro'],
                    'concepto' => $o['concepto'],
                    'monto'    => $o['monto'],
                ]);
            }
        });

        return redirect()->route('usuario.rubros-solicitados.edit', ['rubros_solicitado' => $userId])
            ->with('success', 'Rubros guardados correctamente.');
    }

    public function update(Request $request, $rubros_solicitado)
    {
        return $this->store($request);
    }

    /** =========================
     *  Guardados parciales
     *  ========================= */
    public function saveRubros(Request $request, $rubros_solicitado)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'rubros'         => ['nullable', 'array'],
            'rubros.*.id'    => ['required_with:rubros.*.monto', 'integer', 'exists:pfp_rubros,id'],
            'rubros.*.monto' => ['nullable', 'numeric', 'min:0'],
        ]);

        $cap = (float) $this->obtenerMontoAsignado();

        $rubrosInput = collect($validated['rubros'] ?? [])
            ->filter(fn ($r) => $r['monto'] !== null && $r['monto'] !== '')
            ->map(fn ($r) => ['id' => (int) $r['id'], 'monto' => (float) $r['monto']])
            ->values();

        $sumaRubrosNueva = $rubrosInput->sum('monto');
        $sumaOtrosActual = (float) OtroRubro::where('user_id', $userId)->sum('monto');

        if (($sumaRubrosNueva + $sumaOtrosActual) > $cap) {
            return back()->withInput()->withErrors([
                'monto_asignado' => 'El total combinado de Rubros + Otros excede el monto asignado de la convocatoria.',
            ]);
        }

        $catalog = Rubro::whereIn('id', $rubrosInput->pluck('id'))
            ->get(['id', 'rubro', 'concepto'])
            ->keyBy('id');

        DB::transaction(function () use ($userId, $rubrosInput, $catalog) {
            RubroSolicitado::where('user_id', $userId)->delete();
            foreach ($rubrosInput as $r) {
                if ($cat = $catalog->get($r['id'])) {
                    RubroSolicitado::create([
                        'user_id'  => $userId,
                        'rubro'    => $cat->rubro,
                        'concepto' => $cat->concepto,
                        'monto'    => $r['monto'],
                    ]);
                }
            }
        });

        return back()->with('success', 'Rubros guardados correctamente.');
    }

    public function saveOtros(Request $request, $rubros_solicitado)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'otros'            => ['nullable', 'array'],
            'otros.*.rubro'    => ['required_with:otros.*.monto', 'string', 'max:100'],
            // concepto OPCIONAL
            'otros.*.concepto' => ['nullable', 'string', 'max:255'],
            'otros.*.monto'    => ['nullable', 'numeric', 'min:0'],
        ]);

        $cap = (float) $this->obtenerMontoAsignado();

        $otrosInput = collect($validated['otros'] ?? [])
            ->values()
            ->filter(fn ($o) => $o['monto'] !== null && $o['monto'] !== '' && isset($o['rubro']) && trim($o['rubro']) !== '')
            ->map(function ($o) {
                return [
                    'rubro'    => trim($o['rubro']),
                    'concepto' => $this->normalizeConcepto($o['concepto'] ?? null),
                    'monto'    => (float) $o['monto'],
                ];
            })
            ->values();

        $sumaOtrosNueva   = $otrosInput->sum('monto');
        $sumaRubrosActual = (float) RubroSolicitado::where('user_id', $userId)->sum('monto');

        if (($sumaRubrosActual + $sumaOtrosNueva) > $cap) {
            return back()->withInput()->withErrors([
                'monto_asignado' => 'El total combinado de Rubros + Otros excede el monto asignado de la convocatoria.',
            ]);
        }

        DB::transaction(function () use ($userId, $otrosInput) {
            OtroRubro::where('user_id', $userId)->delete();
            foreach ($otrosInput as $o) {
                OtroRubro::create([
                    'user_id'  => $userId,
                    'rubro'    => $o['rubro'],
                    'concepto' => $o['concepto'],
                    'monto'    => $o['monto'],
                ]);
            }
        });

        return back()->with('success', 'Otros rubros guardados correctamente.');
    }
}
