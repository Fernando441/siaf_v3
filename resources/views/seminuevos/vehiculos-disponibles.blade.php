@extends('layouts.app')

@section('title')
    Inventario de vehiculos pendientes
@endsection

@push('scripts')
  <script src="{{ asset('js/seminuevos/CatalogoSeminuevos.js') }}"></script>
@endpush

@section('content')
    <style>
        .monto_venta_publico{
            font-size: 14px;
            font-weight:bold;
            background-color: #5bff52;
        }

        .monto_venta_cliente{
            font-size: 14px;
            font-weight:bold;
            background-color: #5bff52;
        }

    </style>
    

    <div class="d-flex flex-row">

    <!--begin::List-->
    <div class="flex-row-fluid">
        <div class="d-flex flex-column flex-grow-1">

            <!--begin::Row-->
            <div class="row">
                <div class="col-xl-12">

                <!--begin::Card-->
                    <div class="card card-custom">
                        <div class="card-header">
                            <div class="card-title">
                      <span class="card-icon">
                        <i class="flaticon2-file text-primary"></i>
                      </span>
                                <h3 class="card-label">Inventario de vehículos </h3>
                            </div>
                            <div class="card-toolbar">
                                <a href="{{ route('cliente.agregarCliente') }}" class="btn btn-light-primary font-weight-bolder mr-3 ml-3"><i class="la la-plus"></i>Nuevo</a>
                                <!--end::Button-->

                                <a href="#" id="carga_masiva_cli"class="btn btn-light-primary font-weight-bolder mr-3 ml-3"><i class="la la-plus"></i>carga masiva</a>
                                
                                <input type="hidden" id="op_busqueda" value="1">
                                  
                            </div>
                        </div>
                        <div class="card-body">

                                <input type="hidden" id="num_carga" value="0">
                                {{-- Carga masiva --}}
                                <div class="card card-custom gutter-b oculto" id="div_cargamasiva">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h3 class="card-label">
                                                <small>Carga masiva de vehículos</small>
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <a href="/layout/Carga Masiva Vehiculos Venta.csv">Layout para la carga masiva</a>
                                        <div class="row">
                                            <div class="col-lg-10">
                                                <form class="form" action="{{ route('seminuevos.cargamasivaunidades') }}"
                                                    method="post" id="submit_carga" enctype="multipart/form-data"
                                                    content="text/html; charset=utf-8">
                                                    @csrf

                                                    {{-- <input type="hidden" name="licitacion_id" value=""> --}}
                                                    <div class="row">
                                                        <div class="col-lg-12  form-group">
                                                            {{-- <label>Carga Masiva</label> --}}
                                                            <div class='custom-file mt-2'>
                                                                <input type='file' class='custom-file-input' id='file_carga'
                                                                    name='file_carga' required />
                                                                <label class='custom-file-label'
                                                                    for='foto"+contadorFotografia+"'>Selecciona un
                                                                    archivo</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="col-lg-2 mt-2 form-group">
                                                <button type="button" id="send_carga" class="btn btn-primary">Subir</button>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                {{-- END Carga masiva --}}

                            <!--begin: Datatable-->
                            <table class="table table-hover table-checkable" id="kdatatable_vehiculos_disponibles">
                                <thead>
                                <tr>
                                    <th>No. Serie</th>
                                    <th>Económico</th>
                                    <th>Vehiculo</th>
                                    <th>Modelo</th>
                                    <th>Placas</th>
                                    <th>Estado</th>
                                    <th>Contrato</th>
                                    {{-- <th>Estatus</th> --}}
                                    <th>Precio Publico</th>
                                    <th>Precio Cliente</th>
                                  <th class="text-center">Opciones</th>
                                </tr>
                                </thead>

                                <tbody>
                                    @foreach($vehiculos_pendientes as $unid)
                                        <tr>
                                            <td>{{ $unid->serie }}</td>
                                            <td>{{ $unid->economico }}</td>
                                            <td>{{ $unid->vehiculo }}</td>
                                            <td>{{ $unid->modelo }}</td>
                                            <td>{{ $unid->placas }}</td>
                                            <td>{{ $unid->estado }}</td>
                                            <td>{{ $unid->contrato }}</td>
{{--                                             <td>
                                                @if($unid->seminuevos_venta_estatus_id == 1)
                                                    Venta Cliente
                                                @else
                                                    Venta Publico
                                                @endif

                                            </td> --}}
                                            <td>
                                                @if($unid->seminuevos_venta_estatus_id == 2)
                                                    <span class="label font-weight-bold monto_venta_publico label-inline" style="width: 80px;!important">${{  number_format($unid->precio_publico, 2, '.', ','); }}</span>
                                                    
                                                @else
                                                    ${{  number_format($unid->precio_publico, 2, '.', ','); }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($unid->seminuevos_venta_estatus_id == 1)
                                                    <span class="label font-weight-bold monto_venta_cliente label-inline" style="width: 80px;!important">${{  number_format($unid->precio_cliente, 2, '.', ','); }}</span>
                                                    
                                                @else
                                                    ${{  number_format($unid->precio_cliente, 2, '.', ','); }}
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('seminuevos.vervehiculoseminuevo', $unid->id) }}" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Ver registro" data-theme="dark" data-toggle="tooltip" data-placement="top"> <i class="flaticon-eye"></i></a>

                                                <a href="{{ route('seminuevos.editarvehiculo',$unid->id) }}" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Editar registro" data-theme="dark" data-toggle="tooltip" data-placement="top"><i class="flaticon-edit"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                <tr>
                                    <th>No. Serie</th>
                                    <th>Económico</th>
                                    <th>Vehiculo</th>
                                    <th>Modelo</th>
                                    <th>Placas</th>
                                    <th>Estado</th>
                                    <th>Contrato</th>
                                    {{-- <th>Estatus</th> --}}
                                    <th>Precio Publico</th>
                                    <th>Precio Cliente</th>
                                  <th class="text-center">Opciones</th>
                                </tr>
                                </tfoot>

                            </table>
                            <!--end: Datatable-->

                            <input type="hidden" id="datatable_i18n" value="{{ asset('/js/datatables/i18n/es-mx.json') }}">

                        </div>
                    </div>
                    <!--end::Card-->
                    <!--end::Card-->
                </div>

            </div>
            <!--end::Row-->
        </div>
    </div>
    <!--end::List-->
</div>

 <form method="post" id="cli_act_form" action="{{ route('cliente.activarcliente') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id_cli_act" value="">
  </form> 

@endsection