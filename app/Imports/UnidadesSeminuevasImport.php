<?php

namespace App\Imports;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Seminuevos\SeminuevosVenta;
use Maatwebsite\Excel\Concerns\{Importable, ToCollection, WithHeadingRow, WithValidation, SkipsFailures};

class UnidadesSeminuevasImport implements ToCollection, WithHeadingRow
{
    use Importable, SkipsFailures;


    public function  __construct()
    {
        // $this->unidad = $unidad;
    }


    public function collection(Collection $rows)
    {

        foreach ($rows as $row){
            // Unidaddes vendidas
                // $precio_publico = $row['precio_publico'];

                // $precio_publico = str_replace(['€', ' '], '', $precio_publico);
                // $precio_publico = str_replace('.', '', $precio_publico);
                // $precio_publico = str_replace(',', '.', $precio_publico);

                // $precio_publico = (float) $precio_publico;


                // $precio_cliente = $row['precio_cliente'];

                // $precio_cliente = str_replace(['€', ' '], '', $precio_cliente);
                // $precio_cliente = str_replace('.', '', $precio_cliente);
                // $precio_cliente = str_replace(',', '.', $precio_cliente);

                // $precio_cliente = (float) $precio_cliente;

            //END Unidaddes vendidas
            
            $unidad = SeminuevosVenta::where('serie', $row['serie'])->first();
            //Unidades disponibles 
                // $precio_cliente = $row['precio_cliente'] ?? '';
                // $precio_cliente = $precio_cliente !== ''
                //     ? number_format((float) str_replace(['$', '.', ' '], '', $precio_cliente), 2, '.', '')
                //     : '0.00';

                // $precio_publico = $row['precio_publico'] ?? '';
                // $precio_publico = $precio_publico !== ''
                //     ? number_format((float) str_replace(['$', '.', ' '], '', $precio_publico), 2, '.', '')
                //     : '0.00';
            //END Unidades disponibles 


            if($unidad == null)
            {
                $data = [
                    'contrato' => $row['contrato'],
                    'contrato_act' => $row['contrato_act'],
                    'economico' => $row['economico'],
                    'serie' => $row['serie'],
                    'vehiculo' => $row['vehiculo'],
                    'modelo' => $row['modelo'],
                    'placas' => $row['placas'],
                    'estado' => $row['estado'],
                    'transmision' => $row['transmision'],
                    'precio_publico' => 0,
                    'precio_cliente' => 0,
                    'seminuevos_venta_estatus_id' => 3,

                    'op_apartado' => 1, 
                    'estatus_pago' => 0, 
                    'nombre_cliente' => $row['nombre_cliente'],

                    'iduserCreated' =>auth()->user()->id,
                    'iduserUpdated' =>auth()->user()->id,
                    'created_at' =>date('Y-m-d H:i:s'),
                    'updated_at' =>date('Y-m-d H:i:s')
                ];
                // dd($data);
                // SeminuevosVenta::insert($data);

            }else{
                // $data_upd = [
                //     'contrato' => $row['contrato'],
                //     'contrato_act' => $row['contrato_act'],
                //     'economico' => $row['economico'],
                //     'serie' => $row['serie'],
                //     'vehiculo' => $row['vehiculo'],
                //     'modelo' => $row['modelo'],
                //     'placas' => $row['placas'],
                //     'estado' => $row['estado'],
                //     'transmision' => $row['transmision'],
                //     'precio_publico' => $precio_publico,
                //     'precio_cliente' => $precio_cliente,
                //     'iduserUpdated' =>auth()->user()->id,
                //     'updated_at' =>date('Y-m-d H:i:s')
                // ];
                // dd($row['fecha_apartado']);

                // $fecha = Carbon::createFromFormat('d/m/Y', $row['fecha_apartado'])
                //     ->setTime(10, 22, 0)
                //     ->format('Y-m-d H:i:s');
                $fecha = Carbon::createFromFormat('!d/m/Y', trim($row['fecha_apartado']))
                    ->setTime(10, 22, 0)
                    ->format('Y-m-d H:i:s');

                $data_upd = [
                    'op_masivo' => 1,
                    'seminuevos_venta_estatus_id' => 3,
                    'nombre_cliente' => $row['nombre_cliente'],
                    'correo_cliente' => $row['correo_cliente'],
                    // 'telefono_cliente' => $row['telefono_cliente'],
                    'fecha_apartado'=> $fecha,
                    'iduserUpdated' =>auth()->user()->id,
                    'updated_at' =>date('Y-m-d H:i:s')
                ];
                // dd($data_upd);

                SeminuevosVenta::where('id', $unidad->id)->update($data_upd);
            }
        }



        session()->flash('success', 'La información se cargo correctamente');
        return redirect()->route('seminuevos.vehiculosdisponibles');
    }

}