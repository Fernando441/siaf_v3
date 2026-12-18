<?php

namespace App\Http\Controllers\Tablero;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UsuarioController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Rol;
use App\Models\RolPermiso;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\Tablero\Calendario;
use Illuminate\Support\Str;

class CalendarioController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function calendario(Request $request)
    {

       return view('tablero.calendario-dinamico'); 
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