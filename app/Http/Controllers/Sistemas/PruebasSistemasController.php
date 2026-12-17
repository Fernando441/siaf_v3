<?php

namespace App\Http\Controllers\Sistemas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use App\Services\Folio;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\User;
use App\Models\Rol;
use App\Models\RolPermiso;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\Sistemas\InventarioComputo;
use App\Models\Sistemas\Resguardo;
use App\Models\Sistemas\ResguardoEquipo;
use App\Models\Sistemas\ResguardoEvidencia;
use App\Models\Sistemas\ResguardoTipoEvidencia;
use App\Models\Sistemas\InventarioComputoBitacora;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\PruebasCorreo;
use App\Models\Tablero\Calendario;

class PruebasSistemasController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth');
        $this->folio = $folio;

    }

    public function enviocorros()
    {
        $usuarios = User::where('id_status_delete', 1)->get();

        $cliente = DB::connection('mysql_external')
            ->table('clbCto')
            ->first();

        try {

            DB::connection('mysql_external')->getPdo();
            return 'Conexión exitosa a la base externa';

        } catch (\Exception $e) {
            return $e->getMessage();
        }

        dd($clientes);
        return view('sistemas.pruebas.envio-correos', compact('usuarios'));
    }

    public function senmail(Request $request)
    {
        $user = User::where('id', $request->id)->first();

        Log::info('ENTRO AL METODO ENVIAR CORREO');

        try {

            Mail::to('fernando.diaz@jetvan.com.mx')->send(new PruebasCorreo($user));
            // Mail::to($unidad->correo_cliente)->send(new NotificacionSeminuevos($unidad));

            Log::info('CORREO ENVIADO');

            return redirect()->back()->with('success', 'Correo enviado correctamente');

        } catch (\Throwable $e) {

            Log::error('ERROR AL ENVIAR CORREO: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Error al enviar correo');
        }

    }

    public function calendario(Request $request)
    {
        $notas = Calendario::orderBy('fecha')->get()->keyBy('fecha')->map(function ($nota) {
                    return [
                        'title' => $nota->titulo,
                        'description' => $nota->descripcion,
                        'group' => $nota->grupo
                    ];
                });

        return response()->json($notas);

       return view('sistemas.pruebas.calendario-dinamico'); 
    }

    public function addnota(Request $request)
    {

    }

}