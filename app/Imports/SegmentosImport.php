<?php

namespace App\Imports;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Segmento\Accesorios;
use App\Models\Segmento\Blindaje;
use App\Models\Segmento\Capacidad;
use App\Models\Segmento\Carroceria;
use App\Models\Segmento\Cilindro;
use App\Models\Segmento\Direccion;
use App\Models\Segmento\EnInventario;
use App\Models\Segmento\EspejosLaterales;
use App\Models\Segmento\Gps;
use App\Models\Segmento\LantaRefaccion;
use App\Models\Segmento\Motor;
use App\Models\Segmento\NoCilindro;
use App\Models\Segmento\Pasajero;
use App\Models\Segmento\Potencia;
use App\Models\Segmento\Puerta;
use App\Models\Segmento\Radio;
use App\Models\Segmento\TipoVehiculo;
use App\Models\Segmento\Transmision;
use App\Models\Segmento\Segmento;
use App\Models\Segmento\ModalidadDireccion;
use App\Models\Segmento\Traccion;
use App\Models\Segmento\Version;
use App\Models\Segmento\RendimientoCombustible;
use App\Models\Unidad\MarcaUnidad;
use App\Models\Unidad\ModeloUnidad;
use App\Imports\SegmentosImport;
use Maatwebsite\Excel\Concerns\{Importable, ToCollection, WithHeadingRow, WithValidation, SkipsFailures};

class UsuariosClienteImport implements ToCollection, WithHeadingRow
{
    use Importable, SkipsFailures;


    public function  __construct()
    {
        // $this->licitacion = $licitacion;
    }


    public function collection(Collection $rows)
    {

        foreach ($rows as $row){
            dd($row);
            $tipo_vehiculo = $this->obtenertipovehiculo($row['tipo']);
            $segmento = $this->insertsegmento($tipo_vehiculo);

            
        }

        session()->flash('success', 'La información se cargo correctamente');
        return redirect()->route('segmento.catalogosegmentoss');
    }

    public function obtenertipovehiculo($tipo_vehiculo)
    {
        dd($tipo_vehiculo);
    }

    public function insertsegmento($tipo_vehiculo)
    {
        $data = [

            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s')
        ];

        // User::insert($data);
    }

}