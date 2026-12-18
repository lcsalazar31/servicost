@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    <div class="content-page">
        <!--  Modal para agregar -->
            <div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Agregar Compra</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('shopping_store') }}">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                        <input type="date" class="form-control" id="txtFecha" name="txtFecha" required />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Referencia</label>
                                        <input type="text" class="form-control" id="txtReferencia" name="txtReferencia" placeholder="# Referencia"/>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Servicio</label>
                                        <select class="form-control" name="txtServicio" id="txtServicio" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            @foreach($services as $s)
                                                <option value="{{ $s->id }}">{{ $s->authorization }} v{{ $s->visit }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tipo</label>
                                        <select class="form-control" name="txtTipo" id="txtTipo" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="1"> Gastos </option>
                                            <option value="2"> Materiales </option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">N Factura<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" id="txtFactura" name="txtFactura" placeholder="# Factura" required/>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Proveedor<span class="text-danger"">*</span></label>
                                        <select class="form-control" name="txtProveedor" id="txtProveedor" placeholder="Seleccione" required>
                                            <option value=""> Seleccione </option>
                                            @foreach($suppliers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">SubTotal<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtSubTotal" name="txtSubTotal" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Iva<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtIva" name="txtIva" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Total<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtTotal" name="txtTotal" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-12">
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
        <!-- /.modal -->
        <!--  Modal para editar -->
            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Editar Compra</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('shopping_update') }}">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <input type="hidden" name="txtIdE" id="txtIdE" required>
                                        <label class="form-label">Fecha<span class="text-danger"">*</span></label>
                                        <input type="date" class="form-control" id="txtFechaE" name="txtFechaE" required />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Referencia</label>
                                        <input type="text" class="form-control" id="txtReferenciaE" name="txtReferenciaE" placeholder="# Referencia"/>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Servicio</label>
                                        <select class="form-control" name="txtServicioE" id="txtServicioE" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            @foreach($services as $s)
                                                <option value="{{ $s->id }}">{{ $s->authorization }} v{{ $s->visit }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tipo</label>
                                        <select class="form-control" name="txtTipoE" id="txtTipoE" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="1"> Gastos </option>
                                            <option value="2"> Materiales </option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">N Factura<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" id="txtFacturaE" name="txtFacturaE" placeholder="# Factura" required/>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Proveedor<span class="text-danger"">*</span></label>
                                        <select class="form-control" name="txtProveedorE" id="txtProveedorE" placeholder="Seleccione" required>
                                            <option value=""> Seleccione </option>
                                            @foreach($suppliers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">SubTotal<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtSubTotalE" name="txtSubTotalE" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Iva<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtIvaE" name="txtIvaE" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Total<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtTotalE" name="txtTotalE" placeholder="$0.0" required />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Observacion</label>
                                        <textarea class="form-control" id="l38" rows="3" placeholder="Por favor coloque una observacion" id="txtObservacionE" name="txtObservacionE"></textarea>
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
        <!-- /.modal -->
        <!--  Modal productos -->
            <div class="modal fade" id="product-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Productos de la Compra</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('shopping_store_detaild') }}">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <input type="hidden" name="txtIdS" id="txtIdS" required>
                                        <label class="form-label">Fecha</label>
                                        <input type="date" class="form-control" id="txtFechaS" name="txtFechaS" required readonly/>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">N Factura</label>
                                        <input type="text" class="form-control" id="txtFacturaS" name="txtFacturaS" placeholder="# Factura" required readonly/>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Proveedor</label>
                                        <select class="form-control" name="txtProveedorS" id="txtProveedorS" placeholder="Seleccione" required readonly>
                                            @foreach($suppliers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Cantidad<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtCantidadS" name="txtCantidadS" placeholder="#" required/>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Valor<span class="text-danger"">*</span></label>
                                        <input type="number" class="form-control" id="txtValorS" name="txtValorS" placeholder="$ 0.0" required/>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Producto<span class="text-danger"">*</span></label>
                                        <div class="input-group">
                                            <select class="form-control" name="txtProductoS" id="txtProductoS" placeholder="Seleccione" required>
                                                <option value=""> -Seleccione- </option>
                                                @foreach($products as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-success" type="submit">Agregar</button>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <table class="table table-bordered dt-responsive align-middle mb-0" id="tableShoppingDetail">
                                            <thead class="thead-sm text-uppercase fs-xxs">
                                                <tr>
                                                    <td style="display:none;">CodShop</td>
                                                    <th class="text-center" width="50">Id</th>
                                                    <th>Producto</th>
                                                    <th class="text-center" width="100">Cantidad</th>
                                                    <th class="text-right" width="150">Valor</th>
                                                    <th class="text-center" width="50">Accion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($datasDetail as $data_d)
                                                    <tr>
                                                        <td style="display:none;">{{ $data_d->idShopping }}</td>
                                                        <td class="text-center">{{ str_pad($data_d->id, 3, 0, STR_PAD_LEFT) }}</td>
                                                        <td>
                                                            @foreach($products as $p)
                                                                @if($data_d->idProduct == $p->id)
                                                                    {{ $p->name }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td class="text-center">{{ $data_d->count }}</td>
                                                        <td class="text-right">$ {{ number_format($data_d->total, 2, '.', ',') }}</td>
                                                        <td class="text-center">
                                                            <a onclick="deleteDataDetaild({{$data_d->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        </td>
                                                        <form id="form_delete_detaild{{ $data_d->id }}" method="POST" action="{{ route('shopping_delete_detaild') }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="txtIdDD" value="{{ $data_d->id }}">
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
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        <!-- /.modal -->
        <!--  Modal adjunto -->
            <div class="modal fade" id="adjunto-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Adjuntos de la Compra</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('shopping_file') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <input type="hidden" name="txtIdA" id="txtIdA" required>
                                        <label class="form-label">Adjunto<span class="text-danger"">*</span></label>
                                        <div class="input-group">
                                            <input class="form-control" type="file" name="file_compra" accept="image/png, image/gif, image/jpeg, application/pdf, .pdf"/>
                                            <button class="btn btn-success" type="submit">Agregar</button>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <table class="table table-bordered dt-responsive align-middle mb-0" id="tableShoppingAttach">
                                            <thead class="thead-sm text-uppercase fs-xxs">
                                                <tr>
                                                    <th style="display:none;">CodAdj</th>
                                                    <th class="text-center" width="50">Id</th>
                                                    <th>Nombre</th>
                                                    <th class="text-center" width="50">Accion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($datasAttach as $data_a)
                                                    <tr>
                                                        <td style="display:none;">{{ $data_a->idShopping }}</td>
                                                        <td class="text-center">{{ str_pad($data_a->id, 3, 0, STR_PAD_LEFT) }}</td>
                                                        <td><a href="{{ url('storage/'.$data_a->url) }}" target="new">{{ $data_a->name }}</a></td>
                                                        <td class="text-center">
                                                            <a onclick="deleteDataAdjunto({{$data_a->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        </td>
                                                        <form id="form_delete_attach{{ $data_a->id }}" method="POST" action="{{ route('shopping_delete_file') }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="txtIdDDA" value="{{ $data_a->id }}">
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
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        <!-- /.modal -->
     
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Gestion de Compras</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Compras</a></li>
                        <li class="breadcrumb-item active">Gestion de Compras</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Compras</h4>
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
                                        <th class="text-center">Fecha</th>
                                        <th>Factura</th>
                                        <th>Proveedor</th>
                                        <th>Referencia</th>
                                        <th>Servicio</th>
                                        <th>Tipo</th>
                                        <th class="text-right">SubTotal</th>
                                        <th class="text-right">Iva</th>
                                        <th class="text-right">Total</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_date_tbl_{{ $data->id }}" value="{{ $data->date }}">
                                            <input type="hidden" id="txt_reference_tbl_{{ $data->id }}" value="{{ $data->reference }}">
                                            <input type="hidden" id="txt_service_tbl_{{ $data->id }}" value="{{ $data->idService }}">
                                            <input type="hidden" id="txt_type_tbl_{{ $data->id }}" value="{{ $data->type }}">
                                            <input type="hidden" id="txt_invoice_tbl_{{ $data->id }}" value="{{ $data->invoice }}">
                                            <input type="hidden" id="txt_supplier_tbl_{{ $data->id }}" value="{{ $data->idSupplier }}">
                                            <input type="hidden" id="txt_subtotal_tbl_{{ $data->id }}" value="{{ $data->subtotal }}">
                                            <input type="hidden" id="txt_iva_tbl_{{ $data->id }}" value="{{ $data->iva }}">
                                            <input type="hidden" id="txt_total_tbl_{{ $data->id }}" value="{{ $data->total }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                                            <td class="text-center">{{ $data->date }}</td>
                                            <td>{{ $data->invoice }}</td>
                                            <td>
                                                @foreach($suppliers as $s)
                                                    @if($s->id == $data->idSupplier)
                                                        {{ $s->name }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>{{ $data->reference }}</td>
                                            <td>
                                                @foreach($services as $s)
                                                    @if($s->id == $data->idService)
                                                    {{ $s->authorization }} v{{ $s->visit }} / {{ $s->date }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($data->type == 1)
                                                    Gastos
                                                @else
                                                    Materiales
                                                @endif
                                            </td>
                                            

                                            <td class="text-right">$ {{ number_format($data->subtotal, 2, '.', ',') }}</td>
                                            <td class="text-right">$ {{ number_format($data->iva, 2, '.', ',') }}</td>
                                            <td class="text-right">$ {{ number_format($data->total, 2, '.', ',') }}</td>
                                            <td class="text-center">
                                                @if($data->state == 1)
                                                    <span class="badge badge-label badge-soft-success">Activo</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-danger">Inactivo</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <div class="d-flex justify-content-center gap-1">
                                                    @if($data->state == 1)
                                                        <a data-bs-placement="top" title="Adjuntos" onclick="getDataAdjunto({{$data->id}})" class="text-dark cursor_pointer" data-bs-toggle="modal" data-bs-target="#adjunto-modal"><i class="fa-solid fa-paperclip"></i> </a>
                                                        <a data-bs-placement="top" title="Productos" onclick="getDataShopping({{$data->id}})" class="text-success cursor_pointer" data-bs-toggle="modal" data-bs-target="#product-modal"> <i class="fa-solid fa-basket-shopping"></i> </a>
                                                        <a data-bs-placement="top" title="Editar" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"> <i class="fa-regular fa-pen-to-square"></i> </a>
                                                        <a data-bs-placement="top" title="Desactivar" onclick="disableData({{$data->id}},2)" class="text-danger cursor_pointer"> <i class="fa-regular fa-thumbs-down"></i> </a>
                                                    @else
                                                        <a data-bs-placement="top" title="Eliminar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        <a data-bs-placement="top" title="Activar" onclick="disableData({{$data->id}},1)" class="text-success cursor_pointer"> <i class="fa-regular fa-thumbs-up"></i> </a>
                                                    @endif
                                                </div>
                                            </td>
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('shopping_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('shopping_change') }}">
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
        <!-- container -->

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
        document.getElementById("li_inicio").classList.remove("active");
        document.getElementById("li_configuracion").classList.add("active");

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
        function deleteDataDetaild(id){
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
                    document.getElementById('form_delete_detaild'+id).submit();
                }
            });
        }
        function disableData(id,est){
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
                    $('#txtIdState'+id).val(est);
                    document.getElementById('form_change_'+id).submit();
                }
            });
        }
        function getData(id){
            $('#txtIdE').val(id);
            $('#txtFechaE').val($('#txt_date_tbl_'+id).val());
            $('#txtReferenciaE').val($('#txt_reference_tbl_'+id).val());
            $('#txtServicioE').val($('#txt_service_tbl_'+id).val());
            $('#txtTipoE').val($('#txt_type_tbl_'+id).val());
            $('#txtFacturaE').val($('#txt_invoice_tbl_'+id).val());
            $('#txtProveedorE').val($('#txt_supplier_tbl_'+id).val());
            $('#txtSubTotalE').val($('#txt_subtotal_tbl_'+id).val());
            $('#txtIvaE').val($('#txt_iva_tbl_'+id).val());
            $('#txtTotalE').val($('#txt_total_tbl_'+id).val());
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
        }
        function getDataShopping(id){
            $('#txtIdS').val(id);
            $('#txtFechaS').val($('#txt_date_tbl_'+id).val());
            $('#txtProveedorS').val($('#txt_supplier_tbl_'+id).val());
            $('#txtFacturaS').val($('#txt_invoice_tbl_'+id).val());
            filtrarTabla(id,'tableShoppingDetail');
        }
        //adjunto
        function getDataAdjunto(id){
            $('#txtIdA').val(id);
            filtrarTabla(id,'tableShoppingAttach');
        }
        function deleteDataAdjunto(id){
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
                    document.getElementById('form_delete_attach'+id).submit();
                }
            });
        }
        function filtrarTabla(filtro,name) {
            let tabla = document.getElementById(name);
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