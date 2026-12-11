@extends('layouts.app')

@section('title')
    Inventario contacto
@endsection

@push('scripts')
    <script src="{{ asset('js/seminuevos/CatalogoSeminuevos.js') }}"></script>
@endpush

@section('content')
    <div class="d-flex flex-row">

        <div class="flex-row-fluid">
            <div class="d-flex flex-column flex-grow-1">

                <div class="row">
                    <div class="col-xl-12">

                        <div class="card card-custom">

                            {{-- Encabezado --}}
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="flaticon2-file text-primary"></i>
                                    </span>
                                    <h3 class="card-label">
                                        Inventario de contacto
                                    </h3>
                                </div>

                                <div class="card-toolbar">
                                    <input type="hidden" id="op_busqueda" value="1">
                                </div>
                            </div>

                            {{-- Pestañas --}}
                            <div class="card-header card-header-tabs-line">
                                <ul class="nav nav-tabs nav-tabs-line">

                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_1">
                                            Contactos Pendientes
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_2">
                                            Contactos Vistos
                                        </a>
                                    </li>

                                </ul>
                            </div>

                            {{-- Contenido de las pestañas --}}
                            <div class="tab-content">

                                {{-- CONTACTOS PENDIENTES --}}
                                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">

                                    <div class="card-body">

                                        <table class="table table-hover table-checkable"
                                            id="kdatatable_contactos_pendientes">

                                            <thead>
                                                <tr>
                                                    <th>Opción</th>
                                                    <th>Nombre completo</th>
                                                    <th>Correo electrónico</th>
                                                    <th>Teléfono</th>
                                                    <th>Mensaje</th>
                                                    <th>Fecha del mensaje</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($contacto as $unid)
                                                    <tr>
                                                        <td>
                                                            <a href="mailto:{{ $unid->correo_electronico }}?subject={{ rawurlencode($unid->mensaje) }}&body={{ rawurlencode($unid->mensaje) }}"
                                                                class="btn btn-primary">
                                                                <i class="fas fa-envelope"></i>
                                                                Enviar correo
                                                            </a>
                                                        </td>

                                                        <td>{{ $unid->nombre_completo }}</td>
                                                        <td>{{ $unid->correo_electronico }}</td>
                                                        <td>{{ $unid->telefono }}</td>
                                                        <td>{{ $unid->mensaje }}</td>
                                                        <td>{{ $unid->created_at }}</td>
                                                        <td>
                                                            <a href=""
                                                                class="btn btn-primary">
                                                                <i class="obtener_registro"></i>
                                                                Marcar Leido
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Opción</th>
                                                    <th>Nombre completo</th>
                                                    <th>Correo electrónico</th>
                                                    <th>Teléfono</th>
                                                    <th>Mensaje</th>
                                                    <th>Fecha del mensaje</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </tfoot>

                                        </table>

                                        <input type="hidden" id="datatable_i18n"
                                            value="{{ asset('/js/datatables/i18n/es-mx.json') }}">

                                    </div>
                                </div>

                                {{-- CONTACTOS VISTOS --}}
                                <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">

                                    <div class="card-body">

                                        <table class="table table-hover table-checkable" id="kdatatable_contactos_vistos">

                                            <thead>
                                                <tr>
                                                    <th>Nombre completo</th>
                                                    <th>Correo electrónico</th>
                                                    <th>Teléfono</th>
                                                    <th>Mensaje</th>
                                                    <th>Fecha del mensaje</th>
                                                    <th>Fecha visto</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($contactoVisto as $visto)
                                                    <tr>
                                                        <td>{{ $visto->nombre_completo }}</td>
                                                        <td>{{ $visto->correo_electronico }}</td>
                                                        <td>{{ $visto->telefono }}</td>
                                                        <td>{{ $visto->mensaje }}</td>
                                                        <td>{{ $visto->created_at }}</td>
                                                        <td>{{ $visto->fecha_leido }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Opción</th>
                                                    <th>Nombre completo</th>
                                                    <th>Correo electrónico</th>
                                                    <th>Teléfono</th>
                                                    <th>Mensaje</th>
                                                    <th>Fecha del mensaje</th>
                                                </tr>
                                            </tfoot>

                                        </table>

                                        <input type="hidden" id="datatable_i18n"
                                            value="{{ asset('/js/datatables/i18n/es-mx.json') }}">

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection