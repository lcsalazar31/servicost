@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <div class="content-page">

        <div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Agregar Factura</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('management_store') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFecha" name="txtFecha" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTipo" id="txtTipo" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($typeInv as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Numero Factura<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Factura" id="txtNumero" name="txtNumero" required />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtEstado" id="txtEstado" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($stateInv as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cliente<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtCliente" id="txtCliente" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($client as $clien)
                                            <option value="{{ $clien->id }}">{{ $clien->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">SubTotal<span class="text-danger"">*</span></label>
                                    <input type="number" class="form-control" placeholder="SubTotal" id="txtSubtotal" name="txtSubtotal" required />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha de Pago</label>
                                    <input type="date" class="form-control" id="txtFechaPago" name="txtFechaPago"/>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Observacion</label>
                                    <textarea class="form-control" id="l38" rows="3" placeholder="Por favor coloque una observacion" name="txtObservacion"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Agregar Factura</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('management_update') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <input type="hidden" name="txtIdE" id="txtIdE" required>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFechaE" name="txtFechaE" required/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtTipoE" id="txtTipoE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($typeInv as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Numero Factura<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Factura" id="txtNumeroE" name="txtNumeroE" required />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtEstadoE" id="txtEstadoE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($stateInv as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cliente<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtClienteE" id="txtClienteE" placeholder="Seleccione" required>
                                        <option value="">Seleccione</option>
                                        @foreach($client as $clien)
                                            <option value="{{ $clien->id }}">{{ $clien->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">SubTotal<span class="text-danger"">*</span></label>
                                    <input type="number" class="form-control" placeholder="SubTotal" id="txtSubtotalE" name="txtSubtotalE" required />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Fecha de Pago</label>
                                    <input type="date" class="form-control" id="txtFechaPagoE" name="txtFechaPagoE"/>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Observacion</label>
                                    <textarea class="form-control" rows="3" placeholder="Por favor coloque una observacion" id="txtObservacionE" name="txtObservacionE"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <div class="modal fade" id="refer-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Listado de Referencias</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('management_store_reference') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFechaRefe" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" id="txtTipoRefe" placeholder="Seleccione" readonly disabled>
                                        <option value="">Seleccione</option>
                                        @foreach($typeInv as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Numero Factura<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Factura" id="txtNumeroRefe" readonly disabled />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" id="txtEstadoRefe" placeholder="Seleccione" readonly disabled>
                                        <option value="">Seleccione</option>
                                        @foreach($stateInv as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="txtIdRefe" id="txtIdRefe" required>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo de Referencia<span class="text-danger"">*</span></label>
                                    <select class="form-control" id="txtSelTipoRefe" name="txtSelTipoRefe" placeholder="Seleccione" required onchange="getTipoReferencia()">
                                        <option value="1">Servicio</option>
                                        <option value="0">Otro</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label">Referencia</label>
                                    <div class="input-group">
                                        <select class="form-control" name="txtServicioRefe" id="txtServicioRefe" placeholder="Seleccione">
                                            <option value="">Seleccione</option>
                                            @foreach($service as $s)
                                                <option value="{{ $s->id }}">{{ $s->authorization }} v{{ $s->visit }}  - {{ $s->date }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" class="form-control display_none" placeholder="Coloque una referencia" id="txtOtrosRefe" name="txtOtrosRefe"/>
                                        <button class="btn btn-success" type="submit">Agregar</button>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableReferencias">
                                        <thead class="thead-sm text-uppercase fs-xxs">
                                            <tr>
                                                <th style="display: none;">CodRef</th>
                                                <th>Tipo de Referencia</th>
                                                <th>Referencia</th>
                                                <th class="text-center" width="50">Accion</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($reference as $ref)
                                                <tr>
                                                    <td style="display: none;">{{ $ref->idInvoice }}</td>
                                                    <td>
                                                    @if($ref->idType == 1) Servicio @else Otros @endif
                                                    </td>
                                                    <td>
                                                        @if($ref->idType == 1)
                                                            @foreach($service as $s)
                                                                @if($ref->idService == $s->id)
                                                                    {{ $s->authorization }} v{{ $s->visit }} - <i class="text-info">{{ $s->date }}</i>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            {{ $ref->other }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <a data-bs-placement="top" title="Eliminar" onclick="deleteDataReferencia({{$ref->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        </div>
                                                        <form id="form_delete_reference_{{ $ref->id }}" method="POST" action="{{ route('management_delete_reference') }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="txtIdD" value="{{ $ref->id }}">
                                                        </form>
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
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <div class="modal fade" id="costos-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Listado de Costos</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('management_store_invoice') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                    <input type="date" class="form-control" id="txtFechaCost" readonly disabled/>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo<span class="text-danger"">*</span></label>
                                    <select class="form-control" id="txtTipoCost" placeholder="Seleccione" readonly disabled>
                                        <option value="">Seleccione</option>
                                        @foreach($typeInv as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">N Factura<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Factura" id="txtNumeroCost" readonly disabled />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado<span class="text-danger"">*</span></label>
                                    <select class="form-control" id="txtEstadoCost" placeholder="Seleccione" readonly disabled>
                                        <option value="">Seleccione</option>
                                        @foreach($stateInv as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cliente<span class="text-danger"">*</span></label>
                                    <select class="form-control" name="txtClienteRefe" id="txtClienteRefe" placeholder="Seleccione" readonly disabled>
                                        <option value="">Seleccione</option>
                                        @foreach($client as $clien)
                                            <option value="{{ $clien->id }}">{{ $clien->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">SubTotal<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="# Factura" id="txtSubTotalRefe" readonly disabled />
                                </div>
                                <div class="col-md-12">
                                    <input type="hidden" class="form-control" name="txtIdCost" id="txtIdCost"/>
                                    <label class="form-label">Impuestos</label>
                                    <div class="input-group">
                                        <select class="form-control" name="txtIdImpuesto" id="txtIdImpuesto" placeholder="Seleccione">
                                            <option value="">Seleccione</option>
                                            @foreach($taxes as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->percentage }}%)</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-success" type="submit">Agregar</button>
                                    </div>
                                </div>
                                <div class="col-md-12" id="modal_costos">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
     
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Gestion de Facturas</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Facturacion</a></li>
                        <li class="breadcrumb-item active">Gestion de Facturas</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Facturas</h4>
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
                            <table data-tables="basic" class="table table-bordered dt-responsive align-middle mb-0">
                                <thead class="thead-sm text-uppercase fs-xxs">
                                    <tr>
                                        <th class="text-center" width="120">Fecha</th>
                                        <th>Tipo</th>
                                        <th># Factura</th>
                                        <th>Cliente</th>
                                        <th class="text-right">SubTotal</th>
                                        <th class="text-right">Total</th>
                                        <th class="text-right">Total Pagar</th>
                                        <th class="text-center" width="120">Fecha Pago</th>
                                        <th class="text-center" width="110">Tiempo Pago</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                    <?php $total = 0; $total_rete = 0; $total_pagar = 0; $imp = 0;?>
                                        <tr>
                                            <input type="hidden" id="txt_date_tbl_{{ $data->id }}" value="{{ $data->date }}">
                                            <input type="hidden" id="txt_type_invoice_tbl_{{ $data->id }}" value="{{ $data->idTypeInvoice }}">
                                            <input type="hidden" id="txt_invoice_tbl_{{ $data->id }}" value="{{ $data->invoice }}">
                                            <input type="hidden" id="txt_state_tbl_{{ $data->id }}" value="{{ $data->idState }}">
                                            <input type="hidden" id="txt_client_tbl_{{ $data->id }}" value="{{ $data->idClient }}">
                                            <input type="hidden" id="txt_sub_total_tbl_{{ $data->id }}" value="{{ $data->subtotal }}">
                                            <input type="hidden" id="txt_date_pay_tbl_{{ $data->id }}" value="{{ $data->datePay }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                    
                                            <td class="text-center">
                                                <div id="table_taxes_{{ $data->id }}" class="display_none">
                                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableReferencias">
                                                        <thead class="thead-sm text-uppercase fs-xxs">
                                                            <tr>
                                                                <th>Impuestos</th>
                                                                <th class="text-center">%</th>
                                                                <th class="text-right">Valor</th>
                                                                <th class="text-center"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($taxesExc as $t)
                                                                @if($t->idInvoice == $data->id)
                                                                    <tr>
                                                                        <td>{{ $t->name }}</td>
                                                                        <td class="text-center" width="100">
                                                                            {{ $t->percentage }} %
                                                                        </td>
                                                                        <td class="text-right">
                                                                            $ {{ number_format( ($t->subtotal)*($t->percentage/100) , 2, '.', ',') }}
                                                                            <?php
                                                                                $total += ($t->subtotal)*($t->percentage/100);
                                                                            ?> 
                                                                        </td>
                                                                        <td class="text-center" width="50">
                                                                            <a data-bs-placement="top" title="Eliminar" onclick="deleteDataTaxes({{$t->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                            @foreach($taxesRete as $t)
                                                                @if($t->idInvoice == $data->id)
                                                                    <tr>
                                                                        <td>{{ $t->name }}</td>
                                                                        <td class="text-center" width="50">
                                                                            {{ $t->percentage }} %
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <?php
                                                                                $k = 0;
                                                                                //validamos si este retiene de otro impuesto
                                                                                if($t->autoRetencion != 0){
                                                                                    foreach ($taxesExc as $key) {
                                                                                        if($key->idInvoice == $data->id && $key->idTaxes == $t->autoRetencion){
                                                                                            $subTotal = ($key->subtotal)*($key->percentage/100);
                                                                                            $k = $key->id; 
                                                                                        }
                                                                                    }
                                                                                }else{
                                                                                    $subTotal = $t->subtotal;
                                                                                }
                                                                                $imp = ($subTotal)*($t->percentage/100);
                                                                            ?>
                                                                            $ {{ number_format( $imp , 2, '.', ',') }}
                                                                            <?php
                                                                                $total_rete += $imp;
                                                                            ?>
                                                                        </td>
                                                                        <td class="text-center" width="50">
                                                                            <a data-bs-placement="top" title="Eliminar" onclick="deleteDataTaxes({{$t->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="2" class="font_bold">Total a Factura</td>
                                                                    <td class="text-right font_bold"> $ {{ number_format( $data->subtotal + $total , 2, '.', ',') }} </td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" class="font_bold">Total a Pagar</td>
                                                                    <td class="text-right font_bold"> $ {{ number_format( ($data->subtotal + $total) - $total_rete  , 2, '.', ',') }} </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tfoot>
                                                        </tbody>
                                                    </table>
                                                </div>    
                                                {{ $data->date }}
                                            </td>
                                            <td>{{ $data->type_name }}</td>
                                            <td>{{ $data->invoice }}</td>
                                            <td>{{ $data->clients_name }}</td>
                                            <td class="text-right"> $ {{ number_format($data->subtotal, 2, '.', ',') }} </td>
                                            <td class="text-right"> $ {{ number_format( $data->subtotal + $total , 2, '.', ',') }} </td>
                                            <td class="text-right"> $ {{ number_format( ($data->subtotal + $total) - $total_rete  , 2, '.', ',') }} </td>
                                            <td class="text-center">{{ $data->datePay }}</td>
                                            <td class="text-center">
                                                <?php
                                                    $origin = date_create($data->date);
                                                    $target = date_create($data->datePay);
                                                    $interval = date_diff($origin, $target);
                                                ?>
                                                {{ $interval->format('%R%a dias') }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-success py-1 px-2" style="background-color: {{ $data->state_color }}">{{ $data->state_name }} </span>
                                            </td>
                                            <td class="text-center">
                                                
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a data-bs-placement="top" title="Impuestos" onclick="getTaxes({{$data->id}})" class="text-warning cursor_pointer" data-bs-toggle="modal" data-bs-target="#costos-modal" data-bs-trigger="hover" ><i class="fa-solid fa-dollar-sign"></i></a>
                                                    <a data-bs-placement="top" title="Referencias" onclick="getReferen({{$data->id}})" class="text-info cursor_pointer" data-bs-toggle="modal" data-bs-target="#refer-modal" data-bs-trigger="hover" ><i class="fa-solid fa-list-ul"></i></a>
                                                    <a data-bs-placement="top" title="Editar" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"><i class="fa-regular fa-pen-to-square"></i></a>
                                                    <a data-bs-placement="top" title="Eliminar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                </div>
                                            </td>
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('management_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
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
        <!-- container -->

        <form id="form_delete_taxes" method="POST" action="{{ route('management_delete_taxes') }}">
            {{ csrf_field() }}
            <input type="hidden" name="txtIdDelete_Taxes" id="txtIdDelete_Taxes">
        </form>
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


        $('#datatable').DataTable({
            //"aaSorting" : [[0, 'desc']],
            "oLanguage" : {
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "No hay Datos registradas en el sistema",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sLoadingRecords": "Cargando Datos...",
                "sSearch" : "",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                },
            },
            searchPanes: {
                viewTotal: true
            },
        });
         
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
        function getData(id){
            $('#txtIdE').val(id);
            $('#txtFechaE').val($('#txt_date_tbl_'+id).val());
            $('#txtTipoE').val($('#txt_type_invoice_tbl_'+id).val());
            $('#txtNumeroE').val($('#txt_invoice_tbl_'+id).val());
            $('#txtEstadoE').val($('#txt_state_tbl_'+id).val());
            $('#txtClienteE').val($('#txt_client_tbl_'+id).val());
            $('#txtSubtotalE').val($('#txt_sub_total_tbl_'+id).val());
            $('#txtFechaPagoE').val($('#txt_date_pay_tbl_'+id).val());
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
        }
        function getReferen(id){
            $('#txtIdRefe').val(id);
            $('#txtFechaRefe').val($('#txt_date_tbl_'+id).val());
            $('#txtTipoRefe').val($('#txt_type_invoice_tbl_'+id).val());
            $('#txtNumeroRefe').val($('#txt_invoice_tbl_'+id).val());
            $('#txtEstadoRefe').val($('#txt_state_tbl_'+id).val());
            filtrarTablaReferencia(id);
        }

        function getTipoReferencia(){
            document.getElementById("txtOtrosRefe").classList.add("display_none");

            if($('#txtSelTipoRefe').val() == 1){
                document.getElementById("txtServicioRefe").classList.remove("display_none");
                document.getElementById("txtOtrosRefe").classList.add("display_none");
            }else{
            document.getElementById("txtServicioRefe").classList.add("display_none");
                document.getElementById("txtOtrosRefe").classList.remove("display_none");
            }

        }
        function deleteDataReferencia(id){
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
                    document.getElementById('form_delete_reference_'+id).submit();
                }
            });
        } 
        
        function getTaxes(id){
            $('#txtIdCost').val(id);
            $('#txtFechaCost').val($('#txt_date_tbl_'+id).val());
            $('#txtTipoCost').val($('#txt_type_invoice_tbl_'+id).val());
            $('#txtNumeroCost').val($('#txt_invoice_tbl_'+id).val());
            $('#txtEstadoCost').val($('#txt_state_tbl_'+id).val());
            $('#txtClienteRefe').val($('#txt_client_tbl_'+id).val());
            $('#txtSubTotalRefe').val($('#txt_sub_total_tbl_'+id).val());
            
            var origen = document.getElementById('table_taxes_'+id);
            var destino = document.getElementById('modal_costos');
            destino.innerHTML = origen.innerHTML;
        }

        function disableTaxes(id,est,tax,cli){
            Swal.fire({
                text: 'Esta seguro que desea cambiar el estado de esta informacion',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: 'Cambiar',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Completado!",
                        icon: "success"
                    });
                    $('#txtIdT').val(id);
                    $('#txtState').val(est);
                    $('#txtIdTax').val(tax);
                    $('#txtIdCli').val($('#txtIdImp').val());
                    document.getElementById('form_taxes_client').submit();
                }
            });
        }
        function filtrarTablaReferencia(filtro) {
            let tabla = document.getElementById("tableReferencias");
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

        function deleteDataTaxes(id){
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
                    $('#txtIdDelete_Taxes').val(id);
                    document.getElementById('form_delete_taxes').submit();
                }
            });
        }
    </script>
@endsection