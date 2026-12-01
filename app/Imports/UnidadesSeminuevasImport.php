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
            dd($row);
            if($unidad != null)
            {
                $data = [
                    'equipamiento' => $row['serie'],
                    'unidad_id' => $this->unidad,
                    'equipamiento_pendiente' => 0,
                    'iduserCreated' =>auth()->user()->id,
                    'iduserUpdated' =>auth()->user()->id,
                    'created_at' =>date('Y-m-d H:i:s'),
                    'updated_at' =>date('Y-m-d H:i:s')
                ];

                SeminuevosVenta::insert($data);
            }else{

            }
        }

        // $dato ="Existe";
        // $data_unidad = [
        //     'op_equipamiento' => 1,
        //     'iduserUpdated' => auth()->user()->id,
        //     'updated_at' => date('Y-m-d H:i:s')

        // ];

        // Unidad::where('id', $this->unidad)->update($data_unidad);

        session()->flash('success', 'La información se cargo correctamente');
        return redirect()->route('seminuevos.vehiculosdisponibles');
    }

}