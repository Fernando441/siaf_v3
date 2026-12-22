@extends('layouts.app')
@push('scripts')
    <script src="{{ asset('js/catalogos/segmentos/EditarSegmento.js') }}"></script> 
@endpush
@section('title')
    Editar segmento
@endsection
@section('content')

    <!--begin::Card-->
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <h3 class="card-title">Editar segmento</h3>
                </div>
                <!--begin::Form-->
                <form action="{{ route('segmento.modificarsegmento') }}" method="post" id="submit_segmento">
                    @csrf
                    <div class="card-body">
                        @foreach($segmento_info as $info)
                            <input type="hidden" name="id" value="{{ $info->id }}">
                            <div class="form-group row">
                                <div class="col-lg-5">
                                    <img src="{{ asset('img/segmentos/segmentos.png') }}" style="width: 100%;">
                                </div>
                                <div class="col-lg-7">
                                    <div class="row form-group">
                                        <div class="col-lg-6">
                                            <label>Tipo de vehículo</label>
                                            <div class="input-group">
                                                <select class="form-control" id="tipo_vehiculo" name="tipo_vehiculo"  required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($tipovehiculo as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->tipo_vehiculo_id) ? 'selected' : ''}}>
                                                            {{ $ub->tipo_vehiculo }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Puertas</label>
                                            <div class="input-group">
                                                <select class="form-control" id="puertas" name="puertas"  required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($puerta as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->puerta_id) ? 'selected' : ''}}>
                                                            {{ $ub->puertas }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-lg-6">
                                            <label>Carrocería</label>
                                            <div class="input-group">
                                                <select class="form-control" id="carroceria" name="carroceria" required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($carroceria as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->carroceria_id) ? 'selected' : ''}}>
                                                            {{ $ub->carroceria }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>No. Cilindros</label>
                                            <div class="input-group">
                                                <select class="form-control" id="no_cilindros" name="no_cilindros"  required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($nocilindro as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->no_cilindro_id) ? 'selected' : ''}}>
                                                            {{ $ub->no_cilindro }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-lg-6">
                                            <label>Pasajeros</label>
                                            <div class="input-group">
                                                <select class="form-control" id="pasajeros" name="pasajeros"  required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($pasajero as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->pasajero_id) ? 'selected' : ''}}>
                                                            {{ $ub->segmento_pasajerocol }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Motor</label>
                                            <div class="input-group">
                                                <select class="form-control" id="motor" name="motor"  required >
                                                    <option value="">Selecciona una opción</option>
                                                    @foreach($motor as $ub)
                                                        <option value="{{ $ub->id }}" {{($ub->id == $info->motor_id) ? 'selected' : ''}}>
                                                            {{ $ub->motor }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                @php
                                    $espejos_laterales = explode(",", $info->espejos_laterales);
                                    $accesorios = explode(",", $info->accesorios);
                                @endphp

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Marca</label>
                                    <div class="input-group">
                                        <select class="form-control" id="marca" name="marca"  required>
                                            <option value="">Selecciona una opción</option>
                                            @foreach($marca as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->marca_unidad_id) ? 'selected' : ''}}>{{ $ub->nombre_marca }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Submarca</label>
                                    <div class="input-group">
                                        <select class="form-control" id="modelo" name="modelo"  required>
                                            <option value="">Selecciona una opción</option>
                                            @foreach($modelo as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->modelo_unidad_id) ? 'selected' : ''}}>{{ $ub->nombre_modelo }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Modelo</label>
                                    <input type="number" class="form-control specialCharts" name="year_unidad" value="{{ $info->year_unidad }}">
                                </div>
                            </div>

                        <div class="form-group row">
                            <div class="col-lg-4">
                                <label>Version</label>
                                <div class="input-group">
                                    <select class="form-control" id="version" name="version">
                                        <option value="">Selecciona una opción</option>
                                        @foreach($version as $ub)
                                            <option value="{{ $ub->id }}" {{($ub->id == $info->version_id) ? 'selected' : ''}}>{{ $ub->version }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <label>Rendimiento combustible</label>
                                <div class="input-group">
                                    <select class="form-control" id="rendimiento_combustible" name="rendimiento_combustible">
                                        <option value="">Selecciona una opción</option>
                                        @foreach($rendimiento_combustible as $ub)
                                            <option value="{{ $ub->id }}" {{($ub->id == $info->rendimiento_combustible_id) ? 'selected' : ''}}>{{ $ub->rendimiento_combustible }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>


                            <div class="form-group row">
                                <div class="col-lg-8">
                                    <label>Accesorios</label>
                                    <div class="checkbox-inline">
                                        @foreach($accesorio as $ub)
                                            <label class="checkbox">
                                                <input type="checkbox" {{in_array($ub->id, $accesorios) ? 'checked' : ''}} name="accesorios[]" value="{{ $ub->id }}"/>
                                                <span></span>
                                                {{ $ub->accesorios }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Llanta de refacción</label>
                                    <div class="input-group">
                                        <select class="form-control" id="llanta_refaccion" name="llanta_refaccion"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($lantarefaccion as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->llanta_refaccion_id) ? 'selected' : ''}}>
                                                    {{ $ub->llanta_refaccion }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>


                            <div class="form-group row">

                                <div class="col-lg-4">
                                    <label>Espejos Laterales</label>
                                    <div class="checkbox-inline">
                                        @foreach($espejoslaterales as $ub)
                                            <label class="checkbox">
                                                <input type="checkbox"  {{in_array($ub->id, $espejos_laterales) ? 'checked' : ''}} name="espejos_laterales[]" value="{{ $ub->id }}"/>
                                                <span></span>
                                                {{ $ub->espejos_laterales }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Potencia</label>
                                    <div class="input-group">
                                        <select class="form-control" id="potencia" name="potencia">
                                            <option value="">Selecciona una opción</option>
                                            @foreach($potencia as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->potencia_id) ? 'selected' : ''}}>
                                                    {{ $ub->potencia }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Transmisión</label>
                                    <div class="input-group">
                                        <select class="form-control" id="transmision" name="transmision"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($transmision as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->transmision_id) ? 'selected' : ''}}>
                                                    {{ $ub->transmision }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Radio</label>
                                    <div class="input-group">
                                        <select class="form-control" id="radio" name="radio"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($radio as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->radio_id) ? 'selected' : ''}}>
                                                    {{ $ub->radio }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Dirección</label>
                                    <div class="input-group">
                                        <select class="form-control" id="direccion" name="direccion">
                                            <option value="">Selecciona una opción</option>
                                            @foreach($direccion as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->direccion_id) ? 'selected' : ''}}>
                                                    {{ $ub->direccion }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Modalidad de dirección</label>
                                    <div class="input-group">
                                        <select class="form-control" id="modalidad_direccion" name="modalidad_direccion">
                                            <option value="">Selecciona una opción</option>
                                            @foreach($modalidad_direccion as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->modalidad_direccion_id) ? 'selected' : ''}}>{{ $ub->modalidad_direccion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Blindaje</label>
                                    <div class="input-group">
                                        <select class="form-control" id="blindaje" name="blindaje">
                                            <option value="">Selecciona una opción</option>
                                            @foreach($blindaje as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->blindaje_id) ? 'selected' : ''}}>
                                                    {{ $ub->blindaje }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Capacidad</label>
                                    <div class="input-group">
                                        <select class="form-control" id="capacidad" name="capacidad">
                                            <option value="">Selecciona una opción</option>
                                            @foreach($capacidad as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->capacidad_id) ? 'selected' : ''}}>
                                                    {{ $ub->capacidad }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Gps</label>
                                    <div class="input-group">
                                        <select class="form-control" id="gps" name="gps" >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($gps as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->gps_id) ? 'selected' : ''}}>
                                                    {{ $ub->gps }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Tracción</label>
                                    <div class="input-group">
                                        <select class="form-control" id="traccion" name="traccion"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($traccion as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->traccion_id) ? 'selected' : ''}}>{{ $ub->traccion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Tipo de hibrido</label>
                                    <div class="input-group">
                                        <select class="form-control" id="tipo_hibrido_id" name="tipo_hibrido_id"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($tipo_hibrido as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->tipo_hibrido_id) ? 'selected' : ''}}>{{ $ub->tipo_hibrido }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>En inventario</label>
                                    <div class="input-group">
                                        <select class="form-control" id="en_inventario" name="en_inventario"  required >
                                            <option value="">Selecciona una opción</option>
                                            @foreach($eninventario as $ub)
                                                <option value="{{ $ub->id }}" {{($ub->id == $info->en_inventario_id) ? 'selected' : ''}}>
                                                    {{ $ub->en_inventario }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                        <!--end::tabs-->
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-lg-6">
                                <button type="button"  id="btnGuardar" class="btn btn-success"><i class="la la-plus"></i>Guardar</button>
                                <a href="{{ route('segmento.catalogosegmentos') }}"  class="btn btn-secondary"><i class="la la-arrow-left"></i>Regresar</a>
                            </div>
                        </div>
                    </div>
                {{-- </form> --}}
                <!--end::Form-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Card-->

@endsection