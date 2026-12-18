@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
<?php
    $ValTransporte = 0;
    foreach($parmTransp as $p){
        $ValTransporte = $p->value;
    }
?>
@section('content')
    <div class="content-page">
        <div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Agregar Servicio</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_store') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Autorizacion<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Autorizacion" id="txtAutorizacion" name="txtAutorizacion" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Visita<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Visita" id="txtVisita" name="txtVisita" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFecha" name="txtFecha" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hora<span class="text-danger"">*</span></label>
                                    <input type="time" class="form-control" id="txtHora" name="txtHora" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTipo" id="txtTipo" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($type as $serv)
                                            <option value="{{ $serv->id }}">{{ $serv->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Clase<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtClase" id="txtClase" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($class as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Aseguradora<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtAseguradora" id="txtAseguradora" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($insurances as $is)
                                            <option value="{{ $is->id }}">{{ $is->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtEstado" id="txtEstado" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($state as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Asegurado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtAsegurado" id="txtAsegurado" placeholder="Seleccione" onchange="getDataAsegurado()" required>
                                        <option value="">Seleccione</option>
                                        @foreach($insured as $i)
                                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Direccion</label>
                                    <input type="text" class="form-control" placeholder="Direccion" id="txtDireccion" name="txtDireccion" readonly/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Ciudad</label>
                                    <input type="text" class="form-control" placeholder="Ciudad" id="txtCiudad" name="txtCiudad" readonly/>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Servicio<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtServicio" id="txtServicio" placeholder="Seleccione" required onchange="getDataService()">
                                        <option value="">Seleccione</option>
                                        @foreach($service as $s)
                                            <option value="{{ $s->id }}">{{ $s->id }} - {{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Valor del Servicio<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorServicio" name="txtValorServicio"/>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">$ Recurso<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorTecnico" name="txtValorTecnico" />
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Km<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="0" id="txtKm" name="txtKm" value="0" required/>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Recurso<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtRecurso" id="txtRecurso" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($resource as $r)
                                            @if($r->isTecnical == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Vehiculo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTransporte" id="txtTransporte" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($resource as $r)
                                            @if($r->isTransport == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">$ Transporte<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorTransporte" name="txtValorTransporte" value="{{ $ValTransporte }}" readonly/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Gestor<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtGestor" id="txtGestor" placeholder="Seleccione" required>
                                    <option value="0">No Aplica</option>
                                        @foreach($resource as $r)
                                            @if($r->isAdministrative == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Definicion<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtDefinicion" id="txtDefinicion" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($definition as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Diagnostico<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtDiagnostico" id="txtDiagnostico" placeholder="Seleccione" required>
                                        <option value="2">No Aplica</option>
                                        <option value="1">Aceptado</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Responsable<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtResponsable" id="txtResponsable" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($resource as $r)
                                            @if($r->isAdministrative == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Observacion</label>
                                    <textarea class="form-control" id="txtObservacion" rows="3" placeholder="Por favor coloque una observacion" name="txtObservacion"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Editar Servicio</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_update') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <input type="hidden" id="txtIdE" name="txtIdE">
                                <div class="col-md-3">
                                    <label class="form-label">Autorizacion<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Autorizacion" id="txtAutorizacionE" name="txtAutorizacionE" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Visita<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Visita" id="txtVisitaE" name="txtVisitaE" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFechaE" name="txtFechaE" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hora<span class="text-danger"">*</span></label>
                                    <input type="time" class="form-control" id="txtHoraE" name="txtHoraE" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTipoE" id="txtTipoE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($type as $serv)
                                            <option value="{{ $serv->id }}">{{ $serv->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Clase<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtClaseE" id="txtClaseE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($class as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Aseguradora<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtAseguradoraE" id="txtAseguradoraE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($insurances as $is)
                                            <option value="{{ $is->id }}">{{ $is->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtEstadoE" id="txtEstadoE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($state as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Asegurado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtAseguradoE" id="txtAseguradoE" placeholder="Seleccione" onchange="getDataAsegurado()" required>
                                        <option value="">Seleccione</option>
                                        @foreach($insured as $i)
                                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Direccion</label>
                                    <input type="text" class="form-control" placeholder="Direccion" id="txtDireccionE" name="txtDireccionE" readonly/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Ciudad</label>
                                    <input type="text" class="form-control" placeholder="Ciudad" id="txtCiudadE" name="txtCiudadE" readonly/>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Servicio<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtServicioE" id="txtServicioE" placeholder="Seleccione" required onchange="getDataService()">
                                        <option value="">Seleccione</option>
                                        @foreach($service as $s)
                                            <option value="{{ $s->id }}">{{ $s->id }} - {{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Valor del Servicio<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorServicioE" name="txtValorServicioE" />
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">$ Recurso<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorTecnicoE" name="txtValorTecnicoE" />
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Km<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="0" id="txtKmE" name="txtKmE" required/>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Recurso<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtRecursoE" id="txtRecursoE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($resource as $r)
                                            @if($r->isTecnical == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Vehiculo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTransporteE" id="txtTransporteE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($resource as $r)
                                            @if($r->isTransport == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">$ Transporte<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtValorTransporteE" name="txtValorTransporteE" value="13000" readonly/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Gestor<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtGestorE" id="txtGestorE" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($resource as $r)
                                            @if($r->isAdministrative == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Definicion<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtDefinicionE" id="txtDefinicionE" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($definition as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Diagnostico<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtDiagnosticoE" id="txtDiagnosticoE" placeholder="Seleccione" required>
                                        <option value="2">No Aplica</option>
                                        <option value="1">Aceptado</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Responsable<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtResponsableE" id="txtResponsableE" placeholder="Seleccione" required>
                                        <option value="0">No Aplica</option>
                                        @foreach($resource as $r)
                                            @if($r->isAdministrative == 'on')
                                                <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Observacion</label>
                                    <textarea class="form-control" id="txtObservacionE" rows="3" placeholder="Por favor coloque una observacion" name="txtObservacionE"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="aditional-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Servicios Adicionales</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_store_additional') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="hidden" name="txtIdAdc" id="txtIdAdc">
                                    <label class="form-label">Autorizacion</label>
                                    <input type="text" class="form-control" id="txtAutorizacionAdc" readonly disabled/>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Visita</label>
                                    <input type="number" class="form-control" id="txtVisitaAdc" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="txtFechaAdc" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hora</label>
                                    <input type="time" class="form-control" id="txtHoraAdc" readonly disabled/>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Servicios<span class="text-danger"">*</span></label>
                                    <div class="input-group">
                                        <select class="form-control" name="txtServicioAdc" id="txtServicioAdc" placeholder="Seleccione" required onchange="getDataServiceAdc()">
                                            <option value="">Seleccione</option>
                                            @foreach($service as $s)
                                                <option value="{{ $s->id }}">{{ $s->id }} - {{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-success" type="submit">Agregar</button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Valor del Servicio<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtPriceAdc" name="txtPriceAdc"/>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">$ Recurso<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="$ 0.0" id="txtPriceTecAdc" name="txtPriceTecAdc" />
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableServiceAdd">
                                        <thead class="thead-sm text-uppercase fs-xxs">
                                            <tr>
                                                <th style="display: none;">CodServ</th>
                                                <th>Nombre</th>
                                                <th>Valor</th>
                                                <th>Recurso</th>
                                                <th class="text-center" width="50">Accion</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($serviceAdd as $sAd)
                                            <tr>
                                                <td style="display: none;">{{ $sAd->idService }}</td>
                                                <td>
                                                    @foreach($service as $s)
                                                        @if($s->id == $sAd->idAdditional)
                                                            {{ $s->name }}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td class="text-right">$ {{ number_format($sAd->price, 2, '.', ',') }}</td>
                                                <td class="text-right">$ {{ number_format($sAd->price_tec, 2, '.', ',') }}</td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <a onclick="deleteServiceAdditional({{$sAd->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                    </div>
                                                </td>
                                                <form id="form_delete_service_add_{{ $sAd->id }}" method="POST" action="{{ route('service_delete_additional') }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="txtIdAdd" value="{{ $sAd->id }}">
                                                </form>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="resource-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Recurso Adicionales</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_store_resto_addit') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="hidden" name="txtIdRes" id="txtIdRes">
                                    <label class="form-label">Autorizacion</label>
                                    <input type="text" class="form-control" id="txtAutorizacionRes" readonly disabled/>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Visita</label>
                                    <input type="number" class="form-control" id="txtVisitaRes" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="txtFechaRes" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hora</label>
                                    <input type="time" class="form-control" id="txtHoraRes" readonly disabled/>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Recursos<span class="text-danger"">*</span></label>
                                    <div class="input-group">
                                        <select class="form-control" name="txtRecursoRes" id="txtRecursoRes" placeholder="Seleccione" required>
                                            <option value="">Seleccione</option>
                                            @foreach($resource as $r)
                                                @if($r->isTecnical == 'on')
                                                    <option value="{{ $r->id }}">{{ $r->firstname }} {{ $r->lastname }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button class="btn btn-success" type="submit">Agregar</button>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableResourceAdd">
                                        <thead class="thead-sm text-uppercase fs-xxs">
                                            <tr>
                                                <th style="display: none;">CodServ</th>
                                                <th>Nombre</th>
                                                <th class="text-center" width="50">Accion</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($resourcAdd as $sAd)
                                            <tr>
                                                <td style="display: none;">{{ $sAd->idService }}</td>
                                                <td>
                                                    @foreach($resource as $r)
                                                        @if($r->id == $sAd->idResource)
                                                            {{ $r->firstname }} {{ $r->lastname }}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <a onclick="deleteResourceAdditional({{$sAd->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                    </div>
                                                </td>
                                                <form id="form_delete_restoure_add_{{ $sAd->id }}" method="POST" action="{{ route('service_delete_resto_additional') }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="txtIdR" value="{{ $sAd->id }}">
                                                </form>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="invoice-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Facturas Asociadas</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_store_resto_addit') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="hidden" name="txtIdFac" id="txtIdFac">
                                    <label class="form-label">Autorizacion</label>
                                    <input type="text" class="form-control" id="txtAutorizacionFac" readonly disabled/>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Visita</label>
                                    <input type="number" class="form-control" id="txtVisitaFac" readonly disabled/>
                                </div>
                                <div class="col-md-5"></div>
                                <div class="col-md-4">
                                    <label class="form-label">Fecha Servicio</label>
                                    <input type="date" class="form-control" id="txtFechaFac" readonly disabled/>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Hora Servicio</label>
                                    <input type="time" class="form-control" id="txtHoraFac" readonly disabled/>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fecha Cierre Servicio</label>
                                    <input type="date" class="form-control" id="txtFechaCierreFac" readonly disabled/>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered dt-responsive" id="table_service_invoice">
                                        <thead>
                                            <tr>
                                                <th class="display_none">codSer</th>
                                                <th>N. Factura</th>
                                                <th class="text-center">Fecha</th>
                                                <th class="text-center">Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($insuredSer as $ser)
                                                <tr>
                                                    <td class="display_none">{{ $ser->IdService }}</td>
                                                    <td>{{ $ser->invoice }}</td>
                                                    <td class="text-center">{{ $ser->date }}</td>
                                                    <td class="text-center">
                                                        <span class="badge badge-success py-1 px-2" style="background-color: {{ $ser->color }}">{{ $ser->name }} </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="close-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Compras Asociadas</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('service_store_close') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <input type="hidden" name="txtIdClos" id="txtIdClos">
                                    <label class="form-label">Autorizacion</label>
                                    <input type="text" class="form-control" id="txtAutorizacionClos" readonly disabled/>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Visita</label>
                                    <input type="number" class="form-control" id="txtVisitaClos" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha Servicio</label>
                                    <input type="date" class="form-control" id="txtFechaClos" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Hora Servicio</label>
                                    <input type="time" class="form-control" id="txtHoraClos" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha Cierre Servicio<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" name="txtFechaCierreClos" id="txtFechaCierreClos"/>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered dt-responsive" id="table_service_shop">
                                        <thead>
                                            <tr>
                                                <th class="display_none">codSer</th>
                                                <th class="text-center">Tipo</th>
                                                <th class="text-center">Fecha</th>
                                                <th>N. Factura</th>
                                                <th>Referecia</th>
                                                <th>Proveedor</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($shop_serv as $shop)
                                                <tr>
                                                    <td class="display_none">{{ $shop->idService }}</td>
                                                    <td class="text-center">
                                                        @if($shop->type == 1)
                                                            Gastos
                                                        @else
                                                            Materiales
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ $shop->date }}</td>
                                                    <td>{{ $shop->invoice }}</td>
                                                    <td>{{ $shop->reference }}</td>
                                                    <td>{{ $shop->name }}</td>
                                                    <td class="text-right">$ {{ number_format($shop->total, 2, '.', ',') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
     
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Gestion de Servicios</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Servicios</a></li>
                        <li class="breadcrumb-item active">Gestion de Servicios</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Servicios</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-modal">
                                <i data-lucide="plus" class="bi align-middle fs-lg"></i> Nuevo
                            </button>
                        </div>

                        <div class="card-body">
                            <!--<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                                <strong>Note:</strong>
                                This is a jQuery-based plugin, so you need to include jQuery for it to work.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>-->
                            <table data-tables="basic_table" class="table table-bordered dt-responsive align-middle mb-0">
                                <thead class="thead-sm text-uppercase fs-xxs">
                                    <tr>
                                        <th class="text-center" width="100">Autorizacion</th>
                                        <th class="text-center" width="50">Visita</th>
                                        <th>Tipo</th>
                                        <th>Clase</th>
                                        <th class="text-center">Fecha</th>
                                        <th class="text-center">Hora</th>
                                        <th>Asegurado</th>
                                        <th>Servicio</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_Id_tbl_{{ $data->id }}" value="{{ $data->id }}">
                                            <input type="hidden" id="txt_autorizacion_tbl_{{ $data->id }}" value="{{ $data->authorization }}">
                                            <input type="hidden" id="txt_visita_tbl_{{ $data->id }}" value="{{ $data->visit }}">
                                            <input type="hidden" id="txt_fecha_tbl_{{ $data->id }}" value="{{ $data->date }}">
                                            <input type="hidden" id="txt_hora_tbl_{{ $data->id }}" value="{{ $data->time }}">
                                            <input type="hidden" id="txt_tipo_tbl_{{ $data->id }}" value="{{ $data->idType }}">
                                            <input type="hidden" id="txt_clase_tbl_{{ $data->id }}" value="{{ $data->idClass }}">
                                            <input type="hidden" id="txt_estado_tbl_{{ $data->id }}" value="{{ $data->idState }}">
                                            <input type="hidden" id="txt_aseguradora_tbl_{{ $data->id }}" value="{{ $data->IdInsurance }}">
                                            <input type="hidden" id="txt_asegurado_tbl_{{ $data->id }}" value="{{ $data->idInsured }}">
                                            <input type="hidden" id="txt_servicio_tbl_{{ $data->id }}" value="{{ $data->idService }}">
                                            <input type="hidden" id="txt_valor_servicio_tbl_{{ $data->id }}" value="{{ $data->price }}">
                                            <input type="hidden" id="txt_recurso_tbl_{{ $data->id }}" value="{{ $data->idResource_tec }}">
                                            <input type="hidden" id="txt_valor_tecnico_tbl_{{ $data->id }}" value="{{ $data->price_tec }}">
                                            <input type="hidden" id="txt_transporte_tbl_{{ $data->id }}" value="{{ $data->idResource_veh }}">
                                            <input type="hidden" id="txt_valor_transporte_tbl_{{ $data->id }}" value="{{ $data->price_veh }}">

                                            <input type="hidden" id="txt_km_tbl_{{ $data->id }}" value="{{ $data->km }}">
                                            <input type="hidden" id="txt_manager_tbl_{{ $data->id }}" value="{{ $data->IdManager }}">
                                            <input type="hidden" id="txt_definition_tbl_{{ $data->id }}" value="{{ $data->IdDefinition }}">
                                            <input type="hidden" id="txt_diagnosis_tbl_{{ $data->id }}" value="{{ $data->IdDiagnosis }}">
                                            <input type="hidden" id="txt_responsibl_tbl_{{ $data->id }}" value="{{ $data->IdResponsible }}">

                                            <input type="hidden" id="txt_documento_tbl_{{ $data->id }}" value="{{ $data->nDocument }}">
                                            <input type="hidden" id="txt_fecha_cierre_tbl_{{ $data->id }}" value="{{ $data->dateClose }}">
                                            <input type="hidden" id="txt_anexo_tbl_{{ $data->id }}" value="{{ $data->nAnexo }}">
                                            <input type="hidden" id="txt_observacion_tbl_{{ $data->id }}" value="{{ $data->comment }}">

                                            <input type="hidden" id="txt_shop_date_tbl_{{ $data->id }}" value="{{ $data->shop_date }}">
                                            <input type="hidden" id="txt_shop_reference_tbl_{{ $data->id }}" value="{{ $data->shop_reference }}">
                                            <input type="hidden" id="txt_shop_invoice_tbl_{{ $data->id }}" value="{{ $data->shop_invoice }}">
                                            
                                            <td class="text-center">{{ $data->authorization }}</td>
                                            <td class="text-center">{{ $data->visit }}</td>
                                            <td>{{ $data->type_name }}</td>
                                            <td>{{ $data->class_name }}</td>
                                            <td class="text-center">{{ $data->date }}</td>
                                            <td class="text-center">{{ $data->time }}</td>
                                            <td>{{ $data->insured_name }}</td>
                                            <td>{{ $data->service_name }}</td>
                                            <td class="text-center">
                                                <span class="badge badge-success py-1 px-2" style="background-color: {{ $data->state_color }} !important; color: {{ $data->state_text_color }} !important;">{{ $data->state_name }} </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a data-bs-placement="top" title="Ver Mas" href="{{ route('service_detalle',$data->id) }}" class="text-dark cursor_pointer"> <i class="fa-solid fa-folder-open"></i> </a>
                                                    <a data-bs-placement="top" title="Servicios Adicionales" onclick="getDataServiceAdditional({{$data->id}})" class="text-warning cursor_pointer" data-bs-toggle="modal" data-bs-target="#aditional-modal"> <i class="fa-solid fa-file-circle-plus"></i> </a>
                                                    <a data-bs-placement="top" title="Recursos Adicionales" onclick="getDataResourceAdditional({{$data->id}})" class="text-info cursor_pointer" data-bs-toggle="modal" data-bs-target="#resource-modal"> <i class="fa-solid fa-person-circle-plus"></i> </a>
                                                    <a data-bs-placement="top" title="Compras Asociadas" onclick="closeService({{$data->id}})" class="text-danger cursor_pointer" data-bs-toggle="modal" data-bs-target="#close-modal"><i class="fa-solid fa-cart-shopping"></i></a>
                                                    <a data-bs-placement="top" title="Facturas Asociadas" onclick="getDataInvoice({{$data->id}})" class="text-success cursor_pointer" data-bs-toggle="modal" data-bs-target="#invoice-modal"> <i class="fa-solid fa-receipt"></i> </a>
                                                    
                                                    <a data-bs-placement="top" title="Editar" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"> <i class="fa-regular fa-pen-to-square"></i> </a>
                                                    <a data-bs-placement="top" title="Borrar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"><i class="fa-solid fa-trash-can"></i></a>
                                                </div>
                                            </td> 
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('insured_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('insured_change') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdC" value="{{ $data->id }}">
                                                <input type="hidden" name="txtState" id="txtIdState{{ $data->id }}">
                                            </form>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- end card-body-->
                    </div>
                    <!-- end card-->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content-script')
    <!-- Jquery for Datatables-->
    <script src="{{ asset('src/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Datatables js -->
    <script src="{{ asset('src/plugins/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.js') }}"></script>

    <!-- Page js -->
    <script src="{{ asset('src/js/pages/datatables-basic.js') }}"></script>

    <script type="text/javascript">

        document.addEventListener("DOMContentLoaded", () => {
            new DataTable('[data-tables="basic_table"]', {
                "order" : [4, 'desc'],
                "oLanguage" : {
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "No hay Datos registradas en el sistema",
                    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sLoadingRecords": "Cargando Datos...",
                    "sSearch" : "",
                },
            });
        });

        let facturas = [
            { id: 2086, fecha: "2025-11-01" },
            { id: 2087, fecha: "2025-11-10" },
            { id: 2088, fecha: "2025-11-12" },
            { id: 2089, fecha: "2025-11-13" },
            { id: 2090, fecha: "2025-11-13" }
        ];
        //on change
        function buscarPorId(array, id) { return array.find(item => Number(item.id) === Number(id)) || null; }
        function getAsegurado(id){
            let asegurados = [
                <?php
                    foreach($insured as $s){
                        ?>
                            { id: <?= $s->id ?>, direccion: "<?= $s->address ?>", ciudad: "<?= $s->cities_name ?>" },
                        <?php
                    }
                ?>
            ];
            return buscarPorId(asegurados, id);
        }
        function getService(id){
            let servicios = [
                <?php
                    foreach($service as $s){
                        ?>
                            { id: <?= $s->id ?>, nombre: "<?= $s->name ?>", precio: "<?= $s->price ?>", tecn: "<?= $s->price_tec ?>" },
                        <?php
                    }
                ?>
            ];
            return buscarPorId(servicios, id);
        }

        //Funciones
        function getDataAsegurado(){
            $('#txtDireccion').val('');
            $('#txtCiudad').val('');
            const id = $('#txtAsegurado').val();
            const asegurado = getAsegurado(id);
            $('#txtDireccion').val(asegurado.direccion);
            $('#txtCiudad').val(asegurado.ciudad);
        }
        function getDataService(){
            $('#txtValorServicio').val('');
            $('#txtValorTecnico').val('');
            const id = $('#txtServicio').val();
            const usuario = getService(id);
            $('#txtValorServicio').val(usuario.precio);
            $('#txtValorTecnico').val(usuario.tecn);
        }
        function getDataServiceAdc(){
            $('#txtPriceAdc').val('');
            $('#txtPriceTecAdc').val('');
            const id = $('#txtServicioAdc').val();
            const usuario = getService(id);
            $('#txtPriceAdc').val(usuario.precio);
            $('#txtPriceTecAdc').val(usuario.tecn);
        }
        function xx_getDataServiceE(){
            $('#txtValorServicioE').val('');
            $('#txtValorTecnicoE').val('');
            const id = $('#txtServicioE').val();
            const usuario = getService(id);
            $('#txtValorServicioE').val(usuario.precio);
            $('#txtValorTecnicoE').val(usuario.tecn);
        }
        function xx_getDataInvoiceI(){
            $('#txtFacturaFecha').val('');
            const fact = buscarPorId(facturas, $('#txtFactura').val());
            $('#txtFacturaFecha').val(fact.fecha);
        }
        function xx_getChangeAdditional(){
            $('#txtValorAd').val('');
            $('#txtValorTecAd').val('');

            const id = $('#txtAdicionalAd').val();
            const adicional = buscarPorId(adicionales, id);
            $('#txtValorAd').val(adicional.precio);
            $('#txtValorTecAd').val(adicional.tecn);
        }
        //get data
        function getData(id){
            $('#txtIdE').val(id);

            $('#txtAutorizacionE').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtTipoE').val($('#txt_tipo_tbl_'+id).val());
            $('#txtClaseE').val($('#txt_clase_tbl_'+id).val());
            $('#txtEstadoE').val($('#txt_estado_tbl_'+id).val());
            $('#txtFechaE').val($('#txt_fecha_tbl_'+id).val());
            $('#txtVisitaE').val($('#txt_visita_tbl_'+id).val());
            $('#txtAseguradoraE').val($('#txt_aseguradora_tbl_'+id).val());
            $('#txtAseguradoE').val($('#txt_asegurado_tbl_'+id).val());
            const asegurado = getAsegurado($('#txt_asegurado_tbl_'+id).val());
            $('#txtDireccionE').val(asegurado.direccion);
            $('#txtCiudadE').val(asegurado.ciudad);

            $('#txtHoraE').val($('#txt_hora_tbl_'+id).val());
            $('#txtServicioE').val($('#txt_servicio_tbl_'+id).val());
            $('#txtValorServicioE').val($('#txt_valor_servicio_tbl_'+id).val());
            $('#txtRecursoE').val($('#txt_recurso_tbl_'+id).val());
            $('#txtValorTecnicoE').val($('#txt_valor_tecnico_tbl_'+id).val());
            $('#txtTransporteE').val($('#txt_transporte_tbl_'+id).val());
            $('#txtValorTransporteE').val($('#txt_valor_transporte_tbl_'+id).val());
            
            $('#txtKmE').val($('#txt_km_tbl_'+id).val());
            $('#txtGestorE').val($('#txt_manager_tbl_'+id).val());
            $('#txtDefinicionE').val($('#txt_definition_tbl_'+id).val());
            $('#txtDiagnosticoE').val($('#txt_diagnosis_tbl_'+id).val());
            $('#txtResponsableE').val($('#txt_responsibl_tbl_'+id).val());
        }
        function xx_getDataInvoice(id){
            $('#txtFacturaFecha').val('');
            $('#txtIdI').val(id);
            $('#txtAutorizacionI').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtVisitaI').val($('#txt_visita_tbl_'+id).val());
            $('#txtFechaI').val($('#txt_fecha_tbl_'+id).val());
            $('#txtFactura').val($('#txt_factura_tbl_'+id).val());
            const fact = buscarPorId(facturas, $('#txt_factura_tbl_'+id).val());
            $('#txtFacturaFecha').val(fact.fecha);
        }
        //
        function getDataServiceAdditional(id){
            $('#txtIdAdc').val(id);
            $('#txtAutorizacionAdc').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtVisitaAdc').val($('#txt_visita_tbl_'+id).val());
            $('#txtFechaAdc').val($('#txt_fecha_tbl_'+id).val());
            $('#txtHoraAdc').val($('#txt_hora_tbl_'+id).val());
            filtrarTablaServiciosAdd(id);
        }
        function getDataResourceAdditional(id){
            $('#txtIdRes').val(id);
            $('#txtAutorizacionRes').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtVisitaRes').val($('#txt_visita_tbl_'+id).val());
            $('#txtFechaRes').val($('#txt_fecha_tbl_'+id).val());
            $('#txtHoraRes').val($('#txt_hora_tbl_'+id).val());
            filtrarTablaRecursosAdd(id);
        }
        function getDataInvoice(id){
            $('#txtIdFac').val(id);
            $('#txtAutorizacionFac').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtVisitaFac').val($('#txt_visita_tbl_'+id).val());
            $('#txtFechaFac').val($('#txt_fecha_tbl_'+id).val());
            $('#txtHoraFac').val($('#txt_hora_tbl_'+id).val());
            $('#txtFechaCierreFac').val($('#txt_fecha_cierre_tbl_'+id).val());
            
            //tabla de referencias
            filtrarTablaServiciosFacturas(id);
        }
        function closeService(id){
            $('#txtIdClos').val(id);
            $('#txtAutorizacionClos').val($('#txt_autorizacion_tbl_'+id).val());
            $('#txtVisitaClos').val($('#txt_visita_tbl_'+id).val());
            $('#txtFechaClos').val($('#txt_fecha_tbl_'+id).val());
            $('#txtHoraClos').val($('#txt_hora_tbl_'+id).val());
            $('#txtFechaCierreClos').val($('#txt_fecha_cierre_tbl_'+id).val());
            filtrarTablaServiciosCompras(id);
            //$('#txtDocReferClos').val($('#txt_shop_reference_tbl_'+id).val());
            //$('#txtDocFechaClos').val($('#txt_shop_date_tbl_'+id).val());
            //$('#txtDocFactClos').val($('#txt_shop_invoice_tbl_'+id).val());
        }
        //action
        function deleteServiceAdditional(id){
            Swal.fire({
                text: 'Esta seguro que desea eliminar esta informacion',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Eliminado!",
                        icon: "success"
                    });
                    document.getElementById('form_delete_service_add_'+id).submit();
                }
            });
        }
        function deleteResourceAdditional(id){
            Swal.fire({
                text: 'Esta seguro que desea eliminar esta informacion',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Eliminado!",
                        icon: "success"
                    });
                    document.getElementById('form_delete_restoure_add_'+id).submit();
                }
            });
        }
        function deleteData(id){
            Swal.fire({
                text: 'Esta seguro que desea eliminar esta informacion',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Eliminado!",
                        icon: "success"
                    });
                    document.getElementById('form_delete_'+id).submit();
                }
            });
        }
        //
        function xx_deleteAdditionalData(id){
            Swal.fire({
                text: 'Esta seguro que desea eliminar esta informacion',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Eliminado!",
                        icon: "success"
                    });
                    document.getElementById('form_delete_additional_'+id).submit();
                }
            });
        }
        //Genericos
        function filtrarTablaServiciosAdd(filtro) {
            let tabla = document.getElementById("tableServiceAdd");
            let filas = tabla.getElementsByTagName("tr");

            // Índice de la columna a filtrar
            let columna = 0;

            // Recorrer filas
            for (let i = 1; i < filas.length; i++) {
                let celdas = filas[i].getElementsByTagName("td");

                if (celdas[columna]) {
                    let texto = celdas[columna].textContent.toLowerCase();

                    if (texto.includes(filtro)) {
                        filas[i].style.display = "";
                    } else {
                        filas[i].style.display = "none";
                    }
                }
            }
        }
        function filtrarTablaRecursosAdd(filtro) {
            let tabla = document.getElementById("tableResourceAdd");
            let filas = tabla.getElementsByTagName("tr");

            // Índice de la columna a filtrar
            let columna = 0;

            // Recorrer filas
            for (let i = 1; i < filas.length; i++) {
                let celdas = filas[i].getElementsByTagName("td");

                if (celdas[columna]) {
                    let texto = celdas[columna].textContent.toLowerCase();

                    if (texto.includes(filtro)) {
                        filas[i].style.display = "";
                    } else {
                        filas[i].style.display = "none";
                    }
                }
            }
        }
        function filtrarTablaServiciosFacturas(filtro) {
            let tabla = document.getElementById("table_service_invoice");
            let filas = tabla.getElementsByTagName("tr");

            // Índice de la columna a filtrar
            let columna = 0;

            // Recorrer filas
            for (let i = 1; i < filas.length; i++) {
                let celdas = filas[i].getElementsByTagName("td");

                if (celdas[columna]) {
                    let texto = celdas[columna].textContent.toLowerCase();

                    if (texto.includes(filtro)) {
                        filas[i].style.display = "";
                    } else {
                        filas[i].style.display = "none";
                    }
                }
            }
        }
        function filtrarTablaServiciosCompras(filtro) {
            let tabla = document.getElementById("table_service_shop");
            let filas = tabla.getElementsByTagName("tr");

            // Índice de la columna a filtrar
            let columna = 0;

            // Recorrer filas
            for (let i = 1; i < filas.length; i++) {
                let celdas = filas[i].getElementsByTagName("td");

                if (celdas[columna]) {
                    let texto = celdas[columna].textContent.toLowerCase();

                    if (texto.includes(filtro)) {
                        filas[i].style.display = "";
                    } else {
                        filas[i].style.display = "none";
                    }
                }
            }
        }
        
    </script>
@endsection