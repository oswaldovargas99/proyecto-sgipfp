<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\Informe;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InformeController extends Controller
{
    /** Devuelve el primer nombre de columna existente en la tabla; si no hay, null */
    protected function firstExistingColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $c) {
            if (Schema::hasColumn($table, $c)) return $c;
        }
        return null;
    }

    public function index()
    {
        $informes = Informe::when(
                Schema::hasColumn((new Informe)->getTable(), 'user_id'),
                fn($q) => $q->where('user_id', auth()->id())
            )
            ->latest('fecha')
            ->paginate(5);

        return view('usuario.informes.index', compact('informes'));
    }

    public function create()
    {
        $informe = new Informe();

        // ---- Categorías de Mejora ----
        $catTable = 'pfp_categorias_mejoras';
        $catName  = $this->firstExistingColumn($catTable, ['nombre','nombre_categoria','categoria','titulo','descripcion','label','name']);
        $categoriasMejora = DB::table($catTable)
            ->select('id', DB::raw(($catName ?: 'id')." as nombre"))
            ->orderBy($catName ?: 'id')
            ->get();

        // ---- Tipos de Beneficiario (opcional) ----
        $tbTable = 'pfp_tipos_beneficiarios';
        $tiposBeneficiario = collect();
        if (Schema::hasTable($tbTable)) {
            $tbName = $this->firstExistingColumn($tbTable, ['nombre','tipo','titulo','descripcion','label','name']);
            $tiposBeneficiario = DB::table($tbTable)
                ->select('id', DB::raw(($tbName ?: 'id')." as nombre"))
                ->orderBy($tbName ?: 'id')
                ->get();
        }

        return view('usuario.informes.create', compact('informe','categoriasMejora','tiposBeneficiario'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'                => ['required','date'],
            'categoria_mejora_id'  => ['required','integer','exists:pfp_categorias_mejoras,id'],
            'criterio_snp_id'      => ['required','integer','exists:pfp_criterios_snp,id'],
            'tipo_beneficiario_id' => ['required','integer','exists:pfp_tipos_beneficiarios,id'],
            'impacto_academico'    => ['required','string'],
            'concepto_gasto'       => ['required','string'],
            'actividad_realizada'  => ['required','string'],
            'numero_beneficiario'  => ['required','integer'],
            'monto_destinado'      => ['required','numeric'],
            'comentarios'          => ['nullable','string'],
        ]);

        $data['user_id'] = auth()->id();

        Informe::create($data);

        return redirect()->route('usuario.informes.index')
            ->with('success', 'Informe creado correctamente.');
    }

    public function edit(Informe $informe)
    {
        $catTable = 'pfp_categorias_mejoras';
        $catName  = $this->firstExistingColumn($catTable, ['nombre','nombre_categoria','categoria','titulo','descripcion','label','name']);
        $categoriasMejora = DB::table($catTable)
            ->select('id', DB::raw(($catName ?: 'id')." as nombre"))
            ->orderBy($catName ?: 'id')
            ->get();

        $tbTable = 'pfp_tipos_beneficiarios';
        $tiposBeneficiario = collect();
        if (Schema::hasTable($tbTable)) {
            $tbName = $this->firstExistingColumn($tbTable, ['nombre','tipo','titulo','descripcion','label','name']);
            $tiposBeneficiario = DB::table($tbTable)
                ->select('id', DB::raw(($tbName ?: 'id')." as nombre"))
                ->orderBy($tbName ?: 'id')
                ->get();
        }

        return view('usuario.informes.edit', compact('informe','categoriasMejora','tiposBeneficiario'));
    }

    public function update(Request $request, Informe $informe)
    {
        $data = $request->validate([
            'fecha'                => ['required','date'],
            'categoria_mejora_id'  => ['required','integer','exists:pfp_categorias_mejoras,id'],
            'criterio_snp_id'      => ['required','integer','exists:pfp_criterios_snp,id'],
            'tipo_beneficiario_id' => ['required','integer','exists:pfp_tipos_beneficiarios,id'],
            'impacto_academico'    => ['required','string'],
            'concepto_gasto'       => ['required','string'],
            'actividad_realizada'  => ['required','string'],
            'numero_beneficiario'  => ['required','integer'],
            'monto_destinado'      => ['required','numeric'],
            'comentarios'          => ['nullable','string'],
        ]);

        $informe->update($data);

        return redirect()->route('usuario.informes.index')
            ->with('warning', 'Informe actualizado correctamente.');
    }

    public function show(Informe $informe)
    {
        $informe->load(['categoriaMejora', 'criterioSnp', 'tipoBeneficiario', 'usuario']);
        return view('usuario.informes.show', compact('informe'));
    }

    public function destroy(Informe $informe)
    {
        $informe->delete();

        return redirect()->route('usuario.informes.index')
            ->with('danger', 'Informe eliminado correctamente.');
    }

    /* ===========================================================
     |                      PDF DE INFORME
     * ===========================================================*/

    /** PDF de un Informe específico (ID) */
    public function pdf($id)
    {
        $informe = Informe::with(['categoriaMejora','criterioSnp','tipoBeneficiario','usuario'])
            ->findOrFail($id);

        // ====== Datos opcionales desde "datos_generales" (si existen) ======
        $dg = null; $centro = null; $programaTxt = null; $nivel = null;

        $dgTable = collect(['datos_generales','pfp_datos_generales','usuario_datos_generales'])
            ->first(fn($t) => Schema::hasTable($t));

        if ($dgTable) {
            $dgUserFk = $this->firstExistingColumn($dgTable, ['user_id','usuario_id','id_user']) ?: 'user_id';
            $dg = DB::table($dgTable)->where($dgUserFk, $informe->user_id)->latest('id')->first();

            // ===== Centro =====
            $centroFk = $this->firstExistingColumn($dgTable, ['centro_universitario_id','centro_id','id_centro']);
            if ($centroFk && isset($dg->{$centroFk}) && Schema::hasTable('pfp_centros_universitarios')) {
                $centroNameCol = $this->firstExistingColumn('pfp_centros_universitarios', ['centro_universitario','nombre','descripcion','titulo']) ?: 'id';
                $centroSiglas  = $this->firstExistingColumn('pfp_centros_universitarios', ['siglas','sigla','abreviatura']);
                $rectorCol     = $this->firstExistingColumn('pfp_centros_universitarios', ['nombre_rector','rector','titular']);
                $centro = DB::table('pfp_centros_universitarios')
                    ->select(
                        'id',
                        DB::raw("$centroNameCol as centro_universitario"),
                        DB::raw($centroSiglas ? "$centroSiglas as siglas" : "NULL as siglas"),
                        DB::raw($rectorCol ? "$rectorCol as nombre_rector" : "NULL as nombre_rector")
                    )
                    ->where('id', $dg->{$centroFk})
                    ->first();
            }

            // ===== Programa =====
            $progFk = $this->firstExistingColumn($dgTable, [
                'programa_posgrado_id','posgrado_id','id_programa','programa_id','pfp_programa_id'
            ]);

            if ($progFk && !empty($dg->{$progFk})) {
                $progTable = collect([
                    'pfp_programas_posgrados',
                    'pfp_programas',
                    'pfp_posgrados',
                    'programas_posgrados',
                    'programas',
                ])->first(fn($t) => Schema::hasTable($t));

                if ($progTable) {
                    $progNameCol = $this->firstExistingColumn($progTable, [
                        'nombre_posgrado','nombre','programa','titulo','descripcion'
                    ]) ?: 'id';

                    $programaRow = DB::table($progTable)
                        ->select('id', DB::raw("$progNameCol as nombre_posgrado"))
                        ->where('id', $dg->{$progFk})
                        ->first();

                    $programaTxt = optional($programaRow)->nombre_posgrado;
                }
            }

            if (!$programaTxt) {
                $programaTxt = $dg->programa_posgrado
                    ?? $dg->programa
                    ?? $dg->posgrado
                    ?? null;
            }

            // ===== Nivel =====
            $nivelFk = $this->firstExistingColumn($dgTable, ['nivel_estudios_id','nivel_id','id_nivel']);
            if ($nivelFk && isset($dg->{$nivelFk})) {
                $nivelTable = collect(['pfp_niveles_estudios','pfp_niveles_academicos','niveles_estudios'])
                    ->first(fn($t) => Schema::hasTable($t));
                if ($nivelTable) {
                    $nivelCol = $this->firstExistingColumn($nivelTable, ['nivel_estudios','nivel','nombre','titulo']) ?: 'id';
                    $nivel = DB::table($nivelTable)
                        ->select('id', DB::raw("$nivelCol as nivel_estudios"))
                        ->where('id', $dg->{$nivelFk})
                        ->first();
                }
            }
        }

        // ====== Variables preparadas para la vista ======
        $siglas       = strtoupper(optional($centro)->siglas ?? ($dg->siglas ?? 'CGIPV'));
        $coordinador  = $dg->nombre_coordinador   ?? ($informe->usuario->name ?? 'Coordinador no disponible');
        $codigo       = $dg->codigo               ?? null;
        $nivelTxt     = optional($nivel)->nivel_estudios ?? ($dg->nivel_estudios ?? null);
        $centroTxt    = optional($centro)->centro_universitario ?? ($dg->centro_universitario ?? 'Centro Universitario');
        $rectorTxt    = optional($centro)->nombre_rector ?? 'Rector no disponible';
        $programaTxt  = $programaTxt ?: 'Programa no disponible';

        /* ========= Helper para leer nombre desde varias columnas ========= */
        $pick = function ($obj, array $props) {
            if (!$obj) return null;
            foreach ($props as $p) {
                if (isset($obj->$p) && $obj->$p !== '' && $obj->$p !== null) {
                    return $obj->$p;
                }
            }
            return null;
        };

        /* ====== Cargar TODOS los informes del usuario (mismo año) ====== */
        $anioRef = request()->integer('anio') ?: Carbon::parse($informe->fecha)->year;

        $todos = Informe::with(['categoriaMejora','criterioSnp','tipoBeneficiario'])
            ->where('user_id', $informe->user_id)
            ->whereYear('fecha', $anioRef)   // ← quita esta línea si los quieres todos los años
            ->orderBy('fecha')
            ->get();

        // Si por alguna razón no hay más, al menos usa el informe actual
        if ($todos->isEmpty()) {
            $todos = collect([$informe]);
        }

        // Mapea a la estructura que consume la vista
        $registros = $todos->map(function ($inf) use ($pick) {
            return (object)[
                'fecha'                   => $inf->fecha,
                'categoria_nombre'        => $pick($inf->categoriaMejora,  ['nombre','nombre_categoria','categoria','titulo','descripcion','label','name']) ?? '—',
                'criterio_nombre'         => $pick($inf->criterioSnp,      ['nombre','nombre_criterio','criterio','titulo','descripcion','label','name']) ?? '—',
                'actividad_realizada'     => $inf->actividad_realizada ?? '—',
                'tipo_beneficiario_nombre'=> $pick($inf->tipoBeneficiario, ['nombre','tipo','titulo','descripcion','label','name']) ?? '—',
                'numero_beneficiario'     => (int)($inf->numero_beneficiario ?? 0),
                'concepto_gasto'          => $inf->concepto_gasto ?? '—',
                'monto_destinado'         => (float)($inf->monto_destinado ?? 0),
                'impacto_academico'       => $inf->impacto_academico ?? null,
                'comentarios'             => $inf->comentarios ?? 'Sin comentarios',
            ];
        });

        $montoTotal = (float) $registros->sum('monto_destinado');

        // ====== Render PDF (vista) ======
        $vars = compact(
            'informe','registros','montoTotal',
            'siglas','coordinador','codigo','nivelTxt','programaTxt','centroTxt','rectorTxt'
        ) + ['anio' => $anioRef];

        $pdf = Pdf::loadView('usuario.oficios.informe.pdf', $vars + ['pdf' => true])
            ->setPaper('letter', 'portrait');

        return $pdf->stream('informe-pfp.pdf');
    }

    /** PDF del último informe del usuario autenticado (o por ?informe_id=) */
    public function pdfActual()
    {
        if ($rid = request()->integer('informe_id')) {
            return $this->pdf($rid);
        }

        $informe = Informe::when(
                Schema::hasColumn((new Informe)->getTable(), 'user_id'),
                fn($q) => $q->where('user_id', Auth::id())
            )
            ->latest('fecha')
            ->first();

        if (!$informe) {
            return redirect()->route('usuario.informes.index')
                ->with('warning', 'Aún no registras Informes.');
        }

        return $this->pdf($informe->id);
    }

    /* =================== API Aux =================== */

    /** ENDPOINT: criterios por categoría (para el select dependiente) */
    public function criteriosPorCategoria($categoriaId)
    {
        $table = 'pfp_criterios_snp';

        $fk     = $this->firstExistingColumn($table, ['categoria_mejora_id','categoria_id','id_categoria_mejora','id_categoria','cat_mejora_id']);
        $nameCol= $this->firstExistingColumn($table, ['nombre','nombre_criterio','criterio','titulo','descripcion','label','name']);
        $codeCol= $this->firstExistingColumn($table, ['clave','codigo','abreviatura','sigla','key']);

        $q = DB::table($table)->select('id');
        if ($fk) { $q->where($fk, $categoriaId); }

        $q->addSelect(DB::raw(($nameCol ?: 'id')." as nombre"));
        $q->addSelect(DB::raw($codeCol ? "$codeCol as clave" : "NULL as clave"));

        $criterios = $q->orderBy($nameCol ?: 'id')->get();

        return response()->json($criterios);
    }
}
