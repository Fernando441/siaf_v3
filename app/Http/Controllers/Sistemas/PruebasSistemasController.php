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
use Illuminate\Support\Str;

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

        // return response()->json($notas);

       return view('sistemas.pruebas.calendario-dinamico'); 
    }

    public function calendarioindex()
    {
        $notas = Calendario::orderBy('fecha')->where('iduserCreated', auth()->user()->id)
            ->get()
            ->keyBy('fecha')
            ->map(function ($nota) {
                return [
                    'title' => $nota->titulo,
                    'description' => $nota->descripcion,
                    'group' => $nota->grupo
                ];
            });

        return response()->json($notas);
    }

    public function addnota(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'nullable|date|after_or_equal:start',
            'title' => 'nullable|string|max:60',
            'description' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {

            $start = Carbon::parse($request->start);
            $end = $request->end
                ? Carbon::parse($request->end)
                : $start->copy();

            $group = $start->isSameDay($end)
                ? null
                : 'span_' . Str::uuid();

            while ($start->lte($end)) {

                Calendario::updateOrCreate(
                    ['fecha' => $start->toDateString()],
                    [
                        'titulo' => $request->title,
                        'descripcion' => $request->description,
                        'grupo' => $group,
                        'iduserCreated' => auth()->user()->id,
                        'iduserUpdated' => auth()->user()->id,
                        'created_at'=>date('Y-m-d H:i:s'),
                        'updated_at'=>date('Y-m-d H:i:s')
                    ]
                );

                $start->addDay();
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Nota guardada correctamente.'
        ]);
    }

    public function deletenota($fecha)
    {
        $eliminadas = Calendario::whereDate('fecha', $fecha)
            ->where('iduserCreated', auth()->id())
            ->delete();

        if ($eliminadas === 0) {
            return response()->json([
                'message' => 'No se encontró una nota para eliminar o no tienes permiso.'
            ], 404);
        }

        return response()->json([
            'message' => 'Nota eliminada correctamente.'
        ]);
    }

    public function destroynota(Request $request)
    {
        Calendario::truncate();

        return response()->json([
            'success' => true,
            'message' => 'Notas eliminadas correctamente.'
        ]);
    }

}