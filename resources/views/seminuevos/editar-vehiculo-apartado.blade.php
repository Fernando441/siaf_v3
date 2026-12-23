@extends('layouts.app')
@push('scripts')
    <script src="{{ asset('js/seminuevos/EditarSeminuevo.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush
@section('title')
    Editar vehiculo
@endsection
@section('content')
    <style>
        .vehiculo-container {
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            font-family: inherit;
            color: #252f4a;
        }

        /* PESTAÑAS */

        .vehiculo-tabs {
            display: flex;
            gap: 32px;
            border-bottom: 1px solid #e8edf3;
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .vehiculo-tabs .tab {
            background: transparent;
            border: none;
            padding: 12px 0 16px;
            font-size: 15px;
            color: #78829d;
            cursor: pointer;
            white-space: nowrap;
            position: relative;
        }

        .vehiculo-tabs .tab.active {
            color: #699b36;
            font-weight: 600;
        }

        .vehiculo-tabs .tab.active::after {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #699b36;
            border-radius: 5px;
        }

        /* RESUMEN */

        .vehiculo-resumen {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 18px;
            margin-bottom: 30px;
            align-items: stretch;
        }

        .resumen-estatus,
        .precio-card {
            background: #f8fafc;
            border: 1px solid #edf0f5;
            border-radius: 10px;
            padding: 20px;
        }

        .section-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #78829d;
            margin-bottom: 17px;
        }

        .estatus-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 18px;
        }

        .estatus-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: #78829d;
        }

        .estatus-item i {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #d6dbe5;
        }

        .estatus-item.active {
            color: #568d2d;
            font-weight: 600;
        }

        .estatus-item.active i {
            background: #6b9e38;
        }

        /* PRECIOS */

        .precio-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 10px;
        }

        .precio-card span {
            color: #78829d;
            font-size: 13px;
            font-weight: 500;
        }

        .precio-card strong {
            color: #252f4a;
            font-size: 21px;
            font-weight: 700;
        }

        .precio-card.destacado {
            background: #f1f8ec;
            border-color: #dcebd2;
        }

        .precio-card.destacado strong {
            color: #609332;
        }

        /* INFORMACIÓN */

        .info-section {
            border: 1px solid #edf0f5;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .section-heading {
            margin-bottom: 25px;
        }

        .section-heading h3 {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 5px;
            color: #252f4a;
        }

        .section-heading p {
            margin: 0;
            font-size: 13px;
            color: #9aa3b5;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0 30px;
        }

        .info-item {
            padding: 17px 0;
            border-bottom: 1px solid #f0f2f6;
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .info-item span {
            font-size: 12px;
            color: #9099ab;
            font-weight: 500;
        }

        .info-item strong {
            font-size: 14px;
            font-weight: 600;
            color: #344054;
            overflow-wrap: anywhere;
        }

        /* DESCRIPCIÓN */

        .descripcion-section {
            background: #fbfcfe;
        }

        .descripcion-text {
            color: #596579;
            font-size: 14px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .vehiculo-resumen {
                grid-template-columns: repeat(2, 1fr);
            }

            .resumen-estatus {
                grid-column: 1 / -1;
            }

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            .vehiculo-container {
                padding: 15px;
            }

            .vehiculo-resumen,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .resumen-estatus {
                grid-column: auto;
            }

            .estatus-list {
                flex-direction: column;
            }

            .info-section {
                padding: 17px;
            }
        }

        /* LINEA DEL TIEMPO */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #263445;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
        }

        h2 {
            color: #183153;
            margin-top: 0;
        }

        .subtitulo {
            color: #7b8795;
            margin-bottom: 30px;
        }

        .progreso-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .porcentaje {
            color: #16a36a;
            font-weight: bold;
            font-size: 25px;
        }

        .barra {
            height: 10px;
            background: #e8edf2;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 55px;
        }

        .barra-avance {
            width: 60%;
            height: 100%;
            background: #16a36a;
        }

        .timeline-contenedor {
            overflow-x: auto;
            padding: 10px 5px 25px;
        }

        .timeline {
            display: flex;
            min-width: 800px;
            position: relative;
            justify-content: space-between;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 17px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e1e7ee;
        }

        .timeline::after {
            content: "";
            position: absolute;
            top: 17px;
            left: 0;
            width: var(--progreso, 0%);
            height: 3px;
            background: #16a36a;
            transition: width 0.5s ease;
        }

        .etapa {
            position: relative;
            width: 20%;
            text-align: center;
            padding: 0 10px;
            z-index: 1;
        }

        .icono {
            width: 36px;
            height: 36px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eef4;
            color: #8491a3;
            font-weight: bold;
            border: 3px solid white;
        }

        .completado .icono {
            background: #16a36a;
            color: white;
        }

        .actual .icono {
            background: #2563eb;
            color: white;
            box-shadow: 0 0 0 5px #dceafe;
        }

        .etapa h3 {
            font-size: 14px;
            line-height: 1.4;
            min-height: 40px;
            margin: 0 0 10px;
        }

        .etapa p {
            color: #8290a1;
            font-size: 12px;
            margin-top: 10px;
        }

        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .completado .estado {
            color: #15803d;
            background: #dcfce7;
        }

        .actual .estado {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .pendiente .estado {
            color: #e63c37;
            background: #edf1f5;
        }

        .vehiculo {
            background: #f5f8fc;
            padding: 18px;
            border-radius: 10px;
            margin-top: 30px;
        }

        .vehiculo strong {
            color: #183153;
        }

        @media(max-width:600px) {
            .contenedor {
                padding: 22px 15px;
            }
        }

        .texto-entre-etapas1 {
            position: absolute;
            top: 220px;
            left: 20%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: bold;
            color: #183153;
        }

        .texto-entre-etapas2 {
            position: absolute;
            top: 220px;
            left: 41%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: bold;
            color: #183153;
        }

        .texto-entre-etapas3 {
            position: absolute;
            top: 220px;
            left: 61%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: bold;
            color: #183153;
        }

        .texto-entre-etapas4 {
            position: absolute;
            top: 220px;
            left: 81%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: bold;
            color: #183153;
        }
        /* CONTENEDOR */
        .timeline-contenedor {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 20px 5px 25px;
            scrollbar-width: thin;
            scrollbar-color: #b8c4d1 #edf1f5;
        }

        /* SCROLL */
        .timeline-contenedor::-webkit-scrollbar {
            height: 6px;
        }

        .timeline-contenedor::-webkit-scrollbar-track {
            background: #edf1f5;
            border-radius: 10px;
        }

        .timeline-contenedor::-webkit-scrollbar-thumb {
            background: #b8c4d1;
            border-radius: 10px;
        }

        /* LINEA DEL TIEMPO */
        .timeline {
            display: flex;
            align-items: flex-start;
            min-width: 1000px;
            position: relative;
            padding-top: 0;
        }

        /* LINEA BASE */
        .timeline::before {
            content: "";
            position: absolute;
            top: 17px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #e1e7ee;
            z-index: 0;
        }

        /* PROGRESO */
        .timeline::after {
            content: "";
            position: absolute;
            top: 17px;
            left: 10%;
            width: calc(var(--progreso, 0%) * 0.8);
            height: 3px;
            background: #16a36a;
            transition: width .5s ease;
            z-index: 0;
        }

        /* ETAPAS */
        .etapa {
            flex: 1;
            min-width: 150px;
            text-align: center;
            padding: 0 8px;
            position: relative;
            z-index: 1;
        }

        /* ICONOS */
        .icono {
            width: 36px;
            height: 36px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eef4;
            color: #8491a3;
            font-weight: bold;
            border: 3px solid white;
        }

        .completado .icono {
            background: #16a36a;
            color: white;
        }

        .actual .icono {
            background: #2563eb;
            color: white;
            box-shadow: 0 0 0 5px #dceafe;
        }

        /* TITULOS */
        .etapa h3 {
            font-size: 14px;
            line-height: 1.4;
            min-height: 40px;
            margin: 0 0 10px;
        }

        /* FECHAS */
        .etapa p {
            color: #8290a1;
            font-size: 12px;
            margin-top: 10px;
        }

        /* ESTADOS */
        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .completado .estado {
            color: #15803d;
            background: #dcfce7;
        }

        .actual .estado {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .pendiente .estado {
            color: #e63c37;
            background: #edf1f5;
        }

        /* DIAS ENTRE ETAPAS */
        .separador-etapa {
            flex: 0 0 50px;
            margin-top: 65px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #183153;
            background: #f1f5f9;
            padding: 6px 3px;
            border-radius: 12px;
            white-space: nowrap;
        }

        /* TABLET */
        @media (max-width: 991px) {
            .timeline {
                min-width: 950px;
            }
        }

        /* MOVIL */
        @media (max-width: 600px) {
            .timeline-contenedor {
                padding: 15px 5px 20px;
            }

            .timeline {
                min-width: 950px;
            }

            .etapa {
                min-width: 150px;
            }

            .etapa h3 {
                font-size: 13px;
            }

            .separador-etapa {
                flex-basis: 45px;
                font-size: 10px;
            }
        }
    </style>
    <!-- FUNCION PARA BARRA DE PROGRESO EN LINEA DEL TIEMPO -->
    @php
        $totalEtapas = 5;
        $etapasCompletadas = 0;

        // 1. Publicación del vehículo
        if (!is_null($unidad->created_at)) {
            $etapasCompletadas++;
        }

        // 2. Vehículo apartado
        if ($unidad->seminuevos_venta_estatus_id == 3) {
            $etapasCompletadas++;
        }

        // 3. Contacto con el cliente
        if (!is_null($unidad->correo_apartado)) {
            $etapasCompletadas++;
        }

        // 4. Pago realizado
        if (!is_null($unidad->fecha_pago)) {
            $etapasCompletadas++;
        }

        // 5. Finaliza la venta
        if (!is_null($unidad->estatus_pago)) {
            $etapasCompletadas++;
        }

        $porcentaje = ($etapasCompletadas / $totalEtapas) * 100;
    @endphp
    <!--begin::Card-->
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <h3 class="card-title">Editar vehiculo</h3>
                </div>
                <!--begin::Form-->
                <input type="hidden" id="documentoEliminarPath" value="{{ route('seminuevos.deleteevidenciasem') }}">
                <input type="hidden" id="documentoEliminarFotografiaPath"
                    value="{{ route('seminuevos.deletefotoseminuevo') }}">

                <form class="form" action="{{ route('seminuevos.editvehiculoapartado') }}" method="post" id="frmCliente"
                    enctype="multipart/form-data">
                    @csrf
                    <input type='hidden' id='tipoArchivo' value='{{ $cadenaTipoDocumento }}'>
                    <input type="hidden" name="id_unidad" id="id_unidad" value="{{ $unidad->id }}">
                    <input type="hidden" name="op_apartado" value="{{ $unidad->op_apartado }}">
                    <div class="card-body">
                        <!--begin::tabs-->
                        <ul class="nav nav-tabs nav-tabs-line">
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_1">Información del vehiculo</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_3">Datos comprador</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_2">Evidencias</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_4">Fotografias</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_5">Seguimineto</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-5" id="myTabContent">
                            <div class="tab-pane fade mt-10" id="kt_tab_pane_1" role="tabpanel"
                                aria-labelledby="kt_tab_pane_2">
                                <div class="form-group row">
                                </div>
                                <div class="vehiculo-container">
                                    <!-- RESUMEN -->
                                    <div class="vehiculo-resumen">

                                        <div class="resumen-estatus">
                                            <span class="section-label">Estatus del vehículo</span>

                                            <div class="estatus-list">
                                                <span
                                                    class="estatus-item  @if($unidad->seminuevos_venta_estatus_id == 1) active @endif">
                                                    <i></i> Pendiente
                                                </span>

                                                <span
                                                    class="estatus-item @if($unidad->seminuevos_venta_estatus_id == 2) active @endif">
                                                    <i></i> Disponible a venta
                                                </span>

                                                <span
                                                    class="estatus-item @if($unidad->seminuevos_venta_estatus_id == 3) active @endif">
                                                    <i></i> Apartado
                                                </span>

                                                <span
                                                    class="estatus-item @if($unidad->seminuevos_venta_estatus_id == 4) active @endif">
                                                    <i></i> Vendido
                                                </span>

                                            </div>

                                        </div>

                                        <!-- <div
                                                                                                                class="precio-card @if($unidad->seminuevos_venta_estatus_id == 2) destacado @endif">
                                                                                                                <span>Precio público</span>
                                                                                                                <strong>${{ number_format($unidad->precio_publico, 2) }}</strong>
                                                                                                            </div>

                                                                                                            <div
                                                                                                                class="precio-card  @if($unidad->seminuevos_venta_estatus_id == 1) destacado @endif">
                                                                                                                <span>Precio cliente</span>
                                                                                                                <strong>${{ number_format($unidad->precio_cliente, 2) }}</strong>
                                                                                                            </div> -->

                                    </div>

                                    <!-- INFORMACIÓN GENERAL -->
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="info-section">

                                                <div class="info-grid">

                                                    <div class="info-item">
                                                        <span>Contrato</span>
                                                        <strong>{{ $unidad->contrato }}</strong>
                                                        <input type="hidden" name="contrato" value="{{ $unidad->contrato }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Contrato actual</span>
                                                        <strong>{{ $unidad->contrato_act }}</strong>
                                                        <input type="hidden" name="contrato_act" value="{{ $unidad->contrato_act }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Económico</span>
                                                        <strong>{{ $unidad->economico }}</strong>
                                                        <input type="hidden" name="economico" value="{{ $unidad->economico }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Serie / VIN</span>
                                                        <strong>{{ $unidad->serie }}</strong>
                                                        <input type="hidden" name="serie" value="{{ $unidad->serie }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Vehículo</span>
                                                        <strong>{{ $unidad->vehiculo }}</strong>
                                                        <input type="hidden" name="vehiculo" value="{{ $unidad->vehiculo }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Modelo</span>
                                                        <strong>{{ $unidad->modelo }}</strong>
                                                        <input type="hidden" name="modelo" value="{{ $unidad->modelo }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Placas</span>
                                                        <strong>{{ $unidad->placas }}</strong>
                                                        <input type="hidden" name="modelo" value="{{ $unidad->modelo }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Estado</span>
                                                        <strong>{{ $unidad->estado }}</strong>
                                                        <input type="hidden" name="placas" value="{{ $unidad->placas }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Transmisión</span>
                                                        <strong>{{ $unidad->transmision }}</strong>
                                                        <input type="hidden" name="transmision" value="{{ $unidad->transmision }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Kilometraje</span>
                                                        <strong>{{ $unidad->kilometraje }}</strong>
                                                        <input type="hidden" name="kilometraje" value="{{ $unidad->kilometraje }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Color</span>
                                                        <strong>{{ $unidad->color }}</strong>
                                                        <input type="hidden" name="color" value="{{ $unidad->color }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Pasajeros</span>
                                                        <strong>{{ $unidad->pasajeros }}</strong>
                                                        <input type="hidden" name="pasajeros" value="{{ $unidad->pasajeros }}">
                                                    </div>

                                                    <div class="info-item">
                                                        <span>Puertas</span>
                                                        <strong>{{ $unidad->puertas }}</strong>
                                                        <input type="hidden" name="puertas" value="{{ $unidad->puertas }}">
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <img src="{{ asset('img/seminuevos/asian.png') }}" style="width: 100%">
                                        </div>
                                    </div>

                                    <!-- DESCRIPCIÓN -->
                                    <div class="info-section descripcion-section">
                                        <div class="section-heading">
                                            <div>
                                                <h3>Descripción</h3>
                                                <p>Información adicional del vehículo</p>
                                            </div>
                                        </div>

                                        <p class="descripcion-text">
                                            {{ $unidad->descripcion }}
                                        </p>
                                    </div>

                                </div>

                            </div>
                            <div class="tab-pane fade mt-10" id="kt_tab_pane_2" role="tabpanel"
                                aria-labelledby="kt_tab_pane_2">
                                <table class="table table-hover mb-6 table-responsive-sm" id="tblDocumentos">
                                    <thead>
                                        <tr>
                                            <th scope="col">Documento</th>
                                            <th scope="col">Tipo de Documento</th>
                                            <th scope="col">Comentario</th>
                                            <th scope="col">Usuario</th>
                                            <th scope="col">Opción</th>
                                        </tr>
                                    </thead>
                                    <tbody id='tbodyDocumentos'>
                                        @foreach($documentos_pago as $documento)
                                            <tr id="trDocumento{{ $documento->id }}">
                                                <td><a href="{{ route('archivo.evidenciapagoseminuevos', ['id' => $documento->id]) }}"
                                                        class="link-primary" target="_blank">
                                                        {{ $documento->seminuevosTipoPago->tipo_evidencia }} </a></td>
                                                <td>{{ $documento->seminuevosTipoPago->tipo_evidencia }}</td>
                                                <td>{{ $documento->monto }}</td>
                                                <td>{{ $documento->userCreated->name }}</td>
                                                <td>
                                                    @if(auth()->user()->id == $documento->iduserCreated)
                                                        <a href='#'
                                                            class='btn btn-sm btn-clean btn-hover-icon-success btn-icon hrefEliminarDocumento'
                                                            data-id='{{ $documento->id }}'
                                                            data-documento='{{ $documento->documento }}' data-toggle='tooltip'
                                                            data-theme='dark' title='Eliminar'>
                                                            <i class='flaticon-delete'></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="row form-group">
                                    <div class="col-lg-12">
                                        <a href="#"
                                            class="btn btn-icon btn-outline-success btn-circle btn-sm mr-2 hrefAgregarOtro"
                                            data-toggle="tooltip" data-theme="dark" title="Agregar archivo">
                                            <i class="flaticon2-plus"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane fade show active mt-10" id="kt_tab_pane_3" role="tabpanel"
                                aria-labelledby="kt_tab_pane_3">
                                <div class="row form-group">
                                    <div class="col-lg-6">
                                        <label>Estatus</label>
                                        <div class="radio-inline">

                                            @foreach ($estatus as $est)
                                                <label class="radio">
                                                    <input type="radio" @checked($unidad->seminuevos_venta_estatus_id == $est->id)
                                                        name="seminuevos_venta_estatus_id" value="{{ $est->id }}" required />
                                                    <span></span>
                                                    {{ $est->nombre_estatus }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label>Precio publico</label>
                                                <input type="number" name="precio_publico" id="precio_publico"
                                                    class="form-control specialCharts" value="{{ $unidad->precio_publico }}"
                                                    onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                            </div>
                                            <div class="col-lg-6">
                                                <label>Precio cliente</label>
                                                <input type="number" name="precio_cliente" id="precio_cliente"
                                                    class="form-control specialCharts" value="{{ $unidad->precio_cliente }}"
                                                    onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label>Nombre cliente</label>
                                        <div class="input-group">
                                            <input type="text" name="nombre_cliente" id="nombre_cliente"
                                                class="form-control specialCharts" value="{{ $unidad->nombre_cliente }}"
                                                onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Correo cliente</label>
                                        <div class="input-group">
                                            <input type="text" name="correo_cliente" id="correo_cliente"
                                                class="form-control specialCharts" value="{{ $unidad->correo_cliente }}"
                                                onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Telefono cliente</label>
                                        <div class="input-group">
                                            <input type="text" name="telefono_cliente" id="telefono_cliente"
                                                class="form-control specialCharts" value="{{ $unidad->telefono_cliente }}"
                                                onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label>Fecha apartado</label>
                                        <div class="input-group">
                                            <input type="datetime-local" name="fecha_apartado" id="fecha_apartado"
                                                class="form-control specialCharts" value="{{ $unidad->fecha_apartado }}"
                                                onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Fecha pago</label>
                                        <div class="input-group">
                                            <input type="datetime-local" name="fecha_pago" id="fecha_pago"
                                                class="form-control specialCharts" value="{{ $unidad->fecha_pago }}"
                                                onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()" />
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label style="font-size: 22px; color: red;">Carga Masiva</label>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade mt-10" id="kt_tab_pane_4" role="tabpanel"
                                aria-labelledby="kt_tab_pane_4">
                                <table class="table table-hover mb-6 table-responsive-sm" id="tblDocumentosF">
                                    <thead>
                                        <tr>
                                            <th scope="col">Fotografía</th>
                                            <th scope="col">Opción</th>
                                        </tr>
                                    </thead>
                                    <tbody id='tbodyDocumentosF'>
                                        @foreach($fotografias as $documento)
                                            <tr id="trFotografia{{ $documento->id }}">
                                                <td><a href="{{ route('archivo.fotografiaseminuevos', ['id' => $documento->id]) }}"
                                                        class="link-primary" target="_blank"> {{ $documento->fotografia }} </a>
                                                </td>
                                                <td>
                                                    <a href='#'
                                                        class='btn btn-sm btn-clean btn-hover-icon-success btn-icon hrefEliminarFotografia'
                                                        data-id='{{ $documento->id }}'
                                                        data-documento='{{ $documento->fotografia }}' data-toggle='tooltip'
                                                        data-theme='dark' title='Eliminar'>
                                                        <i class='flaticon-delete'></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="row form-group">
                                    <div class="col-lg-12">
                                        <a href="#"
                                            class="btn btn-icon btn-outline-success btn-circle btn-sm mr-2 hrefAgregarOtroF"
                                            data-toggle="tooltip" data-theme="dark" title="Agregar archivo">
                                            <i class="flaticon2-plus"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                            <!-- LINEA DEL TIEMPO -->
                            <div class="tab-pane fade mt-10" id="kt_tab_pane_5" role="tabpanel"
                                aria-labelledby="kt_tab_pane_5">

                                <h2>Seguimiento de venta</h2>

                                <div class="timeline-contenedor">
                                    <div class="timeline" style="--progreso: {{ $porcentaje }}%;">

                                        <!-- Publicación -->
                                        <div class="etapa {{ !is_null($unidad->created_at) ? 'completado' : 'pendiente' }}">
                                            <div class="icono">✓</div>
                                            <h3>Publicación del vehículo</h3>

                                            @if (!is_null($unidad->created_at))
                                                <span class="estado">Completado</span>
                                                <p>{{ $unidad->created_at }}</p>
                                            @else
                                                <span class="estado">Pendiente</span>
                                            @endif
                                        </div>

                                        <div class="separador-etapa">
                                            {{ $unidad->created_at && $unidad->fecha_apartado ? \Carbon\Carbon::parse($unidad->created_at)->diffInDays(\Carbon\Carbon::parse($unidad->fecha_apartado)): 0}} días
                                        </div>

                                        <!-- Apartado -->
                                        <div
                                            class="etapa {{ in_array($unidad->seminuevos_venta_estatus_id, [3, 4]) ? 'completado' : 'pendiente' }}">
                                            <div class="icono">✓</div>
                                            <h3>Vehículo apartado</h3>

                                            @if (in_array($unidad->seminuevos_venta_estatus_id, [3, 4]))
                                                <span class="estado">Completado</span>
                                                <p>{{ $unidad->fecha_apartado }}</p>
                                            @else
                                                <span class="estado">Pendiente</span>
                                            @endif
                                        </div>

                                        <div class="separador-etapa">
                                            {{ $unidad->fecha_apartado && $unidad->fecha_correo_apartado ? \Carbon\Carbon::parse($unidad->fecha_apartado)->diffInDays(\Carbon\Carbon::parse($unidad->fecha_correo_apartado)) : 0}} días
                                        </div>

                                        <!-- Contacto -->
                                        <div
                                            class="etapa {{ !is_null($unidad->correo_apartado) ? 'completado' : 'pendiente' }}">
                                            <div class="icono">✓</div>
                                            <h3>Contacto con el cliente</h3>

                                            @if (!is_null($unidad->correo_apartado))
                                                <span class="estado">Completado</span>
                                                <p>{{ $unidad->fecha_correo_apartado }}</p>
                                            @else
                                                <span class="estado">Pendiente</span>
                                            @endif
                                        </div>

                                        <div class="separador-etapa">
                                            {{ $unidad->fecha_correo_apartado && $unidad->fecha_pago ? \Carbon\Carbon::parse($unidad->fecha_correo_apartado)->diffInDays(\Carbon\Carbon::parse($unidad->fecha_pago)) : 0 }} días
                                        </div>

                                        <!-- Pago -->
                                        <div class="etapa {{ !is_null($unidad->fecha_pago) ? 'completado' : 'pendiente' }}">
                                            <div class="icono">✓</div>
                                            <h3>Pago realizado</h3>

                                            @if (!is_null($unidad->fecha_pago))
                                                <span class="estado">Completado</span>
                                                <p>{{ $unidad->fecha_pago }}</p>
                                            @else
                                                <span class="estado">Pendiente</span>
                                            @endif
                                        </div>

                                        <div class="separador-etapa">
                                            @if(is_null($unidad->estatus_pago) || $unidad->estatus_pago == 0)
                                                0 días
                                            @else
                                                {{ \Carbon\Carbon::parse($unidad->fecha_pago)->diffInDays(\Carbon\Carbon::parse($unidad->updated_at)) }}
                                                días
                                            @endif
                                        </div>

                                        <!-- Finaliza -->
                                        <div
                                            class="etapa {{ (!is_null($unidad->estatus_pago) && $unidad->estatus_pago != 0) ? 'completado' : 'pendiente' }}">
                                            <div class="icono">✓</div>
                                            <h3>Finaliza la venta</h3>

                                            @if (!is_null($unidad->estatus_pago) && $unidad->estatus_pago != 0)
                                                <span class="estado">Completado</span>
                                                <p>{{ $unidad->updated_at }}</p>
                                            @else
                                                <span class="estado">Pendiente</span>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <!--end::tabs-->

                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-lg-6">
                                <button type="button" id="btnGuardar" class="btn btn-success"><i
                                        class="la la-plus"></i>Guardar</button>
                                <a href="{{ route('seminuevos.vehiculosapartados') }}" class="btn btn-secondary"><i
                                        class="la la-arrow-left"></i>Regresar</a>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Card-->


@endsection