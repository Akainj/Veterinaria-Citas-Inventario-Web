<?php

namespace App\Http\Controllers;
use App\Services\ReporteGeneralService;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
class ReporteController extends Controller
{
    protected $service;
    public function __construct(ReporteGeneralService $service)
    {
        $this->service = $service;
    }
    use ApiResponse;

    public function getReporte(Request $request){
        $data = $this->service->getReporte($request);
        return $this->Respuesta(
            $data,
            'Reporte obtenido correctamente',
            200
        );    

    }

    public function getReporte2(Request $request){
        $data = $this->service->getReporte2($request);
        return $this->Respuesta($data,'Reporte obtenido correctamente',200);
    }
}
