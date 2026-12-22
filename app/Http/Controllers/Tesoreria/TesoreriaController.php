<?php

namespace App\Http\Controllers\Tesoreria;

use App\Http\Controllers\Controller;
use App\Services\Folio;
use Illuminate\Support\Facades\DB;
use App\Exports\TesoreriaFacturasVoBoExport;
use Maatwebsite\Excel\Facades\Excel;


class TesoreriaController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth');
        $this->folio = $folio;
    }
    public function listadofacturas()
    {
        $folios = DB::connection('jetvan')->table('mttosol')->where('supPago', '121')->where('autorizadoS', '1')->where('pagado', '0')->where('programadoPago', '0')->whereRaw("TIME(fechaAu) <= ?", ['13:59:59'])->get();
        $totalImporte = $folios->sum('importe');
        //dd($folios);
        return view('tesoreria.listado-facturas', compact('folios','totalImporte'));
    }

    public function procesafacturasvobo()
    {
        $fecha = date('Y-m-d');
        $hora = date('H:i:s');

        return Excel::download(
            new TesoreriaFacturasVoBoExport, 'Facturas VoBo:' . $fecha . ' Hora:' . $hora . '.xlsx'
        );
    }
}
