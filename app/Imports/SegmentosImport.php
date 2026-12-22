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
use App\Models\Segmento\TipoHibrido;
use Maatwebsite\Excel\Concerns\{Importable, ToCollection, WithHeadingRow, WithValidation, SkipsFailures};

class SegmentosImport implements ToCollection, WithHeadingRow
{
    use Importable, SkipsFailures;


    public function  __construct()
    {
        // $this->licitacion = $licitacion;
    }


    public function collection(Collection $rows)
    {

        foreach ($rows as $row){
            // dd( $row);
            $tipo_vehiculo = $this->obtenertipovehiculo($row['tipo']);
            $carroceria = $this->obtenercarroceria($row['carroceria']);
            $marca = $this->obtenermarca($row['marca']);
            $modelo = $this->obtenermodelo($row['submarca']);
            $version = $this->obtenerversion($row['version']);
            $no_puertas = $this->obtenernopuertas($row['no_puertas']);
            $no_cilindros = $this->obtenernocilindros($row['no_cilindros']); 
            $accesorios = $this->obteneraccesorio($row['aire_acondicionado']); 
            $pasajeros = $this->obtenerpasajeros($row['plazas_o_pasajeros']); 
            $rendimiento_combustible = $this->obtenerrendimientocombustuble($row['rendimiento_combustible']); 
            $potencia = $this->obtenerpotencia($row['potencia_hp']);
            $motor = $this->obtenercombustible($row['combustible']);
            $tipo_hibrido = $this->obtenertipohibrido($row['tipo_de_hibrido']);
            $traccion = $this->obtenertraccion($row['traccion']);
            $transmision = $this->obtenertransmision($row['transmision']);
            $direccion = $this->obtenerdireccion($row['direccion']);
            $modalidad_direccion = $this->obtenermodalidaddireccion($row['modalidad_de_direccion']);
            $capacidad_de_carga = $this->obtenercapacidadcarga($row['capacidad_de_carga']);

            $segmento = $this->insertsegmento($tipo_vehiculo,$carroceria,$marca,$modelo,$version,$no_puertas,$row['modelo'], $no_cilindros,$accesorios,$row['llanta_de_refaccion'],$pasajeros,$rendimiento_combustible,$potencia,$motor,$tipo_hibrido,$traccion,$row['seguridad_minima'],$transmision,$row['radio'],$row['espejos_laterales'],$direccion,$modalidad_direccion,$capacidad_de_carga);     

        }

        session()->flash('success', 'La información se cargo correctamente');
        return redirect()->route('segmento.catalogosegmentos');
    }

