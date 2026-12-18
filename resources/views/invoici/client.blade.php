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
                        <h4 class="modal-title" id="myLargeModalLabel">Agregar Cliente</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('client_store') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Nit</label>
                                    <input type="text" class="form-control" placeholder="# Nit" id="txtNit" name="txtNit"/>
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label">Nombre del Cliente<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombre" name="txtNombre" required />
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmail" name="txtEmail" />
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">Direccion</label>
                                    <input type="text" class="form-control" placeholder="Coloque una direccion" id="txtDireccion" name="txtDireccion" />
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
                        <h4 class="modal-title" id="myLargeModalLabel">Editar Cliente</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('client_update') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <input type="hidden" name="txtIdE" id="txtIdE" required>
                                    <label class="form-label">Nit</label>
                                    <input type="text" class="form-control" placeholder="# Nit" id="txtNitE" name="txtNitE" />
                                </div>
                                <div class="col-md-9">
                                    <label class="form-label">Nombre del Cliente<span class="text-danger"">*</span></label>
                                    <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombreE" name="txtNombreE" required />
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmailE" name="txtEmailE"  />
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">Direccion</label>
                                    <input type="text" class="form-control" placeholder="Coloque una direccion" id="txtDireccionE" name="txtDireccionE"  />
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
        </div>
        <div class="modal fade" id="taxes-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Impuestos Aplicar</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form  method="POST" action="{{ route('client_update') }}">
                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <input type="hidden" name="txtIdImp" id="txtIdImp" required>
                                    <label class="form-label">Nombre del Cliente</label>
                                    <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombreImp" disable />
                                </div>
                                <div class="col-md-12" id="modal_taxes">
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
                    <h4 class="page-main-title m-0">Cliente</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Facturacion</a></li>
                        <li class="breadcrumb-item active">Cliente</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Clientes</h4>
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
                                        <th class="text-center" width="100">Nit</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Direccion</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_identi_tbl_{{ $data->id }}" value="{{ $data->identi }}">
                                            <input type="hidden" id="txt_name_tbl_{{ $data->id }}" value="{{ $data->name }}">
                                            <input type="hidden" id="txt_phone_tbl_{{ $data->id }}" value="{{ $data->phone }}">
                                            <input type="hidden" id="txt_address_tbl_{{ $data->id }}" value="{{ $data->address }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                                            <td class="text-center">{{ $data->identi }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td>{{ $data->adreess }}</td>
                                            <td class="text-center">
                                                @if($data->state == 1)
                                                    <span class="badge badge-label badge-soft-success">Activo</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-danger">Inactivo</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div id="table_taxes_{{ $data->id }}" class="display_none">
                                                    <table data-tables="basic" class="table table-bordered dt-responsive align-middle mb-0">
                                                        <thead class="thead-sm text-uppercase fs-xxs">
                                                            <th>Impuesto</th>
                                                            <th class="text-center" width="70">%</th>
                                                            <th class="text-center" width="100">Estado</th>
                                                            <th class="text-center" width="50">Accion</th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($taxes as $t)
                                                                <?php $swT = true; $idDel = 0; ?>
                                                                @foreach($taxesNot as $tn)
                                                                    @if($tn->idTaxes == $t->id && $data->id == $tn->idClient)
                                                                        <?php $swT = false;  $idDel = $tn->idNot ?>
                                                                    @endif
                                                                @endforeach
                                                                @if(!$swT) <!-- Excluir -->
                                                                    <tr>
                                                                        <td>{{ $t->name }}</td>
                                                                        <td class="text-center" width="70">{{ $t->percentage }} %</td>
                                                                        <td class="text-center" width="100">
                                                                            <span class="badge badge-label badge-soft-warning">Excluir</span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a data-bs-placement="top" title="Activar" onclick="disableTaxes({{ $idDel }},1,0,0)" class="text-success cursor_pointer"> <i class="fa-regular fa-thumbs-up"></i> </a>
                                                                        </td>
                                                                    </tr>
                                                                @else
                                                                    <tr>
                                                                        <td>{{ $t->name }}</td>
                                                                        <td class="text-center" width="70">{{ $t->percentage }} %</td>
                                                                        <td class="text-center" width="100">
                                                                            <span class="badge badge-label badge-soft-info">Aplicar</span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a data-bs-placement="top" title="Desactivar" onclick="disableTaxes(0,2,{{ $t->id }},{{ $data->id }})" class="text-danger cursor_pointer" data-bs-trigger="hover"> <i class="fa-regular fa-thumbs-down"></i> </a>
                                                                        </td>
                                                                    </tr>
                                                                    
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex justify-content-center gap-1">
                                                    @if($data->state == 1)
                                                        <a data-bs-placement="top" title="Impuestos a excluir" onclick="getTaxes({{$data->id}})" class="text-warning cursor_pointer" data-bs-toggle="modal" data-bs-target="#taxes-modal" data-bs-trigger="hover" ><i class="fa-solid fa-ban"></i></a>
                                                        <a data-bs-placement="top" title="Editar" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"><i class="fa-regular fa-pen-to-square"></i></a>
                                                        <a data-bs-placement="top" title="Desactivar" onclick="disableData({{$data->id}},2)" class="text-danger cursor_pointer"> <i class="fa-regular fa-thumbs-down"></i> </a>
                                                    @else
                                                        <a data-bs-placement="top" title="Eliminar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        <a data-bs-placement="top" title="Activar" onclick="disableData({{$data->id}},1)" class="text-success cursor_pointer"> <i class="fa-regular fa-thumbs-up"></i> </a>
                                                    @endif
                                                </div>
                                            </td>
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('client_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('client_change') }}">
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

        <form id="form_taxes_client" method="POST" action="{{ route('client_taxes') }}">
            {{ csrf_field() }}
            <input type="hidden" name="txtIdT" id="txtIdT">
            <input type="hidden" name="txtState" id="txtState">
            <input type="hidden" name="txtIdTax" id="txtIdTax">
            <input type="hidden" name="txtIdCli" id="txtIdCli">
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
            $('#txtNitE').val($('#txt_identi_tbl_'+id).val());
            $('#txtNombreE').val($('#txt_name_tbl_'+id).val());
            $('#txtEmailE').val($('#txt_phone_tbl_'+id).val());
            $('#txtDireccionE').val($('#txt_address_tbl_'+id).val());
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
        }

        function getTaxes(id){
            $('#txtIdImp').val(id);
            $('#txtNombreImp').val($('#txt_name_tbl_'+id).val());

            var origen = document.getElementById('table_taxes_'+id);
            var destino = document.getElementById('modal_taxes');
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
        function filtrarTablaImpuestosClientes(filtro) {
            let tabla = document.getElementById("tableClientTaxes");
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