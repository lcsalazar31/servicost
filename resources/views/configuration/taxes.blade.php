@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    <div class="content-page">
        <!--  Modal para agregar un impuesto -->
            <div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Agregar Impuesto</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_taxe_store') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label">Nombre del Impuesto</label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombre" name="txtNombre" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Porcentaje del Impuesto</label>
                                        <input type="number" class="form-control" placeholder="%" id="txtPorcentaje" name="txtPorcentaje" required min="0" max="50" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Impuesto</label>
                                        <select class="form-control" name="txtTipoImpuesto" placeholder="Seleccione" required>
                                            <option value=""> Seleccione </option>
                                            <option value="1">1. Servicio</option>
                                            <option value="2">2. Factura</option>
                                            <option value="3">3. Adicional</option>
                                            <option value="4">4. Compra</option>
                                            <option value="5">5. Transporte - Servicio</option>
                                            <option value="6">6. Recurso - Servicio</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Servicio</label>
                                        <select class="form-control" name="txtTipoServicio" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todos los Servicios </option>
                                            @foreach($typeServ as $serv)
                                                <option value="{{ $serv->id }}">{{ $serv->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Factura</label>
                                        <select class="form-control" name="txtTipoFactura" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todas las Facturas </option>
                                            @foreach($typeInvo as $invo)
                                                <option value="{{ $invo->id }}">{{ $invo->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Compra</label>
                                        <select class="form-control" name="txtTipoCompra" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todas las Compras </option>
                                            @foreach($typeBuy as $buy)
                                                <option value="{{ $buy->id }}">{{ $buy->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Auto Retencion en Impuesto</label>
                                        <select class="form-control" name="txtAutoRetenedor" placeholder="Seleccione">
                                            <option value="0"> Seleccione </option>
                                            @foreach($datas as $data)
                                                <option value="{{ $data->id }}">
                                                    @switch($data->typeTaxes)
                                                        @case(1) Servicio @break
                                                        @case(2) Factura @break
                                                        @case(3) Adicional @break
                                                        @case(4) Compra @break
                                                        @case(5) Servicio Transportes @break
                                                        @case(6) Servicio Recursos @break
                                                    @endswitch
                                                    - {{ $data->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label">Retencion en SubTotal</label>
                                        <select class="form-control" name="txtRetencion" id="txtRetencion" placeholder="Seleccione">
                                            <option value="1"> Si </option>
                                            <option value="0"> No </option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label">Restar en Utilidades</label>
                                        <select class="form-control" name="txtUtilidades" id="txtUtilidades" placeholder="Seleccione">
                                            <option value="1"> Si </option>
                                            <option value="0"> No </option>
                                        </select>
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
        <!--  Modal para editar un impuesto -->
            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Editar Impuesto</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_taxe_update') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <input type="hidden" name="txtIdE" id="txtIdE" required>
                                        <label class="form-label">Nombre del Impuesto</label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" name="txtNombreE" id="txtNombreE" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Porcentaje del Impuesto</label>
                                        <input type="number" class="form-control" placeholder="%" id="txtPorcentajeE" name="txtPorcentajeE" required min="0" max="50" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Impuesto</label>
                                        <select class="form-control" name="txtTipoImpuestoE" id="txtTipoImpuestoE" placeholder="Seleccione" required readonly>
                                            <option value=""> Seleccione </option>
                                            <option value="1">1. Servicio</option>
                                            <option value="2">2. Factura</option>
                                            <option value="3">3. Adicional</option>
                                            <option value="4">4. Compra</option>
                                            <option value="5">5. Transporte - Servicio</option>
                                            <option value="6">6. Recurso - Servicio</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Servicio</label>
                                        <select class="form-control" name="txtTipoServicioE" id="txtTipoServicioE" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todos los Servicios </option>
                                            @foreach($typeServ as $serv)
                                                <option value="{{ $serv->id }}">{{ $serv->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Factura</label>
                                        <select class="form-control" name="txtTipoFacturaE" id="txtTipoFacturaE" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todas las Facturas </option>
                                            @foreach($typeInvo as $invo)
                                                <option value="{{ $invo->id }}">{{ $invo->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tipo de Compra</label>
                                        <select class="form-control" name="txtTipoCompraE" id="txtTipoCompraE" placeholder="Seleccione">
                                            <option value=""> Seleccione </option>
                                            <option value="-1"> Todas las Compras </option>
                                            @foreach($typeBuy as $buy)
                                                <option value="{{ $buy->id }}">{{ $buy->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Auto Retencion en el Impuesto:</label>
                                        <select class="form-control" name="txtAutoRetenedorE" id="txtAutoRetenedorE" placeholder="Seleccione">
                                            <option value="0"> Seleccione </option>
                                            @foreach($datas as $data)
                                                <option value="{{ $data->id }}">
                                                    @switch($data->typeTaxes)
                                                        @case(1) Servicio @break
                                                        @case(2) Factura @break
                                                        @case(3) Adicional @break
                                                        @case(4) Compra @break
                                                        @case(5) Servicio Transportes @break
                                                        @case(6) Servicio Recursos @break
                                                    @endswitch
                                                    - {{ $data->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label">Retencion en SubTotal</label>
                                        <select class="form-control" name="txtRetencionE" id="txtRetencionE" placeholder="Seleccione">
                                            <option value="1"> Si </option>
                                            <option value="0"> No </option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label">Restar en Utilidades</label>
                                        <select class="form-control" name="txtUtilidadesE" id="txtUtilidadesE" placeholder="Seleccione">
                                            <option value="1"> Si </option>
                                            <option value="0"> No </option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Observacion</label>
                                        <textarea class="form-control" id="l38" rows="3" placeholder="Por favor coloque una observacion" name="txtObservacionE" id="txtObservacionE"></textarea>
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
     
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Impuestos</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Configuración</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">General</a></li>
                        <li class="breadcrumb-item active">Impuestos</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Impuestos</h4>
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
                                        <th class="text-center" width="100">Id</th>
                                        <th>Nombre</th>
                                        <th class="text-center">Porcentaje</th>
                                        <th>Tipo Impuesto</th>
                                        <th>Tipo</th>
                                        <th>Auto Retenedor (Impuesto)</th>
                                        <th class="text-center">Retenedor (SubTotal)</th>
                                        <th class="text-center">Restar Utilidades</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_name_tbl_{{ $data->id }}" value="{{ $data->name }}">
                                            <input type="hidden" id="txt_porcen_tbl_{{ $data->id }}" value="{{ $data->percentage }}">
                                            <input type="hidden" id="txt_type_tbl_{{ $data->id }}" value="{{ $data->typeTaxes }}">
                                            <input type="hidden" id="txt_IdType_tbl_{{ $data->id }}" value="{{ $data->idType }}">
                                            <input type="hidden" id="txt_utility_tbl_{{ $data->id }}" value="{{ $data->utility }}">
                                            <input type="hidden" id="txt_auto_tbl_{{ $data->id }}" value="{{ $data->autoRetencion }}">
                                            <input type="hidden" id="txt_retencion_tbl_{{ $data->id }}" value="{{ $data->retencion }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                                            <td class="text-center">{{ str_pad($data->id, 3, 0, STR_PAD_LEFT) }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td class="text-center">{{ $data->percentage }}%</td>
                                            <td>
                                                @switch($data->typeTaxes)
                                                    @case(1) Servicio @break
                                                    @case(2) Factura @break
                                                    @case(3) Adicional @break
                                                    @case(4) Compra @break
                                                    @case(5) Servicio Transportes @break
                                                    @case(6) Servicio Recursos @break
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($data->idType == -1)
                                                    @switch($data->typeTaxes)
                                                        @case(1) Todos los Servicios @break
                                                        @case(2) Todas las Facturas @break
                                                        @case(3) Todos Adicionales @break
                                                        @case(4) Compra -- Todas las Compras @break
                                                        @case(5) Todos los Transportes @break
                                                        @case(6) Todos los Recursos @break
                                                    @endswitch
                                                @else 
                                                    @switch($data->typeTaxes)
                                                        @case(1) 
                                                            @foreach($typeServ as $serv)
                                                                @if($serv->id == $data->idType)
                                                                    {{ $serv->name }}
                                                                @endif
                                                            @endforeach
                                                        @break
                                                        @case(2)
                                                            @foreach($typeInvo as $invo)
                                                                @if($invo->id == $data->idType)
                                                                    {{ $invo->name }}
                                                                @endif
                                                            @endforeach
                                                        @break
                                                        @case(4)
                                                            @foreach($typeBuy as $bou)
                                                                @if($bou->id == $data->idType)
                                                                    {{ $bou->name }}
                                                                @endif
                                                            @endforeach
                                                        @break
                                                        @case(5) Transporte @break
                                                        @case(6) Recurso @break
                                                    @endswitch
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @foreach($datas as $dt)
                                                    @if($dt->id == $data->autoRetencion) 
                                                        {{ $dt->name }} 
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                @if($data->retencion == 0) 
                                                    <span class="badge badge-label badge-soft-warning">No</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-primary">Si</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($data->utility == 0) 
                                                    <span class="badge badge-label badge-soft-warning">No</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-primary">Si</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($data->state == 1)
                                                    <span class="badge badge-label badge-soft-success">Activo</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-danger">Inactivo</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    @if($data->state == 1)
                                                        <a data-bs-placement="top" title="Editar" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"> <i class="fa-regular fa-pen-to-square"></i> </a>
                                                        <a data-bs-placement="top" title="Desactivar" onclick="disableData({{$data->id}},2)" class="text-danger cursor_pointer"> <i class="fa-regular fa-thumbs-down"></i> </a>
                                                    @else
                                                        <a data-bs-placement="top" title="Eliminar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        <a data-bs-placement="top" title="Activar" onclick="disableData({{$data->id}},1)" class="text-success cursor_pointer"> <i class="fa-regular fa-thumbs-up"></i> </a>
                                                    @endif
                                                </div>
                                            </td>
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('conf_taxe_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('conf_taxe_change') }}">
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
                        title: "Cambiado!",
                        icon: "success"
                    });
                    $('#txtIdState'+id).val(est);
                    document.getElementById('form_change_'+id).submit();
                }
            });
        }
        function getData(id){
            $('#txtIdE').val(id);
            $('#txtNombreE').val($('#txt_name_tbl_'+id).val());
            $('#txtPorcentajeE').val($('#txt_porcen_tbl_'+id).val());
            $('#txtTipoImpuestoE').val($('#txt_type_tbl_'+id).val());
            $('#txtUtilidadesE').val($('#txt_utility_tbl_'+id).val());
            $('#txtTipoServicioE').val('');
            $('#txtTipoFacturaE').val('');
            $('#txtTipoAdicionalE').val('');
            $('#txtTipoCompraE').val('');
            switch ($('#txt_type_tbl_'+id).val()) {
                case '1':
                    $('#txtTipoServicioE').val($('#txt_IdType_tbl_'+id).val());
                break;
                case '2':
                    $('#txtTipoFacturaE').val($('#txt_IdType_tbl_'+id).val());
                break;
                case '3':
                    $('#txtTipoAdicionalE').val($('#txt_IdType_tbl_'+id).val());
                break;
                case '4':
                    $('#txtTipoCompraE').val($('#txt_IdType_tbl_'+id).val());
                break;
            }
            $('#txtAutoRetenedorE').val($('#txt_auto_tbl_'+id).val());
            $('#txtRetencionE').val($('#txt_retencion_tbl_'+id).val());
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
        }
    </script>
@endsection