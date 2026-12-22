<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\DB;

class TesoreriaFacturasVoBoExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        return DB::connection('jetvan')->table('mttosol')->where('supPago', '121')->where('autorizadoS', '1')->where('pagado', '0')->where('programadoPago', '0')->whereRaw("TIME(fechaAu) <= ?", ['13:59:59'])->get();
    }

    public function headings(): array
    {
        return [
            'FOLIO',
            'FECHA',
            'PROVEEDOR',
            'IMPORTE',
            'CLABE',
            'CONCEPTO',
            'CLIENTE',
            'RUTA_PDF',
            'UUID_FOLIO_FISCAL',
            'UUID_CANDIDATES',
            'UUID_SOURCE',
            'UUID_CONFIDENCE',
            'RFC_EMISOR',
            'RFC_RECEPTOR',
            'FECHA',
            'SUB_TOTAL',
            'IVA',
            'TOTAL',
            'ESTATUS_EXTRACCION',
            'OBSERVACIONES',
            'FACTURA_URL'
        ];
    }
    public function map($facturas): array
    {
        return [
            $facturas->id_mttoSol,
            $facturas->fechaEj,
            'PENDIENTE',
            $facturas->importe,
            'PENDIENTE',
            $facturas->concepto,
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            'PENDIENTE',
            $facturas->obs,
            'PENDIENTE'
        ];
    }
}