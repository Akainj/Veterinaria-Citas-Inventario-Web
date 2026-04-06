<?php


namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
class ReporteGeneralService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getReporte($request)
    {
        if (!$request->fecha_fin || !$request->fecha_inicio) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'El rango de fechas no puede ser mayor a 6 meses',
            ]);
        }
        $inicio = Carbon::parse($request->fecha_inicio);
        $fin = Carbon::parse($request->fecha_fin);

        if ($inicio->diffInMonths($fin) > 6) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'El rango de fechas no puede ser mayor a 6 meses',
            ]);
        }

        $stmt = DB::getPdo()->prepare('call sp_Reporte_general(?,?)');
        $stmt->execute([
            $inicio->format('Y-m-d'),
            $fin->format('Y-m-d')
        ]);

        $general = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt->nextRowset();

        $trabajadores = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $trabajadores = array_map(function ($item) {
            $item['cantidad_citas'] = (int) $item['cantidad_citas'];
            $item['completadas'] = (int) $item['completadas'];
            return $item;
        }, $trabajadores);

        $stmt->closeCursor();

        return [
            'general' => $general[0] ?? null,
            'trabajadores' => $trabajadores
        ];
    }
}
