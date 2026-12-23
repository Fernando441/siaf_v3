@extends('layouts.app')

@section('title')
    Inventario de vehiculos pendientes
@endsection

@push('scripts')
    <script src="{{ asset('js/seminuevos/CatalogoSeminuevos.js') }}"></script>
    <script src="{{ asset('js/seminuevos/CatalogoDisponibles.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/seminuevos/GraficasSeminuevos.js') }}"></script>
    <script>
        $(".modal-pdf").on('click', function () {
            var path = $(this).attr('rel-path');
            var modal = $("#exampleModalSizeSm");
            var object_pdf = $("#modal-body");
            var content = `<object id="object_pdf" type="application/pdf" data="` + path + `" width="100%" height="500" style="height: 85vh;">No Support</object>`;
            object_pdf.html(content);
            modal.modal("show");
        });
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush

@section('content')
    <style>
        .monto_venta_publico {
            font-size: 14px;
            color: #000;
            display: inline-flex;
            flex-direction: column;
            background: #c0ffd8;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .monto_venta_cliente {
            font-size: 14px;
            color: #000;
            display: inline-flex;
            flex-direction: column;
            background: #c0ffd8;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .user-cell img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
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
                                        <a href="#" class="grafica-tooltip">
                                            <img alt="Logo" id="grafica" class="button-grafica brand-logo"
                                                src="{{ asset('img/grafica.png') }}" />
                                            <span class="tooltip-text"></span>
                                        </a>
                                    </span>
                                    <h3 class="card-label">Inventario de vehículos </h3>
                                </div>

                                <div class="card-toolbar">
                                    <div class="card-toolbar">
                                        <a class="btn btn-link-primary font-weight-bold mr-2 busqueda" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                                            Busqueda
                                        </a>

                                        {{-- <button type="button" id="descarga_excel" class="btn btn-success">Descargar
                                            Excel</button> --}}
                                        <a href="{{ route('seminuevos.descargadisponiblesexcel') }}" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i>
                                            Exportar Excel
                                        </a>
                                        <input type="hidden" id="op_busqueda" value="1">

                                    </div>
                                    {{-- <a href="{{ route('cliente.agregarCliente') }}"
                                        class="btn btn-light-primary font-weight-bolder mr-3 ml-3"><i
                                            class="la la-plus"></i>Nuevo</a> --}}
                                    <!--end::Button-->

                                    <a href="#" id="carga_masiva_cli"
                                        class="btn btn-light-primary font-weight-bolder mr-3 ml-3"><i
                                            class="la la-plus"></i>carga masiva</a>

                                    <input type="hidden" id="op_busqueda" value="1">

                                </div>
                            </div>
                            <div class="card-body">
                                <!-- ESTADISTICAS -->
                                <div class="row dashboard-stats">

                                    <!-- TOTAL DE EQUIPOS -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="stat-card stat-blue">
                                            <div class="stat-content">
                                                <div class="stat-value">
                                                    {{ count($total_vehiculos) }}
                                                </div>
                                                <div class="stat-label">
                                                    Total de vehículos
                                                </div>
                                            </div>

                                            <div class="stat-icon">
                                                <i class="fas fa-car"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- EQUIPOS ASIGNADOS -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="stat-card stat-cyan">
                                            <div class="stat-content">
                                                <div class="stat-value">
                                                    {{ $total_vehiculos->whereIn('seminuevos_venta_estatus_id', [1, 2])->count() }}
                                                </div>
                                                <div class="stat-label">
                                                    Vehículos disponibles

                                                </div>

                                            </div>

                                            <div class="stat-icon">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- EQUIPOS SIN ASIGNAR -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="stat-card stat-gold">
                                            <div class="stat-content">
                                                <div class="stat-value">
                                                    {{ $total_vehiculos->where('seminuevos_venta_estatus_id', 3)->count()}}
                                                </div>
                                                <div class="stat-label">
                                                    Vehículos apartados

                                                </div>
                                            </div>

                                            <div class="stat-icon">
                                                <i class="fas fa-clock"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- PORCENTAJE -->
                                    <div class="col-xl-3 col-lg-6 col-md-6">
                                        <div class="stat-card stat-red">
                                            <div class="stat-content">
                                                <div class="stat-value">
                                                    {{ $total_vehiculos->where('seminuevos_venta_estatus_id', 4)->where('estatus_pago', 0)->count()}}
                                                </div>
                                                <div class="stat-label">
                                                    Vehículos vendidos
                                                </div>
                                            </div>

                                            <div class="stat-icon">
                                                <i class="far fa-trash-alt"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- FIN ESTADISTICAS -->

                                {{-- PANEL DE GRAFICAS --}}
                                <div class="row oculto" id="div_grafica">

                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">Dashboard KPI's</h3>
                                            </div>

                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-9">
                                                        <div class="row">
                                                            <!-- graficaEquiposAsignados -->
                                                            <div class="col-lg-12 col-md-6 mb-4">
                                                                <canvas id="graficaVehiculosEstados"></canvas>
                                                                @php
                                                                    $datosVehiculosEstados = $total_vehiculos
                                                                        ->groupBy(fn($unid) => trim($unid->estado))
                                                                        ->map(fn($vehiculos) => $vehiculos->count());
                                                                @endphp

                                                                <script>
                                                                    window.datosVehiculosEstados = @json($datosVehiculosEstados);
                                                                    console.log(window.datosVehiculosEstados);
                                                                </script>
                                                            </div>
                                                            <!-- graficaTiposEquipos -->
                                                            {{-- <div class="col-lg-4 col-md-6">
                                                                <canvas id="graficaVehiculosModelo"></canvas>
                                                                @php
                                                                $datosVehiculosModelo = $total_vehiculos
                                                                ->groupBy(fn($unid) => trim($unid->modelo))
                                                                ->map(fn($modelo) => $modelo->count());
                                                                @endphp

                                                                <script>
                                                                    window.datosVehiculosModelo = @json($datosVehiculosModelo);
                                                                    console.log(window.datosVehiculosModelo);
                                                                </script>
                                                            </div> --}}
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-4">
                                                                <canvas id="graficaVehiculosVendidos"></canvas>
                                                                <input type="hidden" id="venta_cliente"
                                                                    value="{{ count($vendido_cliente) }}">
                                                                <input type="hidden" id="venta_publico"
                                                                    value="{{ count($vendido_publico) }}">
                                                            </div>

                                                            <div class="col-lg-4">
                                                                <div class="row dashboard-stats">
                                                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                                                        <div class="stat-card stat-blue">
                                                                            <div class="stat-content">
                                                                                <div class="stat-value">
                                                                                    {{-- ${{ number_format($vendido_cliente_monto, 2) }} --}}
                                                                                </div>
                                                                                <div class="stat-label">
                                                                                    Vendidos a Clientes
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-lg-12 col-md-12">
                                                                        <canvas id="graficaVehiculosModelo"></canvas>
                                                                        @php
                                                                            $datosVehiculosModelo = $total_vehiculos
                                                                                ->groupBy(fn($unid) => trim($unid->modelo))
                                                                                ->map(fn($modelo) => $modelo->count());
                                                                        @endphp

                                                                        <script>
                                                                            window.datosVehiculosModelo = @json($datosVehiculosModelo);
                                                                            console.log(window.datosVehiculosModelo);
                                                                        </script>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="row dashboard-stats">
                                                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                                                        <div class="stat-card stat-cyan">
                                                                            <div class="stat-content">
                                                                                <div class="stat-value">
                                                                                    {{-- ${{ number_format($vendido_publico_monto, 2) }} --}}
                                                                                </div>
                                                                                <div class="stat-label">
                                                                                    Vendidos a Publico
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="col-lg-3">
                                                        @php
                                                            $datosVehiculosContrato = $total_vehiculos
                                                                ->groupBy(fn($unid) => trim($unid->contrato_act))
                                                                ->map(fn($contrato) => $contrato->count());
                                                        @endphp

                                                        <script>
                                                            window.datosVehiculosContrato = @json($datosVehiculosContrato);
                                                            console.log(window.datosVehiculosContrato);
                                                        </script>
                                                        <table class="table table-bordered text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th>Contrato Act.</th>
                                                                    <th>Cantidad</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($datosVehiculosContrato as $contrato => $cantidad)
                                                                    <tr>
                                                                        <td>{{ $contrato }}</td>
                                                                        <td>{{ $cantidad }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                {{-- FIN PANEL --}}

                                {{-- Carga masiva --}}
                                <input type="hidden" id="num_carga" value="0">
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

                                <div class="collapse" id="collapseExample">
                                    <div class="card card-body">
                                      <!--begin: Search Form-->
                                      <form class="mb-15">
                                        <div class="row mb-6">
                                          <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Serie:</label>
                                                <input type="text" class="form-control datatable-input"data-col-index="1" />
                                          </div>
                                          <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Contrato:</label>
                                            <input type="text" class="form-control datatable-input"data-col-index="7" />
                                          </div>
                                          <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Contrato Act.:</label>
                                            <input type="text" class="form-control datatable-input"data-col-index="8" />
                                          </div>
                                        </div>

                                        <div class="row mb-6">
                                          <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Placas:</label>
                                            <input type="text" class="form-control datatable-input"data-col-index="5" />
                                          </div>
{{--                                           <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Estado:</label>
                                            <input type="text" class="form-control datatable-input"data-col-index="6" />
                                          </div> --}}
                                          <div class="col-lg-4 mb-lg-0 mb-6">
                                            <label>Vehiculo:</label>
                                            <input type="text" class="form-control datatable-input"data-col-index="3" />
                                          </div>
                                        </div>

                                        <div class="row mt-8">
                                          <div class="col-lg-12">
                                            <button class="btn btn-primary btn-primary--icon" id="kt_search">
                                              <span><i class="la la-search"></i><span>Buscar</span></span>
                                            </button>&#160;&#160;
                                            <button class="btn btn-secondary btn-secondary--icon" id="kt_reset">
                                              <span><i class="la la-close"></i><span>Limpiar</span></span>
                                            </button>
                                          </div>
                                        </div>
                                      </form>
                                    </div>
                                </div>

                                <!--begin: Datatable-->
                                <table class="table table-hover table-checkable seminuevos_tab"
                                    id="kdatatable_disponibles">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Opciones</th>
                                            <th>No. Serie</th>
                                            <th>Económico</th>
                                            <th>Vehiculo</th>
                                            <th>Modelo</th>
                                            <th>Placas</th>
                                            <th>Estado</th>
                                            <th>Contrato</th>
                                            <th>Contrato Act.</th>
                                            <th>Precio Publico</th>
                                            <th>Precio Cliente</th>

                                        </tr>
                                    </thead>

                                    <tbody>
{{--                                         @foreach($vehiculos_pendientes as $unid)
                                            <tr>
                                                <td class="text-center">
                                                    <button rel-path="{{ route('seminuevos.pdfseminuevo', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon modal-pdf"
                                                        title="Ver PDF" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top">
                                                        <i class="far fa-file-pdf"></i>
                                                    </button>

                                                    <a href="{{ route('seminuevos.vervehiculoseminuevo', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon"
                                                        title="Ver registro" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top"> <i class="flaticon-eye"></i></a>

                                                    <a href="{{ route('seminuevos.editarvehiculo', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon"
                                                        title="Editar registro" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top"><i class="flaticon-edit"></i></a>
                                                </td>
                                                <td>{{ $unid->serie }}</td>
                                                <td>{{ $unid->economico }}</td>
                                                <td>{{ $unid->vehiculo }}</td>
                                                <td>{{ $unid->modelo }}</td>
                                                <td class="user-cell">
                                                    <span>{{ $unid->placas }}</span>
                                                </td>
                                                <td>{{ $unid->estado }}</td>
                                                <td>{{ $unid->contrato }}</td>
                                                <td>{{ $unid->contrato_act }}</td>
                                                <td>
                                                    @if($unid->seminuevos_venta_estatus_id == 2)
                                                        <span class="label font-weight-bold monto_venta_publico label-inline"
                                                            style="width: 80px;!important">${{  number_format($unid->precio_publico, 2, '.', ',') }}</span>

                                                    @else
                                                        ${{  number_format($unid->precio_publico, 2, '.', ',') }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($unid->seminuevos_venta_estatus_id == 1)
                                                        <span class="label font-weight-bold monto_venta_cliente label-inline"
                                                            style="width: 80px;!important">${{  number_format($unid->precio_cliente, 2, '.', ',') }}</span>

                                                    @else
                                                        ${{  number_format($unid->precio_cliente, 2, '.', ',') }}
                                                    @endif
                                                </td>


                                            </tr>
                                        @endforeach --}}
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th class="text-center">Opciones</th>
                                            <th>No. Serie</th>
                                            <th>Económico</th>
                                            <th>Vehiculo</th>
                                            <th>Modelo</th>
                                            <th>Placas</th>
                                            <th>Estado</th>
                                            <th>Contrato</th>
                                            <th>Contrato Act.</th>
                                            <th>Precio Publico</th>
                                            <th>Precio Cliente</th>

                                        </tr>
                                    </tfoot>

                                </table>
                                <!--end: Datatable-->

                                <input type="hidden" id="datatable_i18n"
                                    value="{{ asset('/js/datatables/i18n/es-mx.json') }}">
                                <input type="hidden" id="disponiblesdatatable" value="{{ route('seminuevos.disponiblesdatatable') }}">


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


    <div class="modal fade" id="exampleModalSizeSm" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeSm"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Seminuevo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div id="modal-body" class="modal-body">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn btn-secondary font-weight-bold" data-dismiss="modal"><i
                            class="la la-times"></i>Cerrar</button>

                </div>
            </div>
        </div>
    </div>
@endsection