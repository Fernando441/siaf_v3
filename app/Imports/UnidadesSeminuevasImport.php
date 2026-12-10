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
            
            $unidad = SeminuevosVenta::where('serie', $row['serie'])->first();
            
            $precio_cliente = $row['precio_cliente'] ?? '';
            $precio_cliente = $precio_cliente !== ''
                ? number_format((float) str_replace(['$', '.', ' '], '', $precio_cliente), 2, '.', '')
                : '0.00';

            $precio_publico = $row['precio_publico'] ?? '';
            $precio_publico = $precio_publico !== ''
                ? number_format((float) str_replace(['$', '.', ' '], '', $precio_publico), 2, '.', '')
                : '0.00';

            // dd($row);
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
                    'precio_publico' => $precio_publico,
                    'precio_cliente' => $precio_cliente,
                    'seminuevos_venta_estatus_id' => 2,
                    'iduserCreated' =>auth()->user()->id,
                    'iduserUpdated' =>auth()->user()->id,
                    'created_at' =>date('Y-m-d H:i:s'),
                    'updated_at' =>date('Y-m-d H:i:s')
                ];

                SeminuevosVenta::insert($data);

            }else{
                $data_upd = [
                    'contrato' => $row['contrato'],
                    'contrato_act' => $row['contrato_act'],
                    'economico' => $row['economico'],
                    'serie' => $row['serie'],
                    'vehiculo' => $row['vehiculo'],
                    'modelo' => $row['modelo'],
                    'placas' => $row['placas'],
                    'estado' => $row['estado'],
                    'transmision' => $row['transmision'],
                    'precio_publico' => $precio_publico,
                    'precio_cliente' => $precio_cliente,
                    'iduserUpdated' =>auth()->user()->id,
                    'updated_at' =>date('Y-m-d H:i:s')
                ];

                SeminuevosVenta::where('id', $unidad->id)->update($data_upd);
            }
        }



        session()->flash('success', 'La información se cargo correctamente');
        return redirect()->route('seminuevos.vehiculosdisponibles');
    }

}