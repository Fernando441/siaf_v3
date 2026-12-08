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
use Maatwebsite\Excel\Facades\Excel;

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
use App\Models\Seminuevos\SeminuevosVentaFotografia;
use App\Models\Seminuevos\SeminuevosContacto;

use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Illuminate\Support\Facades\File;


class VentaSeminuevosClienteController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth')->except([
            'busquedaseminuevos',
            'verinicio',
            'CatalogoUnidades',
            'contacto',
            'nosotros',
            'unidadventa',
            'VerUnidad',
            'GuardarFormulario',
            'GuardarContacto',
            'agradecimiento'
        ]);

        $this->folio = $folio;

    }
    public function verinicio()
    {
        return view('seminuevos.inicio');
    }
    public function CatalogoUnidades()
    {
        $catalogo_unidades = SeminuevosVenta::where('seminuevos_venta_estatus_id', 2)->get();

        return view('seminuevos.catalogo-unidades', compact('catalogo_unidades'));
    }
    public function VerUnidad($id)
    {
        $ver_unidad = SeminuevosVenta::findOrFail($id);

        return view('seminuevos.ver-unidad',compact('ver_unidad'));
    }
    public function GuardarFormulario(Request $request)
    {
        $data = [
            'nombre_cliente' =>$request->nombreCompleto,
            'correo_cliente' =>$request->correoElectronico,
            'telefono_cliente' =>$request->telefono,
            'fecha_apartado' => date('Y-m-d H:i:s'),
            'seminuevos_venta_estatus_id' => 3,
            'op_apartado' => 2,
        ];
        
        SeminuevosVenta::where('id', $request->id)->update($data);
        return redirect()->route('seminuevos.agradecimineto', $request->id);
    }
    public function contacto()
    {
        return view('seminuevos.contacto');
    }
    public function GuardarContacto(Request $request)
    {
        $data = [
            'nombre_completo' =>$request->nombreCompleto,
            'correo_electronico' =>$request->correoElectronico,
            'telefono' =>$request->telefonoContacto,
            'mensaje' => $request->mensaje,
            'created_at' => date('Y-m-d H:i:s')
        ];
        //dd($data);
        SeminuevosContacto::insert($data);
        return redirect()->route('seminuevos.inicio');
    }
    public function nosotros()
    {
        return view('seminuevos.nosotros');
    }

    public function busquedaseminuevos()
    {

        return view('seminuevos.catalogo-unidades');
    }

    public function unidadventa($id)
    {

        return view('seminuevos.unidad-venta', compact('id'));
    }
    public function agradecimiento($id)
    {
        $ver_datos = SeminuevosVenta::findOrFail($id);
        //dd($ver_datos);
        //return view('seminuevos.ver-unidad',compact('ver_datos'));
        return view('seminuevos.agradecimineto',compact('ver_datos'));
    }
}