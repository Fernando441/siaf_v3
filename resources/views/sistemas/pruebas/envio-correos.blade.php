@extends('layouts.app')
@push('scripts')
{{-- <script src="{{ asset('js/Usuarios.js') }}"></script> --}}
<script src="{{ asset('js/sistemas/PruebasSistemas.js') }}"></script>
@endpush
@section('title')
  Inventario de usuarios inactivos
@endsection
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
                                <h3 class="card-label">Inventario de usuarios inactivos</h3>
                            </div>
                            <div class="card-toolbar">

                                <!--begin::Button-->
{{--                                 <a href="{{ route('user.catalogousuarios') }}" class="btn btn-light-primary font-weight-bolder mr-3 ml-3">
                                    <i class="la la-arrow-left"></i> Regresar</a> --}}
                                <!--end::Button-->

                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin: Datatable-->
                            <table class="table table-hover table-checkable" id="kdatatable_user_inactivo">
                                <thead>
                                <tr>
                                  <th>No.</th>
                                  <th>Nombre</th>
                                  <th>RFC</th>
                                  <th>Teléfono</th>
                                  <th>Email</th>
                                  <th>Rol</th>
                                  <th class="text-center">Opciones</th>
                                </tr>
                                </thead>

                                <tbody>
                                  @foreach($usuarios as $unid)
                                    <tr>
                                      <td>{{ $unid->id }}</td>
                                      <td>{{ $unid->name }}</td>
                                      <td>{{ $unid->rfc }}</td>
                                      <td>{{ $unid->telefono }}</td>
                                      <td>{{ $unid->email }}</td>
                                      <td>{{ $unid->name_role }}</td>
                                      <td class="text-center">
                                        <button type="button" data-id="{{ $unid->id }}" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon btnEnviarCorreo">
                                            <i class="flaticon-mail"></i>
                                        </button>
                                      </td>
                                    </tr>
                                  @endforeach
                                </tbody>

                                <tfoot>
                                <tr>
                                  <th>No.</th>
                                  <th>Nombre</th>
                                  <th>RFC</th>
                                  <th>Telefono</th>
                                  <th>Email</th>
                                  <th>Rol</th>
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

  <input type="hidden" id="datatable_i18n" value="{{ asset('/js/datatables/i18n/es-mx.json') }}">
  <form method="post" id="user_act_form" action="{{ route('user.activarusuario') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id_user_act" value="">
  </form>


    <form method="post" id="send_mail" action="{{ route('sistemas.senmail') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" id="id_email" value="">
    </form> 

@endsection