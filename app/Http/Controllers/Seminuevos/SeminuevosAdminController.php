<?php

namespace App\Http\Controllers\Seminuevos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Services\Folio;

use App\Models\User;
use App\Models\Rol;
use App\Models\RolPermiso;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\Unidad\Unidad;
use App\Models\Unidad\FotoUnidad;
use App\Models\Unidad\UnidadFotografia;

use App\Models\Seminuevos\SeminuevosEstatus;
use App\Models\Seminuevos\SeminuevosVenta;
use App\Models\Seminuevos\SeminuevosEvidenciaPago;
use App\Models\Seminuevos\SeminuevosTipoPago;
use App\Models\Seminuevos\SeminuevosVentaFotografia;

use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Illuminate\Support\Facades\File;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UnidadesSeminuevasImport;

class SeminuevosAdminController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth');
        $this->folio = $folio;

    }

    public function vehiculosdisponibles()
    {

        $vehiculos_pendientes = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->get();
        $vehiculos_disponibles = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->get();

        return view('seminuevos.vehiculos-disponibles', compact('vehiculos_pendientes', 'vehiculos_disponibles'));
    }

    public function cargamasivaunidades(Request $request)
    {

        Excel::import(new UnidadesSeminuevasImport(), $request->file('file_carga'));

        session()->flash('success', 'Se importó correctamente el archivo.');
        return redirect()->route('seminuevos.vehiculosdisponibles');
    }

}