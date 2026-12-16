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
            'agradecimiento',
            'agradecimientoContacto'
        ]);

        $this->folio = $folio;

    }
    public function verinicio($id)
    {
        //CFE
        if ($id == '5373517') {
            return view('seminuevos.inicio', compact('id'));
            //SAT
        } elseif ($id == '2472087') {
            return view('seminuevos.inicio', compact('id'));
        }

    }
    public function CatalogoUnidades($id)
    {
        if ($id == '5373517') {
            $catalogo_unidades = SeminuevosVenta::where('seminuevos_venta_estatus_id', 2)->where('contrato_act', 'CFE')->get();
            return view('seminuevos.catalogo-unidades', compact('catalogo_unidades', 'id'));
        } elseif ($id == '2472087') {
            $catalogo_unidades = SeminuevosVenta::where('seminuevos_venta_estatus_id', 2)->where('contrato_act', 'SAT')->get();
            return view('seminuevos.catalogo-unidades', compact('catalogo_unidades', 'id'));
        }

    }
    public function VerUnidad($tipo, $id)
    {

        $ver_unidad = SeminuevosVenta::findOrFail($id);
        return view('seminuevos.ver-unidad', compact('ver_unidad', 'tipo'));
    }
    public function GuardarFormulario(Request $request, $id)
    {
        $data = [
            'nombre_cliente' => $request->nombreCompleto,
            'correo_cliente' => $request->correoElectronico,
            'telefono_cliente' => $request->telefono,
            'fecha_apartado' => date('Y-m-d H:i:s'),
            'seminuevos_venta_estatus_id' => 3,
            'op_apartado' => 2,
        ];


        SeminuevosVenta::where('id', $request->id)->update($data);
        return redirect()->route('seminuevos.agradecimineto', [
            'tipo' => $id,
            'id' => $request->id
        ]);
    }
    public function contacto($id)
    {
        //$contador = SeminuevosContacto::where('op_leido', 0)->count();
        return view('seminuevos.contacto', compact('id'));
    }
    public function GuardarContacto(Request $request, $id)
    {
        $data = [
            'nombre_completo' => $request->nombreCompleto,
            'correo_electronico' => $request->correoElectronico,
            'telefono' => $request->telefonoContacto,
            'mensaje' => $request->mensaje,
            'created_at' => date('Y-m-d H:i:s'),
            'op_leido' => 0,
        ];
        SeminuevosContacto::insert($data);
        return redirect()->route('seminuevos.agradeciminetoContacto', compact('id'));
    }
    public function nosotros($id)
    {
        return view('seminuevos.nosotros', compact('id'));
    }

    public function busquedaseminuevos()
    {

        return view('seminuevos.catalogo-unidades');
    }

    public function unidadventa($id)
    {

        return view('seminuevos.unidad-venta', compact('id'));
    }
    public function agradecimiento($tipo, $id)
    {
        $ver_datos = SeminuevosVenta::findOrFail($id);
        return view('seminuevos.agradecimineto', compact('ver_datos', 'tipo'));
    }
    public function agradecimientoContacto($id)
    {
        return view('seminuevos.agradecimiento-contacto', compact('id'));
    }
}