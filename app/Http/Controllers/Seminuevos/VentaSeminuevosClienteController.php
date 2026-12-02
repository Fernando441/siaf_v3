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
            'unidadventa'
        ]);

        $this->folio = $folio;

    }
    public function verinicio()
    {
        return view('seminuevos.inicio');
    }
    public function CatalogoUnidades()
    {
        return view('seminuevos.catalogo-unidades');
    }
    public function contacto()
    {
        return view('seminuevos.contacto');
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

        return view('seminuevos.unidad-venta', compact('id') );
    }
}