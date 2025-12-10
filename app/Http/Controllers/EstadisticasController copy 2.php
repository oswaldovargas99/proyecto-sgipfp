<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EstadisticasController extends Controller
{
    private function pickColumn(string $table, array $candidates, ?string $default = null): ?string
    {
        foreach ($candidates as $c) {
            if (Schema::hasColumn($table, $c)) return $c;
        }
        return $default;
    }

    public function dashboard()
    {
        $centrosTable = 'pfp_centros_universitarios';
        $posTable     = 'pfp_posgrados';

        $fkCentro = $this->pickColumn($posTable, [
            'centro_universitario_id', 'id_centro_universitario', 'centro_id'
        ]);

        $colNombreCentro = $this->pickColumn($centrosTable, [
            'centro_universitario', 'siglas', 'nombre', 'nombre_centro'
        ], 'id');

        // 👉 Solo centros con programas (INNER JOIN)
        if ($fkCentro) {
            $rows = DB::table("$posTable as p")
                ->join("$centrosTable as c", "p.$fkCentro", '=', 'c.id')
                ->select("c.$colNombreCentro as nombre", DB::raw('COUNT(p.id) as total'))
                ->groupBy("c.$colNombreCentro")
                ->orderByDesc('total')
                ->orderBy('nombre')
                ->get();
        } else {
            $rows = collect();
        }

        // Fuente única para tabla y gráfica
        $series = $rows->map(fn($r) => [
            'label' => (string) $r->nombre,
            'value' => (int) $r->total,
        ])->values();

        $chartLabels    = $series->pluck('label')->values();
        $chartData      = $series->pluck('value')->values();
        $totalCentros   = $series->count();
        $totalProgramas = $series->sum('value');

        return view('administrador/estadisticas/dashboard', compact(
            'series','chartLabels','chartData','totalCentros','totalProgramas'
        ));
    }
}