    public function obtenertipovehiculo($tipo_vehiculo)
    {
        $data_tipo = TipoVehiculo::where('tipo_vehiculo', $tipo_vehiculo)->first();
        if($data_tipo == null)
        {
            $data = [
                'tipo_vehiculo' => $tipo_vehiculo,
                'status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = TipoVehiculo::insertGetId($data);

        }else{
            $data_id = $data_tipo->id;
        }

        return $data_id;
    }

    public function obtenercarroceria($carroceria)
    {
        $data_carroceria = Carroceria::where('carroceria', $carroceria)->first();
        if($data_carroceria == null)
        {
            $data = [
                'carroceria' => $carroceria,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Carroceria::insertGetId($data);

        }else{
            $data_id = $data_carroceria->id;
        }

        return $data_id;
    }

    public function obtenermarca($marca)
    {
        $data_marca = MarcaUnidad::where('nombre_marca', $marca)->first();
        if($data_marca == null)
        {
            $data = [
                'nombre_marca' => $marca,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = MarcaUnidad::insertGetId($data);

        }else{
            $data_id = $data_marca->id;
        }

        return $data_id;        
    }

    public function obtenermodelo($modelo)
    {
        $data_modelo = ModeloUnidad::where('nombre_modelo', $modelo)->first();
        if($data_modelo == null)
        {
            $data = [
                'nombre_modelo' => $modelo,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = ModeloUnidad::insertGetId($data);

        }else{
            $data_id = $data_modelo->id;
        }

        return $data_id; 
    }

    public function obtenerversion($version)
    {
        $data_version = Version::where('version', $version)->first();
        if($data_version == null)
        {
            $data = [
                'version' => $version,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Version::insertGetId($data);

        }else{
            $data_id = $data_version->id;
        }

        return $data_id; 
    }

    public function obtenernopuertas($no_puertas)
    {
        $data_nopuertas = Puerta::where('puertas', $no_puertas)->first();
        if($data_nopuertas == null)
        {
            $data = [
                'puertas' => $no_puertas,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Puerta::insertGetId($data);

        }else{
            $data_id = $data_nopuertas->id;
        }

        return $data_id; 
    }

    public function obtenernocilindros($no_clindros)
    {
        $data_nocilindro = NoCilindro::where('no_cilindro', $no_clindros)->first();
        if($data_nocilindro == null)
        {
            $data = [
                'no_cilindro' => $no_clindros,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = NoCilindro::insertGetId($data);

        }else{
            $data_id = $data_nocilindro->id;
        }

        return $data_id; 
    }

    public function obteneraccesorio($accesorio)
    {
        $data_acccesorio = Accesorios::where('accesorios', $accesorio)->first();
        if($data_acccesorio == null)
        {
            $data = [
                'accesorios' => $accesorio,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Accesorios::insertGetId($data);

        }else{
            $data_id = $data_acccesorio->id;
        }

        return $data_id;
    }

    public function obtenerpasajeros($pasajeros)
    {
        $data_pasajeros = Pasajero::where('segmento_pasajerocol', $pasajeros)->first();
        if($data_pasajeros == null)
        {
            $data = [
                'segmento_pasajerocol' => $pasajeros,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Pasajero::insertGetId($data);

        }else{
            $data_id = $data_pasajeros->id;
        }

        return $data_id;        
    }

    public function obtenerrendimientocombustuble($rendimiento_combustible)
    {
        $data_excel = RendimientoCombustible::where('rendimiento_combustible', $rendimiento_combustible)->first();
        if($data_excel == null)
        {
            $data = [
                'rendimiento_combustible' => $rendimiento_combustible,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = RendimientoCombustible::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;  
    }

    public function obtenerpotencia($potencia)
    {
        $data_excel = Potencia::where('potencia', $potencia)->first();
        if($data_excel == null)
        {
            $data = [
                'potencia' => $potencia,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Potencia::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;        
    }

    public function obtenercombustible($motor)
    {
        $data_excel = Motor::where('motor', $motor)->first();
        if($data_excel == null)
        {
            $data = [
                'motor' => $motor,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Motor::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;        
    }

    public function obtenertipohibrido($tipo_hibrido)
    {
        $data_excel = TipoHibrido::where('tipo_hibrido', $tipo_hibrido)->first();
        if($data_excel == null)
        {
            $data = [
                'tipo_hibrido' => $tipo_hibrido,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = TipoHibrido::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function obtenertraccion($traccion)
    {
        $data_excel = Traccion::where('traccion', $traccion)->first();
        if($data_excel == null)
        {
            $data = [
                'traccion' => $traccion,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Traccion::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function obtenertransmision($transmision)
    {
        $data_excel = Transmision::where('transmision', $transmision)->first();
        if($data_excel == null)
        {
            $data = [
                'transmision' => $transmision,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Transmision::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function obtenerdireccion($direccion)
    {
        $data_excel = Direccion::where('direccion', $direccion)->first();
        if($data_excel == null)
        {
            $data = [
                'direccion' => $direccion,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Direccion::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function obtenermodalidaddireccion($modalidad_direccion)
    {
        $data_excel = ModalidadDireccion::where('modalidad_direccion', $modalidad_direccion)->first();
        if($data_excel == null)
        {
            $data = [
                'modalidad_direccion' => $modalidad_direccion,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = ModalidadDireccion::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function obtenercapacidadcarga($capacidad_de_carga)
    {
        $data_excel = Capacidad::where('capacidad', $capacidad_de_carga)->first();
        if($data_excel == null)
        {
            $data = [
                'capacidad' => $capacidad_de_carga,
                'id_status_delete' => 1,
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s')
            ];

            $data_id = Capacidad::insertGetId($data);

        }else{
            $data_id = $data_excel->id;
        }

        return $data_id;         
    }

    public function insertsegmento($tipo_vehiculo, $carroceria, $marca, $modelo, $version, $no_puertas, $year_unidad, $no_clindros,$accesorios,$llanta_de_refaccion, $pasajeros,$rendimiento_combustible, $potencia, $motor, $tipo_hibrido, $traccion, $seguridad, $transmision, $radio, $espejos_laterales, $direccion, $modalidad_direccion, $capacidad_de_carga)
    {

        if($llanta_de_refaccion == "SI"){ $llanta = 1; }else{ $llanta = 2; }   
        if($radio == "SI"){ $rdio = 1; }else{ $rdio = 2; }   

        $texto = strtoupper(trim($espejos_laterales));
        $espejos = match ($texto) {
            'DERECHO E IZQUIERDO' => '1,2',
            'DERECHO'             => '1',
            'IZQUIERDO'           => '2',
            default               => null,
        };

        $data = [
            'id_status_delete' => 1,
            'tipo_vehiculo_id' => $tipo_vehiculo,
            'carroceria_id' => $carroceria,
            'marca_unidad_id' => $marca,
            'modelo_unidad_id' => $modelo,
            'version_id' => $version,
            'year_unidad' => $year_unidad,
            'puerta_id' => $no_puertas,
            'no_cilindro_id' => $no_clindros,
            'cilindro_id' => 1,
            'accesorios' => $accesorios,
            'llanta_refaccion_id' => $llanta,
            'pasajero_id' => $pasajeros,
            'rendimiento_combustible_id' => $rendimiento_combustible,
            'potencia_id' => $potencia,
            'motor_id' => $motor,
            'tipo_hibrido_id' => $tipo_hibrido,
            'traccion_id' => $traccion,
            'seguridad_minima' => $seguridad,
            'transmision_id' => $transmision,
            'radio_id' => $rdio,
            'espejos_laterales' => $espejos,
            'direccion_id' => $direccion,
            'modalidad_direccion_id' => $modalidad_direccion,
            'capacidad_id' => $capacidad_de_carga,
            'en_inventario_id' => 1,
            'iduserCreated' =>auth()->user()->id,
            'iduserUpdated' =>auth()->user()->id,
            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s')
        ];
        // dd($data);

        Segmento::insert($data);
    }

}