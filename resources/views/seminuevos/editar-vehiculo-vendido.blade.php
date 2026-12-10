@extends('layouts.app')
@push('scripts')
	<script src="{{ asset('js/seminuevos/EditarSeminuevo.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
@endpush
@section('title')
    Editar vehiculo
@endsection
@section('content')
<!--begin::Card-->
<div class="row">
    <div class="col-lg-12">
        <!--begin::Card-->
        <div class="card card-custom gutter-b">
            <div class="card-header">
                <h3 class="card-title">Editar vehiculo</h3>
                <div className="card-toolbar">
                    <button type="button" id="end_process" class="btn btn-success mt-2">
                        Terminar Proceso
                    </button>
                </div>
            </div>
            <!--begin::Form-->
            <input type="hidden" id="documentoEliminarPath" value="{{ route('seminuevos.deleteevidenciasem') }}">
            <input type="hidden" id="documentoEliminarFotografiaPath" value="{{ route('seminuevos.deletefotoseminuevo') }}">
            
            <form class="form" action="{{ route('seminuevos.editvehiculovendido') }}" method="post" id="frmCliente" enctype="multipart/form-data">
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
                    </ul>
                    <div class="tab-content mt-5" id="myTabContent">
                        <div class="tab-pane fade mt-10" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            <div class="form-group row">


                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label>Contrato</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->contrato }}</p>
                                        <input type="hidden" name="contrato" id="contrato" class="form-control specialCharts" value="{{ $unidad->contrato }}" required onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label>Contrato Act.</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->contrato_act }}</p>
                                        <input type="hidden" name="contrato_act" id="contrato_act"  class="form-control specialCharts" value="{{ $unidad->contrato_act }}" required onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Economico</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->economico }}</p>
                                        <input type="hidden" name="economico" id="economico"  class="form-control specialCharts" value="{{ $unidad->economico }}" required onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Serie</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->serie }}</p>
                                        <input type="hidden" name="serie" id="serie" class="form-control specialCharts" value="{{ $unidad->serie }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Vehiculo</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->vehiculo }}</p>
                                        <input type="hidden" name="vehiculo" id="vehiculo"  class="form-control specialCharts" value="{{ $unidad->vehiculo }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Modelo</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->modelo }}</p>
                                        <input type="hidden" name="modelo" id="modelo" class="form-control specialCharts" value="{{ $unidad->modelo }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Placas</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->placas }}</p>
                                        <input type="hidden" name="placas" id="placas" class="form-control specialCharts" value="{{ $unidad->placas }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Estado</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->estado }}</p>
                                        <input type="hidden" name="estado" id="estado" class="form-control specialCharts" value="{{ $unidad->estado }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Transmision</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->transmision }}</p>
                                        <input type="hidden" name="transmision" id="transmision" class="form-control specialCharts" value="{{ $unidad->transmision }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Kilometraje</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->kilometraje }}</p>
                                        <input type="hidden" name="kilometraje" id="kilometraje" class="form-control specialCharts" value="{{ $unidad->kilometraje }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Color</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->color }}</p>
                                        <input type="hidden" name="color" id="color" class="form-control specialCharts" value="{{ $unidad->color }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Pasajeros</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->pasajeros }}</p>
                                        <input type="hidden" name="pasajeros" id="pasajeros" class="form-control specialCharts" value="{{ $unidad->pasajeros }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Puertas</label>
                                    <div class="input-group">
                                        <p>{{ $unidad->puertas }}</p>
                                        <input type="hidden" name="puertas" id="puertas" class="form-control specialCharts" value="{{ $unidad->puertas }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label>Descripcion</label>
                                <p>{{ $unidad->descripcion }}</p>
                                <input type="hidden" name="descripcion" value="{{ $unidad->descripcion }}">
                            </div>

                        </div>
                        <div class="tab-pane fade mt-10" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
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
                                            <td><a href="{{ route('archivo.evidenciapagoseminuevos', ['id'=>$documento->id]) }}" class="link-primary" target="_blank"> {{ $documento->seminuevosTipoPago->tipo_evidencia }} </a></td>
                                            <td>{{ $documento->seminuevosTipoPago->tipo_evidencia }}</td>
                                            <td>{{ $documento->monto }}</td>
                                            <td>{{ $documento->userCreated->name }}</td>
                                            <td>
                                                @if(auth()->user()->id == $documento->iduserCreated)
                                                    <a href='#' class='btn btn-sm btn-clean btn-hover-icon-success btn-icon hrefEliminarDocumento' data-id='{{ $documento->id }}' data-documento='{{ $documento->documento }}'  data-toggle='tooltip' data-theme='dark' title='Eliminar'>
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
                                    <a href="#" class="btn btn-icon btn-outline-success btn-circle btn-sm mr-2 hrefAgregarOtro" data-toggle="tooltip" data-theme="dark" title="Agregar archivo">
                                        <i class="flaticon2-plus"></i>
                                    </a>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane fade show active mt-10" id="kt_tab_pane_3" role="tabpanel" aria-labelledby="kt_tab_pane_3">
                            <div class="row form-group">
                                <div class="col-lg-6">
                                    <label>Estatus</label>
                                    <div class="radio-inline">

                                        @foreach ($estatus as $est)
                                            <label class="radio">
                                                <input type="radio" @checked($unidad->seminuevos_venta_estatus_id == $est->id) name="seminuevos_venta_estatus_id"
                                                    value="{{ $est->id }}" required />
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
                                            <input type="number" name="precio_publico" id="precio_publico" class="form-control specialCharts" value="{{ $unidad->precio_publico }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Precio cliente</label>
                                            <input type="number" name="precio_cliente" id="precio_cliente" class="form-control specialCharts" value="{{ $unidad->precio_cliente }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Nombre cliente</label>
                                    <div class="input-group">
                                        <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control specialCharts" value="{{ $unidad->nombre_cliente }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Correo cliente</label>
                                    <div class="input-group">
                                        <input type="text" name="correo_cliente" id="correo_cliente" class="form-control specialCharts" value="{{ $unidad->correo_cliente }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Telefono cliente</label>
                                    <div class="input-group">
                                        <input type="text" name="telefono_cliente" id="telefono_cliente" class="form-control specialCharts" value="{{ $unidad->telefono_cliente }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Fecha apartado</label>
                                    <div class="input-group">
                                        <input type="datetime-local" name="fecha_apartado" id="fecha_apartado" class="form-control specialCharts" value="{{ $unidad->fecha_apartado }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Fecha pago</label>
                                    <div class="input-group">
                                        <input type="datetime-local" name="fecha_pago" id="fecha_pago" class="form-control specialCharts" value="{{ $unidad->fecha_pago }}"  onKeyUp="document.getElementById(this.id).value=document.getElementById(this.id).value.toUpperCase()"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade mt-10" id="kt_tab_pane_4" role="tabpanel" aria-labelledby="kt_tab_pane_4">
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
                                            <td><a href="{{ route('archivo.fotografiaseminuevos', ['id'=>$documento->id]) }}" class="link-primary" target="_blank"> {{ $documento->fotografia }} </a></td>
                                            <td>
                                                <a href='#' class='btn btn-sm btn-clean btn-hover-icon-success btn-icon hrefEliminarFotografia' data-id='{{ $documento->id }}' data-documento='{{ $documento->fotografia }}'  data-toggle='tooltip' data-theme='dark' title='Eliminar'>
                                                    <i class='flaticon-delete'></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="row form-group">
                                <div class="col-lg-12">
                                    <a href="#" class="btn btn-icon btn-outline-success btn-circle btn-sm mr-2 hrefAgregarOtroF" data-toggle="tooltip" data-theme="dark" title="Agregar archivo">
                                        <i class="flaticon2-plus"></i>
                                    </a>
                                </div>
                            </div>

                        </div>

                    </div>
                    <!--end::tabs-->

                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-lg-6">
                            <button type="button"  id="btnGuardar" class="btn btn-success"><i class="la la-plus"></i>Guardar</button>
                            <a href="{{ route('seminuevos.vehiculosvendidos') }}"  class="btn btn-secondary"><i class="la la-arrow-left"></i>Regresar</a>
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

<form method="post" id="enprocess_form" action="{{ route('seminuevos.finalizarproceso') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id_endproces" value="{{ $unidad->id }}">
</form> 

@endsection
