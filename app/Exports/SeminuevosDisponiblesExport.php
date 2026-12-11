<?php

namespace App\Exports;

use App\Models\Seminuevos\SeminuevosVenta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SeminuevosDisponiblesExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return SeminuevosVenta::where('seminuevos_venta_estatus_id', 2)->get();
    }

    public function headings(): array
    {
        return [
            'contrato',
            'contrato_act',
            'economico',
            'serie',
            'vehiculo',
            'modelo',
            'placas',
            'estado',
            'transmision',
            'precio_publico',
            'nombre_cliente',
            'correo_cliente',
            'telefono_cliente',
            'fecha_apartado'

        ];
    }


    public function map($seminuevo): array
    {
        return [
            $seminuevo->contrato,
            $seminuevo->contrato_act,
            $seminuevo->economico,
            $seminuevo->serie,
            $seminuevo->vehiculo,
            $seminuevo->modelo,
            $seminuevo->placas,
            $seminuevo->estado,
            $seminuevo->transmision,
            $seminuevo->precio_publico,
            $seminuevo->nombre_cliente,
            $seminuevo->correo_cliente,
            $seminuevo->telefono_cliente,
            $seminuevo->fecha_apartado,
        ];
    }

}
