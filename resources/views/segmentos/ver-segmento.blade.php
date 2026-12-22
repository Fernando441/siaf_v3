@extends('layouts.app')
@push('scripts')
    <script src="{{ asset('js/catalogos/segmentos/EditarSegmento.js') }}"></script> 
@endpush
@section('title')
    Ver segmento
@endsection
@section('content')

    <!--begin::Card-->
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <h3 class="card-title">Ver segmento</h3>
                </div>
                <!--begin::Form-->
                <form action="{{ route('segmento.modificarsegmento') }}" method="post" id="submit_segmento">
                    @csrf
                    <div class="card-body">
                        @foreach($segmento_info as $info)
                            <input type="hidden" name="id" value="{{ $info->id }}">
                            <div class="form-group row">
                                <div class="col-lg-5">

                                    @if($info->tipo_vehiculo_id == 7) {{-- camion carga --}}
                                        <img src="{{ asset('img/segmentos/camion_carga.jpeg') }}" style="width: 100%;">
                                    @endif
                                    
                                    @if($info->tipo_vehiculo_id == 8) {{-- HATCHBACK --}}
                                        <img src="{{ asset('img/segmentos/HATCHBACK.jpeg') }}" style="width: 100%;">
                                    @endif

                                    @if($info->tipo_vehiculo_id == 9) {{-- PICK UP --}}
                                        <img src="{{ asset('img/segmentos/pick_up.jpeg') }}" style="width: 100%;">
                                    @endif
                                    
                                    @if($info->tipo_vehiculo_id == 10) {{-- VAN  --}}
                                        <img src="{{ asset('img/segmentos/van.jpeg') }}" style="width: 100%;">
                                    @endif

                                    @if($info->tipo_vehiculo_id == 11) {{-- HEAVY DUTY  --}}
                                        <img src="{{ asset('img/segmentos/heavy_duty.jpeg') }}" style="width: 100%;">
                                    @endif

                                    @if($info->tipo_vehiculo_id == 12) {{-- SEDAN   --}}
                                        <img src="{{ asset('img/segmentos/sedan.jpeg') }}" style="width: 100%;">
                                    @endif

                                    @if($info->tipo_vehiculo_id == 15) {{-- SUV  --}}
                                        <img src="{{ asset('img/segmentos/suv.jpeg') }}" style="width: 100%;">
                                    @endif

                                </div>
                                <div class="col-lg-7">

                                    <div class="card card-custom">
                                        <div class="card-header">
                                            <h3 class="card-title">Informacion del segmento</h3>
                                            <div class="card-toolbar">
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row form-group">
                                                <div class="col-lg-6">
                                                    <label>Tipo de vehículo</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoTipoVehiculo?->tipo_vehiculo ?? ''  }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label>Puertas</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoPuerta?->puertas ?? ''  }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-lg-6">
                                                    <label>Carrocería</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoCarroceria?->carroceria ?? ''  }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label>No. Cilindros</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoNoCilindro?->no_cilindro ?? ''  }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-lg-6">
                                                    <label>Pasajeros</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoPasajero?->segmento_pasajerocol ?? ''  }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label>Motor</label>
                                                    <div class="input-group">
                                                        <p>{{ $info->segmentoMotor?->motor ?? ''  }}</p>
                                                    </div>
                                                </div>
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
                                        <p>{{ $info->segmentoMarca?->nombre_marca ?? ''  }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Submarca</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoModelo?->nombre_modelo ?? ''  }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Modelo</label>
                                    <p>{{ $info->year_unidad }}</p>
                                </div>
                            </div>

                        <div class="form-group row">
                            <div class="col-lg-4">
                                <label>Version</label>
                                <div class="input-group">
                                    <p>{{ $info->segmentoVersion?->version ?? '' }}</p>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <label>Rendimiento combustible</label>
                                <div class="input-group">
                                    <p>{{ $info->segmentoRendimientoCombustible?->rendimiento_combustible ?? '' }}</p>
                                </div>
                            </div>
                        </div>


                            <div class="form-group row">
                                <div class="col-lg-8">
                                    <label>Accesorios</label>
                                    <div class="checkbox-inline">
                                        @foreach($accesorio as $ub)
                                            <label class="checkbox">
                                                <input type="checkbox" disabled {{in_array($ub->id, $accesorios) ? 'checked' : ''}} name="accesorios[]" value="{{ $ub->id }}"/>
                                                <span></span>
                                                {{ $ub->accesorios }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Llanta de refacción</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoLlantaRefaccion?->llanta_refaccion ?? '' }}</p>
                                    </div>
                                </div>

                            </div>


                            <div class="form-group row">

                                <div class="col-lg-4">
                                    <label>Espejos Laterales</label>
                                    <div class="checkbox-inline">
                                        @foreach($espejoslaterales as $ub)
                                            <label class="checkbox">
                                                <input type="checkbox" disabled {{in_array($ub->id, $espejos_laterales) ? 'checked' : ''}} name="espejos_laterales[]" value="{{ $ub->id }}"/>
                                                <span></span>
                                                {{ $ub->espejos_laterales }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label>Potencia</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoPotencia?->potencia ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Transmisión</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoTransmision?->transmision ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Radio</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoRadio?->radio ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Dirección</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoDireccion?->direccion ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Modalidad de dirección</label> 
                                    <div class="input-group">
                                        <p>{{ $info->segmentoModalidadDireccion?->modalidad_direccion ?? '' }}</p>
                                    </div>
                                </div>

                            </div>

                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Blindaje</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoBlindaje?->blindaje ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Capacidad</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoCapacidad?->capacidad ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Gps</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoGp?->gps ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <label>Tracción</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoTraccion?->traccion ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>Tipo de hibrido</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoTipoHibrido?->tipo_hibrido ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label>En inventario</label>
                                    <div class="input-group">
                                        <p>{{ $info->segmentoEnInventario?->en_inventario ?? '' }}</p>
                                    </div>
                                </div>
                            </div>

                        <!--end::tabs-->
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-lg-6">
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