@extends('layouts.app')

@section('title')
    Inventario de vehiculos apartados
@endsection

@push('scripts')
    <script src="{{ asset('js/seminuevos/CatalogoSeminuevos.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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

        /* CONTENEDOR PRINCIPAL DE ALERTAS */
        .alertas-scroll {
            max-height: 400px;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 5px 10px 10px 5px;
        }

        /* ESPACIADO ENTRE FILAS */
        .alertas-scroll>div {
            margin-bottom: 20px;
        }

        /* SCROLL PERSONALIZADO */
        .alertas-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .alertas-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .alertas-scroll::-webkit-scrollbar-thumb {
            background: #c5cbd3;
            border-radius: 10px;
        }

        .alertas-scroll::-webkit-scrollbar-thumb:hover {
            background: #98a2b3;
        }

        .color_mail {
            color: #669933 !important;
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
                                    <h3 class="card-label">Inventario de vehículos apartados</h3>
                                </div>
                                <div class="card-toolbar">
                                    {{-- <button type="button" id="descarga_excel" class="btn btn-success">Descargar
                                        Excel</button> --}}
                                    <a href="{{ route('seminuevos.descargaapartadosexcel') }}" class="btn btn-success">
                                        <i class="fas fa-file-excel"></i>
                                        Exportar Excel
                                    </a>
                                    <input type="hidden" id="op_busqueda" value="1">

                                </div>
                            </div>
                            <div class="card-body">


                                <div class="row alertas-scroll">
                                    @foreach($apartadosvencidos as $vencidos)
                                        <div class="col-lg-4">
                                            <div class="alerta-actividad-vencida">
                                                <div class="alerta-icono">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="alerta-contenido">
                                                    <div class="alerta-header">
                                                        <h5>Unidad apartada</h5>
                                                        <span class="alerta-badge">Vencida</span>
                                                    </div>
                                                    <p>
                                                        La siguiente unidad ya excedió el limite permitido para ser apartado.
                                                    </p>
                                                    <div class="alerta-detalles">
                                                        <div>
                                                            <small>Serie</small>
                                                            <strong>{{ $vencidos->serie }}</strong>
                                                        </div>
                                                        <div>
                                                            <small>Cliente</small>
                                                            <strong>{{ $vencidos->nombre_cliente }}</strong>
                                                        </div>
                                                    </div>

                                                    <div class="alerta-footer">
                                                        <span>
                                                            <i class="fas fa-clock"></i>
                                                            {{ $vencidos->fecha_apartado }}
                                                        </span>
                                                        <a href="{{ route('seminuevos.editarvehiculoapartado', $vencidos->id) }}"
                                                            class="btn-atender">
                                                            Atender unidad
                                                            <i class="fas fa-arrow-right"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <input type="hidden" name="enviarCorreoApartadoSeminuevos"
                                    id="enviarCorreoApartadoSeminuevos"
                                    value="{{ route('seminuevos.estatuscorreoapartado') }}">


                            <!--begin: Datatable-->
                            <table class="table table-hover table-checkable mt-2" id="kdatatable_vehiculos_disponibles">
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
                                    {{-- <th>Estatus</th> --}}
                                    <th>Precio Publico</th>
                                    <th>Precio Cliente</th>
                                    <th>Fecha apartado</th>
                                  
                                </tr>
                                </thead>


                                    <tbody>
                                        @foreach($vehiculos_apartados as $unid)
                                            <tr>
                                                <td class="text-center">
                                                    {{--
                                                    <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
                                                    {{-- <button type="button" id="btnEnviarCorreo" data-id="{{ $unid->id }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon">
                                                        <i class="flaticon-mail"></i>
                                                    </button> --}}

                                                    @php
                                                        $asunto = "Vehículo: " . $unid->vehiculo .
                                                            ", No. serie: " . $unid->serie .
                                                            ", Modelo: " . $unid->modelo .
                                                            ", Placa: " . $unid->placas .
                                                            ", Estado: " . $unid->estado .
                                                            ", Precio: " . $unid->precio_publico;
                                                    @endphp

                                                    @if($unid->correo_apartado == 1)
                                                        <button
                                                            class="btn btn-sm btn-clean btn-hover-icon-success btn-icon mail_cliente"
                                                            data-id="{{ $unid->id }}"
                                                            onclick="enviarCorreo('{{ $unid->correo_cliente }}','{{ $unid->vehiculo }}','{{ $asunto }}','{{ $unid->id }}')">
                                                            <i class="fas fa-envelope" style="color:#73ab17 !important;"></i>
                                                        </button>
                                                    @else
                                                        <button
                                                            onclick="enviarCorreo('{{ $unid->correo_cliente }}','{{ $unid->vehiculo }}','{{ $asunto }}', '{{ $unid->id }}')"
                                                            class="btn btn-sm btn-clean btn-hover-icon-success btn-icon mail_cliente"
                                                            data-id="{{ $unid->id }}">
                                                            <i class="fas fa-envelope"></i>
                                                        </button>
                                                    @endif


                                                    <button rel-path="{{ route('seminuevos.pdfseminuevo', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon modal-pdf"
                                                        title="Ver PDF" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top">
                                                        <i class="far fa-file-pdf"></i>
                                                    </button>

                                                    <a href="{{ route('seminuevos.vervehiculoapartado', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon"
                                                        title="Ver registro" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top"> <i class="flaticon-eye"></i></a>
                                                    @if (in_array("399", Session::get('permisos')))
                                                        <a href="{{ route('seminuevos.editarvehiculoapartado', $unid->id) }}"
                                                        class="btn btn-sm btn-clean btn-hover-icon-success btn-icon"
                                                        title="Editar registro" data-theme="dark" data-toggle="tooltip"
                                                        data-placement="top"><i class="flaticon-edit"></i></a>
                                                    @endif
                                                </td>
                                                <td>{{ $unid->serie }}</td>
                                                <td>{{ $unid->economico }}</td>
                                                <td>{{ $unid->vehiculo }}</td>
                                                <td>{{ $unid->modelo }}</td>
                                                <td>{{ $unid->placas }}</td>
                                                <td>{{ $unid->estado }}</td>
                                                <td>{{ $unid->contrato }}</td>
                                                <td>{{ $unid->contrato_act }}</td>
                                                {{-- <td>
                                                    @if($unid->seminuevos_venta_estatus_id == 1)
                                                    Venta Cliente
                                                    @else
                                                    Venta Publico
                                                    @endif

                                                </td> --}}
                                                <td>
                                                    @if($unid->op_apartado == 2)
                                                        <span class="label font-weight-bold monto_venta_publico label-inline"
                                                            style="width: 80px;!important">${{  number_format($unid->precio_publico, 2, '.', ',') }}</span>

                                                    @else
                                                        ${{  number_format($unid->precio_publico, 2, '.', ',') }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($unid->op_apartado == 1)
                                                        <span class="label font-weight-bold monto_venta_cliente label-inline"
                                                            style="width: 80px;!important">${{  number_format($unid->precio_cliente, 2, '.', ',') }}</span>

                                                    @else
                                                        ${{  number_format($unid->precio_cliente, 2, '.', ',') }}
                                                    @endif
                                                </td>
                                                <td>{{ $unid->fecha_apartado }}</td>

                                            </tr>
                                        @endforeach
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
                                            {{-- <th>Estatus</th> --}}
                                            <th>Precio Publico</th>
                                            <th>Precio Cliente</th>

                                        </tr>
                                    </tfoot>

                                </table>
                                <!--end: Datatable-->

                                <input type="hidden" id="datatable_i18n"
                                    value="{{ asset('/js/datatables/i18n/es-mx.json') }}">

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

    <form method="post" id="send_mail" action="{{ route('seminuevos.senmailapartado') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" id="id_email" value="">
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