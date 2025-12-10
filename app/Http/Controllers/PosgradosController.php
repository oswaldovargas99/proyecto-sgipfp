<?php

namespace App\Http\Controllers;

use App\Models\Posgrados;
use App\Models\CentroUniversitario;
use App\Models\NivelAcademico;
use App\Models\Orientacion;
use App\Models\Modalidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosgradosController extends Controller
{
    // LISTADO + BÚSQUEDA
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $posgrados = Posgrados::with(['centroUniversitario','nivelAcademico','orientacionPosgrado','modalidadPosgrado'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('nombre_posgrado', 'like', "%{$q}%")
                       ->orWhere('clave_snp', 'like', "%{$q}%")
                       ->orWhereHas('centroUniversitario', function ($cq) use ($q) {
                           $cq->where('centro_universitario', 'like', "%{$q}%");
                       })
                       ->orWhereHas('nivelAcademico', function ($cq) use ($q) {
                           $cq->where('nivel_academico', 'like', "%{$q}%");
                       })
                       ->orWhereHas('orientacionPosgrado', function ($cq) use ($q) {
                           $cq->where('orientacion', 'like', "%{$q}%");
                       })
                       ->orWhereHas('modalidadPosgrado', function ($cq) use ($q) {
                           $cq->where('modalidad', 'like', "%{$q}%");
                       });
                });
            })
            ->orderBy('nombre_posgrado')
            ->paginate(5)
            ->withQueryString();

        return view('administrador.posgrados.index', compact('posgrados', 'q'));
    }

    // CREAR
    public function create()
    {
        $centros = CentroUniversitario::orderBy('centro_universitario')->get(['id','centro_universitario']);
        $niveles = NivelAcademico::select('id','nivel_academico as nombre')->orderBy('nivel_academico')->get();
        $orientaciones = Orientacion::select('id','orientacion as nombre')->orderBy('orientacion')->get();
        $modalidades = Modalidad::select('id','modalidad as nombre')->orderBy('modalidad')->get();

        return view('administrador.posgrados.create', compact('centros', 'niveles', 'orientaciones', 'modalidades'));
    }

    // GUARDAR
    public function store(Request $request)
    {
        $validated = $request->validate([
            'clave_snp'               => 'required|string|max:50|unique:pfp_posgrados,clave_snp',
            'nombre_posgrado'         => 'required|string|max:255',
            'centro_universitario_id' => 'required|integer|exists:pfp_centros_universitarios,id',
            'nivel_academico_id'      => 'required|integer|exists:pfp_niveles_academicos,id',
            'orientacion_posgrado_id' => 'required|integer|exists:pfp_orientaciones,id',
            'modalidad_posgrado_id'   => 'required|integer|exists:pfp_modalidades,id',
        ]);

        Posgrados::create($validated);

        return redirect()->route('admin.posgrados.index')->with('success', 'Posgrado creado correctamente.');
    }

    // VER DETALLE
    public function show(Posgrados $posgrado)
    {
        $posgrado->load(['centroUniversitario','nivelAcademico','orientacionPosgrado','modalidadPosgrado']);
        return view('administrador.posgrados.show', compact('posgrado'));
    }

    // EDITAR
    public function edit(Posgrados $posgrado)
    {
        $centros = CentroUniversitario::orderBy('centro_universitario')->get(['id','centro_universitario']);
        $niveles = NivelAcademico::select('id','nivel_academico as nombre')->orderBy('nivel_academico')->get();
        $orientaciones = Orientacion::select('id','orientacion as nombre')->orderBy('orientacion')->get();
        $modalidades = Modalidad::select('id','modalidad as nombre')->orderBy('modalidad')->get();

        return view('administrador.posgrados.edit', compact('posgrado', 'centros', 'niveles', 'orientaciones', 'modalidades'));
    }

    // ACTUALIZAR
    public function update(Request $request, Posgrados $posgrado)
    {
        $validated = $request->validate([
            'clave_snp'               => 'required|string|max:50|unique:pfp_posgrados,clave_snp,' . $posgrado->id,
            'nombre_posgrado'         => 'required|string|max:255',
            'centro_universitario_id' => 'required|integer|exists:pfp_centros_universitarios,id',
            'nivel_academico_id'      => 'required|integer|exists:pfp_niveles_academicos,id',
            'orientacion_posgrado_id' => 'required|integer|exists:pfp_orientaciones,id',
            'modalidad_posgrado_id'   => 'required|integer|exists:pfp_modalidades,id',
        ]);

        $posgrado->update($validated);

        return redirect()->route('admin.posgrados.index')->with('warning', 'Posgrado actualizado correctamente.');
    }

    // ELIMINAR
    public function destroy(Posgrados $posgrado)
    {
        $posgrado->delete();
        return redirect()->route('admin.posgrados.index')->with('danger', 'Posgrado eliminado correctamente.');
    }

    // IMPORTAR CSV (Upsert por clave_snp)
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv' => ['required','file','mimetypes:text/plain,text/csv,application/vnd.ms-excel','max:5120'],
        ]);

        $file   = $request->file('csv');
        $path   = $file->getRealPath();
        $handle = fopen($path, 'r');

        // Detecta delimitador a partir de la primera línea (tolerante a ; , o tab)
        $firstLine  = fgets($handle);
        $candidates = [',' => substr_count($firstLine, ','), ';' => substr_count($firstLine, ';'), "\t" => substr_count($firstLine, "\t")];
        $delim = array_search(max($candidates), $candidates, true);
        rewind($handle);

        // Encabezados
        $header = fgetcsv($handle, 0, $delim);
        if (!$header) return back()->with('danger', 'El CSV está vacío o es inválido.');
        if (isset($header[0])) $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]); // quita BOM

        $map  = array_change_key_case(array_flip($header), CASE_LOWER);
        $need = ['clave_snp','nombre_posgrado','centro_universitario_id','nivel_academico_id','orientacion_posgrado_id','modalidad_posgrado_id'];
        foreach ($need as $h) {
            if (!array_key_exists($h, $map)) { fclose($handle); return back()->with('danger', "Falta la columna requerida: {$h}"); }
        }

        $inserted = 0; $updated = 0; $rownum = 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 0, $delim)) !== false) {
                $rownum++;
                // ignora filas vacías
                if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;

                // Lee valores crudos (no castear todavía)
                $claveSnp       = trim((string)($row[$map['clave_snp']] ?? ''));
                $nombre         = trim((string)($row[$map['nombre_posgrado']] ?? ''));
                $cuRaw          = trim((string)($row[$map['centro_universitario_id']] ?? ''));
                $nivelRaw       = trim((string)($row[$map['nivel_academico_id']] ?? ''));
                $orientacionRaw = trim((string)($row[$map['orientacion_posgrado_id']] ?? ''));
                $modalidadRaw   = trim((string)($row[$map['modalidad_posgrado_id']] ?? ''));

                if ($claveSnp === '' || $nombre === '') {
                    throw new \RuntimeException("Fila {$rownum}: 'clave_snp' y 'nombre_posgrado' son obligatorios.");
                }

                // --- Mapea/valida Centro Universitario: acepta ID, SIGLAS o NOMBRE ---
                $cuId = null;
                if ($cuRaw !== '') {
                    if (ctype_digit($cuRaw)) {
                        $id = (int)$cuRaw;
                        $cuId = CentroUniversitario::whereKey($id)->value('id');
                    } else {
                        $cu = CentroUniversitario::query()
                            ->where('siglas', $cuRaw)
                            ->orWhere('centro_universitario', $cuRaw)
                            ->first();
                        $cuId = $cu?->id;
                    }
                }
                if (!$cuId) {
                    throw new \RuntimeException("Fila {$rownum}: Centro Universitario '{$cuRaw}' no encontrado (usa ID, siglas o nombre exacto).");
                }

                // --- Valida existencia de catálogos (evita FK 1452) ---
                $nivelId = ctype_digit($nivelRaw) ? (int)$nivelRaw : 0;
                $oriId   = ctype_digit($orientacionRaw) ? (int)$orientacionRaw : 0;
                $modId   = ctype_digit($modalidadRaw) ? (int)$modalidadRaw : 0;

                if (!$nivelId || !NivelAcademico::whereKey($nivelId)->exists()) {
                    throw new \RuntimeException("Fila {$rownum}: nivel_academico_id '{$nivelRaw}' no existe.");
                }
                if (!$oriId || !Orientacion::whereKey($oriId)->exists()) {
                    throw new \RuntimeException("Fila {$rownum}: orientacion_posgrado_id '{$orientacionRaw}' no existe.");
                }
                if (!$modId || !Modalidad::whereKey($modId)->exists()) {
                    throw new \RuntimeException("Fila {$rownum}: modalidad_posgrado_id '{$modalidadRaw}' no existe.");
                }

                // Upsert por clave_snp (misma lógica original)
                $payload = [
                    'clave_snp'               => $claveSnp,
                    'nombre_posgrado'         => $nombre,
                    'centro_universitario_id' => $cuId,
                    'nivel_academico_id'      => $nivelId,
                    'orientacion_posgrado_id' => $oriId,
                    'modalidad_posgrado_id'   => $modId,
                ];

                $posgrado = Posgrados::where('clave_snp', $claveSnp)->first();
                if ($posgrado) { $posgrado->update($payload); $updated++; }
                else { Posgrados::create($payload); $inserted++; }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);
            return back()->with('danger', 'Error al importar en la fila '.$rownum.': '.$e->getMessage());
        }

        fclose($handle);
        return back()->with('success', "Importación completada: {$inserted} creados, {$updated} actualizados.");
    }

    // PLANTILLA CSV
    public function plantillaCsv()
    {
        $filename = 'plantilla_posgrados.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['clave_snp','nombre_posgrado','centro_universitario_id','nivel_academico_id','orientacion_posgrado_id','modalidad_posgrado_id'];

        $callback = function () use ($columns) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 para compatibilidad con Excel
            fwrite($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, $columns);
            // Ejemplo: acepta ID, siglas o nombre del centro. fputcsv pondrá comillas donde haga falta.
            fputcsv($out, ['SNP-001','Maestría en Ciencias', 1, 1, 1, 1]);
            fputcsv($out, ['SNP-002','Doctorado en Estudios Fiscales, Contabilidad y Hacienda Pública','CUAAD', 1, 1, 1]);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
