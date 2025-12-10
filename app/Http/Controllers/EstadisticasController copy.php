<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EstadisticasController extends Controller
{
    /** Devuelve la primera columna existente dentro de una lista dada */
    private function pickColumn(string $table, array $candidates, ?string $default = null): ?string
    {
        foreach ($candidates as $c) {
            if (Schema::hasColumn($table, $c)) return $c;
        }
        return $default;
    }

    public function dashboard()
    {
        // Tablas solicitadas
        $centrosTable = 'pfp_centros_universitarios';
        $posTable     = 'pfp_posgrados';

        // FK de posgrado → centro (probables nombres)
        $fkCentro = $this->pickColumn($posTable, [
            'centro_universitario_id', 'id_centro_universitario', 'centro_id'
        ]);

        // Columna para nombre a mostrar del centro
        $colNombreCentro = $this->pickColumn($centrosTable, [
            'centro_universitario', 'siglas', 'nombre', 'nombre_centro'
        ], 'id');

        // Si no se detecta FK, no podremos contar por centro
        if (!$fkCentro) {
            $rows = DB::table($centrosTable . ' as c')
                ->select("c.$colNombreCentro as nombre", DB::raw('0 as total'))
                ->orderBy('nombre')
                ->get();
        } else {
            // LEFT JOIN para incluir centros sin programas
            $rows = DB::table($centrosTable . ' as c')
                ->leftJoin($posTable . ' as p', "p.$fkCentro", '=', 'c.id')
                ->select("c.$colNombreCentro as nombre", DB::raw('COUNT(p.id) as total'))
                ->groupBy("c.$colNombreCentro")
                ->orderByDesc('total')
                ->get();
        }

        $chartLabels     = $rows->pluck('nombre')->values();
        $chartData       = $rows->pluck('total')->map(fn($v) => (int)$v)->values();
        $totalCentros    = $chartLabels->count();
        $totalProgramas  = $chartData->sum();

        return view('administrador/estadisticas/dashboard', compact(
            'chartLabels','chartData','totalCentros','totalProgramas'
        ));
    }
}
