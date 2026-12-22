@extends('layouts.app')
@section('title')
    Listado de facturas
@endsection
@push('scripts')
    <!-- <script src="{{ asset('js/tesoreria/ListadoFacturas.js') }}"></script> -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <h3 class="card-title"><i class="flaticon2-file mr-4 text-primary"></i> Listado de facturas Vo.Bo.</h3>
                    <div class="card-toolbar">
                        <div class="card-header">
                            <div class="card-toolbar">
                                <a href="{{ route('tesoreria.procesafacturasvobo') }}" class="btn btn-success">
                                    <i class=""></i>
                                    Procesar
                                </a>

                                <!--begin::Dropdown-->
                                <div class="dropdown dropdown-inline mr-2">

                                    <!--begin::Dropdown Menu-->
                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                        <!--begin::Navigation-->
                                        <ul class="navi flex-column navi-hover py-2">
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="op_busqueda" value="1">
                        <div class="dropdown dropdown-inline mr-2">

                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                <ul class="navi flex-column navi-hover py-2">
                                    z
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ESTADISTICAS -->
                <div class="row dashboard-stats">
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card stat-blue">
                            <div class="stat-content">
                                <div class="stat-value">
                                    {{count($folios)}}
                                </div>
                                <div class="stat-label">
                                    Total de Folios
                                </div>
                            </div>

                            <div class="stat-icon">
                                <i class="fas fa-car"></i>
                            </div>
                        </div>
                    </div>

                    <!-- TICKETS FINALIZADOS -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card stat-cyan">
                            <div class="stat-content">
                                <div class="stat-value">
                                    ${{ number_format($totalImporte, 2) }}
                                </div>
                                <div class="stat-label">
                                    Importe Total
                                </div>
                            </div>

                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>

                    <!-- TICKETS PENDIENTES -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card stat-gold">
                            <div class="stat-content">
                                <div class="stat-value">

                                </div>
                                <div class="stat-label">
                                    Tickets Pendientes
                                </div>
                            </div>

                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>

                    <!-- PORCENTAJE FINALIZADO -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card stat-red">
                            <div class="stat-content">
                                <div class="stat-value">

                                </div>
                                <div class="stat-label">
                                    Tickets finalizados al
                                </div>
                            </div>

                            <div class="stat-icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIN ESTADISTICAS -->

                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-hover" id="tablaFacturasVoBo">
                            <thead style="text-align:center;">
                                <tr>
                                    <th>Folios</th>
                                </tr>
                            </thead>
                            <tbody style="text-align:center;">
                                @foreach ($folios as $folio)
                                    <tr>
                                        <td>{{$folio->id_mttoSol}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end::Form-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Card-->

@endsection