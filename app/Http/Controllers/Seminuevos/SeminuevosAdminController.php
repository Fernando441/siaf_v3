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
use App\Models\Seminuevos\SeminuevosContacto;

use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Illuminate\Support\Facades\File;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UnidadesSeminuevasImport;
use App\Exports\SeminuevosApartadoExport;
use App\Exports\SeminuevosDisponiblesExport;
use App\Exports\SeminuevosVendidosExport;

use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionSeminuevos;
use Illuminate\Support\Facades\Log;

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

        $vehiculos_pendientes = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)->get();
        $total_vehiculos = SeminuevosVenta::get();

        $vendido_cliente = SeminuevosVenta::where('op_apartado', 1)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 1)->get();
        $vendido_cliente_monto = SeminuevosVenta::where('op_apartado', 1)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 0)->sum('precio_cliente');
        $vendido_publico = SeminuevosVenta::where('op_apartado', 2)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 1)->get();
        $vendido_publico_monto = SeminuevosVenta::where('op_apartado', 2)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 0)->sum('precio_publico');


        return view('seminuevos.vehiculos-disponibles', compact('vehiculos_pendientes', 'total_vehiculos', 'vendido_cliente', 'vendido_publico', 'vendido_cliente_monto', 'vendido_publico_monto'));
    }

    public function disponiblesdatatable(Request $request)
    {
        $user = User::where('id', auth()->user()->id)->first();
        $permisos = RolPermiso::where('role_id', $user->role)->get();
        $permiso_array = array();
        foreach ($permisos as $key => $value) {
            $permiso_array[] = $value->permission_id;
        }


        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $search_arr = $request->get('search');
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = SeminuevosVenta::select('count(*) as allcount')->where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)->count();
        $totalRecordswithFilter = SeminuevosVenta::select('count(*) as allcount')->where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)->where('id', 'like', '%' . $searchValue . '%')->count();

        /* Getting the first element of the array. */
        $order_arr = $columnIndex_arr[0];

        /* Getting the column index of the column that is being sorted. */
        $order_column_index = $order_arr['column'];

        /* Getting the direction of the sort. */
        $order_dir = $order_arr['dir'];

        /* Getting the column name from the array of columns. */
        $order_column_name = $columnName_arr[$order_column_index]['data'];
        $order_column_dir = $order_dir;

        $order_column_dir = $order_column_dir == 'asc' ? 'asc' : 'desc';

        $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
            ->orderBy($order_column_name, $order_column_dir)
            ->skip($start)
            ->take($rowperpage);


        $valor = "No";
        // Bandera para varlidar si no hay filtros   $valor = "No";
        foreach ($columnName_arr as $indice => $columna) {
            if ($columna['data'] == 'serie') {
                if (!empty($columna['search']['value'])) {
                    $valor = trim($columna['search']['value']);

                    $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                        ->where("seminuevos_venta.serie", '=', $valor)
                        ->orderBy($order_column_name, $order_column_dir)
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();
                }
            }
            if ($columna['data'] == 'contrato') {
                if (!empty($columna['search']['value'])) {
                    $valor = trim($columna['search']['value']);

                    $records = $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                        ->where("seminuevos_venta.contrato", '=', $valor)
                        ->orderBy($order_column_name, $order_column_dir)
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();
                }
            }
            if ($columna['data'] == 'contrato_act') {
                if (!empty($columna['search']['value'])) {
                    $valor = trim($columna['search']['value']);

                    $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                        ->where("seminuevos_venta.contrato_act", '=', $valor)
                        ->orderBy($order_column_name, $order_column_dir)
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();
                }
            }
            if ($columna['data'] == 'estado') {
                if (!empty($columna['search']['value'])) {
                    $valor = trim($columna['search']['value']);

                    $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                        ->where("seminuevos_venta.estado", '=', $valor)
                        ->orderBy($order_column_name, $order_column_dir)
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();
                }
            }
            if ($columna['data'] == 'vehiculo') {
                if (!empty($columna['search']['value'])) {
                    $valor = trim($columna['search']['value']);

                    $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                        ->where("seminuevos_venta.vehiculo", '=', $valor)
                        ->orderBy($order_column_name, $order_column_dir)
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();
                }
            }
        }

        if ($valor == "No") {
            $records = SeminuevosVenta::where('seminuevos_venta_estatus_id', 1)->orwhere('seminuevos_venta_estatus_id', 2)
                ->orderBy($order_column_name, $order_column_dir)
                ->skip($start)
                ->take($rowperpage)
                ->get();
        } else {
            $totalRecords = count($records);
            $totalRecordswithFilter = count($records);
        }

        $data_arr = array();
        $pro = "";
        foreach ($records as $record) {

            $data_arr[] = array(
                "id" => $record->id,
                "no_serie" => $record->serie,
                "economico" => $record->economico,
                "vehiculo" => $record->vehiculo,
                "placas" => $record->placas,
                "estado" => $record->estado,
                "contrato" => $record->contrato,
                "contrato_act" => $record->contrato_act,
                "precio_publico" => $record->precio_publico,
                "precio_cliente" => $record->precio_cliente,
                "permisos" => $permiso_array,
                'acciones' => null,
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );

        return response()->json($response);        
    }

    public function cargamasivaunidades(Request $request)
    {
        // dd($request->file('file_carga'));
        Excel::import(new UnidadesSeminuevasImport(), $request->file('file_carga'));

        session()->flash('success', 'Se importó correctamente el archivo.');
        return redirect()->route('seminuevos.vehiculosdisponibles');
    }

    public function editarvehiculo($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.editar-vehiculo', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function editvehiculo(Request $request)
    {
        $unidad = SeminuevosVenta::where('id', $request->id_unidad)->first();
        $data_upd = [
            'seminuevos_venta_estatus_id' => $request->seminuevos_venta_estatus_id,
            'contrato' => $request->contrato,
            'contrato_act' => $request->contrato_act,
            'economico' => $request->economico,
            'serie' => $request->serie,
            'vehiculo' => $request->vehiculo,
            'modelo' => $request->modelo,
            'placas' => $request->placas,
            'estado' => $request->estado,
            'transmision' => $request->transmision,
            'kilometraje' => $request->kilometraje,
            'color' => $request->color,
            'pasajeros' => $request->pasajeros,
            'puertas' => $request->puertas,
            'descripcion' => $request->descripcion,
            'precio_publico' => $request->precio_publico,
            'precio_cliente' => $request->precio_cliente,
            'nombre_cliente' => $request->nombre_cliente,
            'correo_cliente' => $request->correo_cliente,
            'telefono_cliente' => $request->telefono_cliente,
            'fecha_apartado' => $request->fecha_apartado,
            'fecha_pago' => $request->fecha_pago,
            'op_apartado' => $unidad->seminuevos_venta_estatus_id,
            'iduserUpdated' => auth()->user()->id,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        SeminuevosVenta::where('id', $request->id_unidad)->update($data_upd);


        $colIdDocumento = $request->id_documento;
        $colIdMonto = $request->monto;

        if ($request->hasfile('archivo')) {
            $archivos = $request->file('archivo');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'seminuevos_tipo_pago_id' => $colIdDocumento[$indice],
                    'documento' => $archivoNombre,
                    'monto' => $colIdMonto[$indice],
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosEvidenciaPago::insert($data);
            }
        }

        $unidad = Unidad::find($request->id);
        if ($request->hasfile('foto')) {
            $archivos = $request->file('foto');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'fotografia' => $archivoNombre,
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosVentaFotografia::insert($data);
            }
        }

        session()->flash('success', 'La información se modifico correctamente');
        return redirect()->route('seminuevos.vehiculosdisponibles');


    }

    public function deleteevidenciasem(Request $request)
    {
        $doc = SeminuevosEvidenciaPago::findOrFail($request->id);
        $estatus = true;
        if ($doc) {
            Storage::delete('seminuevos/' . $doc->seminuevos_venta_id . '/' . $doc->documento);
            SeminuevosEvidenciaPago::where('id', $request->id)->delete();
        } else {
            $estatus = false;
        }

        return response()->json([
            'estatus' => $estatus,
        ]);
    }

    public function deletefotoseminuevo(Request $request)
    {
        $doc = SeminuevosVentaFotografia::findOrFail($request->id);
        $estatus = true;
        if ($doc) {
            Storage::delete('seminuevos/' . $doc->seminuevos_venta_id . '/' . $doc->fotografia);
            SeminuevosVentaFotografia::where('id', $request->id)->delete();
        } else {
            $estatus = false;
        }

        return response()->json([
            'estatus' => $estatus,
        ]);
    }

    public function vervehiculoseminuevo($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.ver-vehiculo-disponible', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function pdfseminuevo($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        // Generar HTML
        $header = view('seminuevos.ver-seminuevo-pdf-header')->render();
        $footer = view('seminuevos.ver-seminuevo-pdf-footer')->render();
        $body = view('seminuevos.ver-seminuevo-pdf-body', compact('unidad'))->render();

        // Crear mPDF
        $mpdf = new Mpdf([
            'format' => [216, 340],
            'tempDir' => storage_path('app/mpdf-temp')
        ]);

        $mpdf->SetDisplayMode('fullpage');

        $mpdf->setAutoTopMargin = 'stretch';
        $mpdf->setAutoBottomMargin = 'stretch';

        // Cargar logotipo ANTES de generar el HTML
        $path = public_path('theme/assets/media/logos/logojetvan-pdf.png');

        if (File::exists($path)) {
            $mpdf->imageVars['logo'] = File::get($path);
        }

        // Encabezado y pie de página
        $mpdf->SetHTMLHeader($header);
        $mpdf->SetHTMLFooter($footer);

        // Generar contenido
        $mpdf->WriteHTML($body);

        // Entregar PDF a Laravel
        $pdf = $mpdf->Output('', 'S');

        return response($pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Seminuevo-' . $unidad->serie . '.pdf"');
    }

    // V  E H I C U L O S   A P A R T A D O S   apartados______________________________________________

    public function vehiculosapartados()
    {
        $vehiculos_apartados = SeminuevosVenta::where('seminuevos_venta_estatus_id', 3)->orderby('fecha_apartado', 'DESC')->get();
        // $apartadosvencidos = SeminuevosVenta::where('fecha_apartado', '<=', now()->subDays(1))
        //     ->where('seminuevos_venta_estatus_id', 3)
        //     ->get();

        $apartadosvencidos = SeminuevosVenta::where('fecha_apartado', '<=', now()->subDays(1)->startOfDay())
            ->where('seminuevos_venta_estatus_id', 3)
            ->get();
        // dd($actividadesVencidas);

        return view('seminuevos.vehiculos-apartados', compact('vehiculos_apartados', 'apartadosvencidos'));
    }

    public function vervehiculoapartado($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.ver-vehiculo-apartado', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function editarvehiculoapartado($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.editar-vehiculo-apartado', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function editvehiculoapartado(Request $request)
    {

        $data_upd = [
            'seminuevos_venta_estatus_id' => $request->seminuevos_venta_estatus_id,
            'contrato' => $request->contrato,
            'contrato_act' => $request->contrato_act,
            'economico' => $request->economico,
            'serie' => $request->serie,
            'vehiculo' => $request->vehiculo,
            'modelo' => $request->modelo,
            'placas' => $request->placas,
            'estado' => $request->estado,
            'transmision' => $request->transmision,
            'kilometraje' => $request->kilometraje,
            'color' => $request->color,
            'pasajeros' => $request->pasajeros,
            'puertas' => $request->puertas,
            'descripcion' => $request->descripcion,
            'precio_publico' => $request->precio_publico,
            'precio_cliente' => $request->precio_cliente,
            'nombre_cliente' => $request->nombre_cliente,
            'correo_cliente' => $request->correo_cliente,
            'telefono_cliente' => $request->telefono_cliente,
            'fecha_apartado' => $request->fecha_apartado,
            'op_apartado' => $request->op_apartado,
            'estatus_pago' => 0,
            'fecha_pago' => $request->fecha_pago,
            'iduserUpdated' => auth()->user()->id,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        SeminuevosVenta::where('id', $request->id_unidad)->update($data_upd);


        $colIdDocumento = $request->id_documento;
        $colIdMonto = $request->monto;

        if ($request->hasfile('archivo')) {
            $archivos = $request->file('archivo');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'seminuevos_tipo_pago_id' => $colIdDocumento[$indice],
                    'documento' => $archivoNombre,
                    'monto' => $colIdMonto[$indice],
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosEvidenciaPago::insert($data);
            }
        }

        $unidad = Unidad::find($request->id);
        if ($request->hasfile('foto')) {
            $archivos = $request->file('foto');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'fotografia' => $archivoNombre,
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosVentaFotografia::insert($data);
            }
        }

        session()->flash('success', 'La información se modifico correctamente');
        return redirect()->route('seminuevos.vehiculosapartados');
    }


    public function senmailapartado(Request $request)
    {


        $unidad = SeminuevosVenta::where('id', $request->id)->first();
        // dd($unidad);
        Log::info('ENTRO AL METODO ENVIAR CORREO');

        try {

            Mail::to('fernando.diaz@jetvan.com.mx')->send(new NotificacionSeminuevos($unidad));
            // Mail::to($unidad->correo_cliente)->send(new NotificacionSeminuevos($unidad));

            Log::info('CORREO ENVIADO');

            return redirect()->back()->with('success', 'Correo enviado correctamente');

        } catch (\Throwable $e) {

            Log::error('ERROR AL ENVIAR CORREO: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Error al enviar correo');
        }


        // dd($request);
    }

    public function descargadisponiblesexcel()
    {
        $fecha = date('Y-m-d');
        $hora = date('H:i:s');

        return Excel::download(
            new SeminuevosDisponiblesExport,
            'Seminuevos Disponibles Fecha:' . $fecha . ' Hora:' . $hora . '.xlsx'
        );
    }
    public function descargaapartadosexcel()
    {
        $fecha = date('Y-m-d');
        $hora = date('H:i:s');

        return Excel::download(
            new SeminuevosApartadoExport,
            'Seminuevos Apartados Fecha:' . $fecha . ' Hora:' . $hora . '.xlsx'
        );
    }
    public function descargavendidosexcel()
    {

        $fecha = date('Y-m-d');
        $hora = date('H:i:s');

        return Excel::download(
            new SeminuevosVendidosExport,
            'Seminuevos Vendidos Fecha:' . $fecha . ' Hora:' . $hora . '.xlsx'
        );
    }


    public function estatuscorreoapartado(Request $request)
    {

        $data = [
            'correo_apartado' => 1,
            'updated_at' => date('Y-m-d H:i:s'),
            'fecha_correo_apartado' => date('Y-m-d H:i:s')
        ];
        SeminuevosVenta::where('id', $request->id)->update($data);

        return response()->json([
            'success' => true
        ]);
    }


    // V  E H I C U L O S   V E N D I D O S   vendidos______________________________________________
    public function vehiculosvendidos()
    {
        $vehiculos_vendidos = SeminuevosVenta::where('seminuevos_venta_estatus_id', 4)->get();

        $vendido_cliente = SeminuevosVenta::where('op_apartado', 1)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 1)->get();
        $vendido_cliente_monto = SeminuevosVenta::where('op_apartado', 1)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 0)->sum('precio_cliente');
        $vendido_publico = SeminuevosVenta::where('op_apartado', 2)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 1)->get();
        $vendido_publico_monto = SeminuevosVenta::where('op_apartado', 2)->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 0)->sum('precio_publico');

        return view('seminuevos.vehiculos-vendidos', compact('vehiculos_vendidos', 'vendido_cliente', 'vendido_cliente_monto', 'vendido_publico', 'vendido_publico_monto'));
    }

    public function vervehiculovendido($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.ver-vehiculo-vendido', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function editarvehiculovendido($id_unidad)
    {
        $unidad = SeminuevosVenta::where('id', $id_unidad)->first();
        $documentos = SeminuevosTipoPago::get();
        $estatus = SeminuevosEstatus::get();
        $fotografias = SeminuevosVentaFotografia::where('seminuevos_venta_id', $id_unidad)->get();

        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach ($documentos as $documento) {
            $cadenaTipoDocumento .= '"' . $documento->id . '":"' . $documento->tipo_evidencia . '",';
        }
        $cadenaTipoDocumento = '{' . rtrim($cadenaTipoDocumento, ',') . '}';

        $documentos_pago = SeminuevosEvidenciaPago::where('seminuevos_venta_id', $id_unidad)->get();

        return view('seminuevos.editar-vehiculo-vendido', compact('unidad', 'cadenaTipoDocumento', 'estatus', 'fotografias', 'documentos_pago'));
    }

    public function editvehiculovendido(Request $request)
    {
        $data_upd = [
            'seminuevos_venta_estatus_id' => $request->seminuevos_venta_estatus_id,
            'contrato' => $request->contrato,
            'contrato_act' => $request->contrato_act,
            'economico' => $request->economico,
            'serie' => $request->serie,
            'vehiculo' => $request->vehiculo,
            'modelo' => $request->modelo,
            'placas' => $request->placas,
            'estado' => $request->estado,
            'transmision' => $request->transmision,
            'kilometraje' => $request->kilometraje,
            'color' => $request->color,
            'pasajeros' => $request->pasajeros,
            'puertas' => $request->puertas,
            'descripcion' => $request->descripcion,
            'precio_publico' => $request->precio_publico,
            'precio_cliente' => $request->precio_cliente,
            'nombre_cliente' => $request->nombre_cliente,
            'correo_cliente' => $request->correo_cliente,
            'telefono_cliente' => $request->telefono_cliente,
            'fecha_apartado' => $request->fecha_apartado,
            'op_apartado' => $request->op_apartado,
            'fecha_pago' => $request->fecha_pago,
            'iduserUpdated' => auth()->user()->id,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        SeminuevosVenta::where('id', $request->id_unidad)->update($data_upd);

        $colIdDocumento = $request->id_documento;
        $colIdMonto = $request->monto;

        if ($request->hasfile('archivo')) {
            $archivos = $request->file('archivo');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'seminuevos_tipo_pago_id' => $colIdDocumento[$indice],
                    'documento' => $archivoNombre,
                    'monto' => $colIdMonto[$indice],
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosEvidenciaPago::insert($data);
            }
        }

        $unidad = Unidad::find($request->id);
        if ($request->hasfile('foto')) {
            $archivos = $request->file('foto');
            foreach ($archivos as $indice => $archivo) {
                $archivoNombre = $archivo->hashName();
                $mimeType = $archivo->getMimeType();
                Storage::putFileAs('seminuevos/' . $request->id_unidad, $archivo, $archivoNombre);
                $data = [
                    'seminuevos_venta_id' => $request->id_unidad,
                    'fotografia' => $archivoNombre,
                    'created_at' => date('Y-m-d H:i:s'),
                    'iduserCreated' => auth()->user()->id,
                ];
                SeminuevosVentaFotografia::insert($data);
            }
        }

        session()->flash('success', 'La información se modifico correctamente');
        return redirect()->route('seminuevos.vehiculosvendidos');
    }


    //  C O N T A C T O    ___________________________________________________________________________

    public function listadocontacto()
    {
        $contacto = SeminuevosContacto::where('op_leido', 0)->get();
        $contactoVisto = SeminuevosContacto::where('op_leido', 1)->get();
        return view('seminuevos.listado-contacto', compact('contacto', 'contactoVisto'));
    }


    public function finalizarproceso(Request $request)
    {
        // dd($request);
        $data_upd = [
            'estatus_pago' => 1,
            'iduserUpdated' => auth()->user()->id,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        SeminuevosVenta::where('id', $request->id)->update($data_upd);

        session()->flash('success', 'La información se modifico correctamente');
        return redirect()->route('seminuevos.vehiculosvendidos');

    }

    public function correocontacto(Request $request)
    {
        $data = [
            'op_leido' => 1,
            'fecha_leido' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        SeminuevosContacto::where('id', $request->id)->update($data);

        return response()->json([
            'success' => true
        ]);
    }
}