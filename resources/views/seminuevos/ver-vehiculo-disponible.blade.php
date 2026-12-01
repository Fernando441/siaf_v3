@extends('layouts.app')
@push('scripts')
	<script src="{{ asset('js/seminuevos/EditarSeminuevo.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush
@section('title')
    Ver vehiculo
@endsection
@section('content')
<!--begin::Card-->
<div class="row">
    <div class="col-lg-12">
        <!--begin::Card-->
        <div class="card card-custom gutter-b">
            <div class="card-header">
                <h3 class="card-title">Ver vehiculo</h3>
            </div>
            <!--begin::Form-->
            <input type="hidden" id="documentoEliminarPath" value="{{ route('seminuevos.deleteevidenciasem') }}">
            <input type="hidden" id="documentoEliminarFotografiaPath" value="{{ route('seminuevos.deletefotoseminuevo') }}">
            
            <form class="form" action="{{ route('seminuevos.editvehiculo') }}" method="post" id="frmCliente" enctype="multipart/form-data">
                @csrf
                <input type='hidden' id='tipoArchivo' value='{{ $cadenaTipoDocumento }}'>
                <input type="hidden" name="id_unidad" id="id_unidad" value="{{ $unidad->id }}">
                <div class="card-body">
                    <!--begin::tabs-->
                    <ul class="nav nav-tabs nav-tabs-line">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_1">Información del vehiculo</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_3">Datos comprador</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_2">Evidencia pago</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_4">Fotografias</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-5" id="myTabContent">
                        <div class="tab-pane fade show active mt-10" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label>Estatus</label>
                                    <div class="radio-inline">

                                        @foreach ($estatus as $est)
                                            <label class="radio">
                                                <input type="radio" @checked($unidad->seminuevos_venta_estatus_id == $est->id) name="seminuevos_venta_estatus_id"
                                                    value="{{ $est->id }}" disabled />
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
                                            <p>${{ $unidad->precio_publico }}</p>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Precio cliente</label>
                                            <p>${{ $unidad->precio_cliente }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label>Contrato</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->contrato }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label>Contrato Act.</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->contrato_act }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Economico</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->economico }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Serie</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->serie }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Vehiculo</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->vehiculo }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Modelo</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->modelo }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Placas</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->placas }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Estado</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->estado }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Transmision</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->transmision }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Kilometraje</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->kilometraje }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Color</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->color }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Pasajeros</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->pasajeros }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Puertas</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->puertas }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label>Descripcion</label>
                                <p>{{ $unidad->descripcion }}</p>
                            </div>

                        </div>
                        <div class="tab-pane fade mt-10" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            <table class="table table-hover mb-6 table-responsive-sm" id="tblDocumentos">
                                <thead>
                                <tr>
                                    <th scope="col">Documento</th>
                                    <th scope="col">Tipo de Documento</th>
                                    <th scope="col">Monto</th>
                                </tr>
                                </thead>
                                <tbody id='tbodyDocumentos'>
                                    @foreach($documentos_pago as $documento)
                                        <tr id="trDocumento{{ $documento->id }}">
                                            <td><a href="{{ route('archivo.evidenciapagoseminuevos', ['id'=>$documento->id]) }}" class="link-primary" target="_blank"> {{ $documento->seminuevosTipoPago->tipo_evidencia }} </a></td>
                                            <td>{{ $documento->seminuevosTipoPago->tipo_evidencia }}</td>
                                            <td>${{ $documento->monto }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade mt-10" id="kt_tab_pane_3" role="tabpanel" aria-labelledby="kt_tab_pane_3">
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Nombre cliente</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->nombre_cliente }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Correo cliente</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->correo_cliente }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Telefono cliente</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->telefono_cliente }}</p>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Fecha apartado</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->nombre_cliente }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Fecha pago</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->correo_cliente }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade mt-10" id="kt_tab_pane_4" role="tabpanel" aria-labelledby="kt_tab_pane_4">
                            <table class="table table-hover mb-6 table-responsive-sm" id="tblDocumentosF">
                                <thead>
                                <tr>
                                    <th scope="col">Fotografía</th>
                                </tr>
                                </thead>
                                <tbody id='tbodyDocumentosF'>
                                    @foreach($fotografias as $documento)
                                        <tr id="trFotografia{{ $documento->id }}">
                                            <td><a href="{{ route('archivo.fotografiaseminuevos', ['id'=>$documento->id]) }}" class="link-primary" target="_blank"> {{ $documento->fotografia }} </a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <!--end::tabs-->

                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-lg-6">
                            {{-- <button type="button"  id="btnGuardar" class="btn btn-success"><i class="la la-plus"></i>Guardar</button> --}}
                            <a href="{{ route('seminuevos.vehiculosdisponibles') }}"  class="btn btn-secondary"><i class="la la-arrow-left"></i>Regresar</a>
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
