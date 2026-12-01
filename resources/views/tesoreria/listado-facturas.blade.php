@extends('layouts.app')
@section('title')
    Listado de facturas
@endsection
@push('scripts')
    <script src="{{ asset('js/tesoreria/ListadoFacturas.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <h3 class="card-title"><i class="flaticon2-file mr-4 text-primary"></i> Listado de facturas Vo.Bo.</h3>
                    <div class="card-toolbar">

                        <input type="hidden" id="op_busqueda" value="1">
                        <div class="dropdown dropdown-inline mr-2">

                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                <ul class="navi flex-column navi-hover py-2">

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>


                <input type="hidden" id="obtenerFoliosUrl" value="{{ route('tesoreria.obtener-folios') }}">
                <form action="{{ route('requisiciones.guardarrequisicion') }}" method="post" id="submit_requisicion"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <div class="collapse" id="collapseExample">
                            <div class="card card-body">

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-hover" id="tablaFacturasVoBo">
                                    <thead style="text-align:center;">
                                        <tr>
                                            <th>Folios</th>
                                        </tr>
                                    </thead>

                                    <tbody style="text-align:center;">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="datatable_i18n" value="{{ asset('/js/datatables/i18n/es-mx.json') }}">
                    <input type="hidden" id="requisicionesurl" value="{{ route('finanzas.requisiciondatatable') }}">
                </form>
                <!--end::Form-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Card-->

@endsection