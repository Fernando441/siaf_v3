@extends('layouts.app')

@section('title')
    Inventario contacto
@endsection

@push('scripts')
  <script src="{{ asset('js/seminuevos/CatalogoSeminuevos.js') }}"></script>
@endpush

@section('content')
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
                                <h3 class="card-label">Inventario de contacto</h3>
                            </div>
                            <div class="card-toolbar">
                                <input type="hidden" id="op_busqueda" value="1">
                                  
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <table class="table table-hover table-checkable" id="kdatatable_vehiculos_disponibles">
                                <thead>
                                <tr>
                                    <th>Opcion</th>
                                    <th>Nombre completo</th>
                                    <th>Correo electrónico</th>
                                    <th>Teléfono</th>
                                    <th>Mensaje</th>
                                    <th>Fecha del mensaje</th>
                                    {{-- <th>Estatus</th> --}}
                                </tr>
                                </thead>

                                <tbody>
                                    @foreach($contacto as $unid)
                                        <tr>
                                            <td>
{{--                                                 <a href="mailto:{{ $unid->correo_electronico }}?subject={{ urlencode($unid->mensaje) }}&body={{ urlencode($unid->mensaje ) }}"
                                                   class="btn btn-primary">
                                                    <i class="fas fa-envelope"></i>
                                                    Enviar correo
                                                </a>
 --}}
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

{{--                                             <td class="text-center">
                                                <a href="{{ route('seminuevos.vervehiculovendido', $unid->id) }}" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Ver registro" data-theme="dark" data-toggle="tooltip" data-placement="top"> <i class="flaticon-eye"></i></a>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                <tr>
                                    <th>Nombre completo</th>
                                    <th>Correo electrónico</th>
                                    <th>Teléfono</th>
                                    <th>Mensaje</th>
                                    <th>Fecha del mensaje</th>
                                    {{-- <th>Estatus</th> --}}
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

@endsection