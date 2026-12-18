@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    <div class="content-page">
        <!--  Modal para agregar un Asegurado -->
            <div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Agregar Asegurado</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('insured_store') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Cedula</label>
                                        <input type="text" class="form-control" placeholder="# Cedula" id="txtCc" name="txtCc"/>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Nombre del Asegurado<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombre" name="txtNombre" required />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Ciudad<span class="text-danger"">*</span></label>
                                        <select class="form-control" name="txtCiudad" id="txtCiudad" placeholder="Seleccione">
                                            <option value="">Seleccione</option>
                                            @foreach($cities as $city)
                                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Direccion<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" placeholder="Coloque una direccion" id="txtDireccion" name="txtDireccion" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Telefono</label>
                                        <input type="text" class="form-control" placeholder="Coloque un email" id="txtTelefono" name="txtTelefono" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmail" name="txtEmail" />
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
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        <!-- /.modal -->

        <!--  Modal para editar un Asegurado -->
            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myLargeModalLabel">Editar Asegurado</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('insured_update') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <input type="hidden" name="txtIdE" id="txtIdE" required>
                                    <div class="col-md-3">
                                        <label class="form-label">Cedula</label>
                                        <input type="text" class="form-control" placeholder="# Cedula" id="txtCcE" name="txtCcE"/>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label">Nombre del Asegurado<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombreE" name="txtNombreE" required />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Ciudad<span class="text-danger"">*</span></label>
                                        <select class="form-control" name="txtCiudadE" id="txtCiudadE" placeholder="Seleccione">
                                            <option value="">Seleccione</option>
                                            @foreach($cities as $city)
                                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Direccion<span class="text-danger"">*</span></label>
                                        <input type="text" class="form-control" placeholder="Coloque una direccion" id="txtDireccionE" name="txtDireccionE" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Telefono</label>
                                        <input type="text" class="form-control" placeholder="Coloque un email" id="txtTelefonoE" name="txtTelefonoE" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmailE" name="txtEmailE" />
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
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        <!-- /.modal -->
     
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Asegurados</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Servicios</a></li>
                        <li class="breadcrumb-item active">Asegurados</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Asegurados</h4>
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
                                        <th class="text-center" width="100">Cedula</th>
                                        <th>Nombre</th>
                                        <th>Telefono</th>
                                        <th>Email</th>
                                        <th>Direccion</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_identi_tbl_{{ $data->id }}" value="{{ $data->cc }}">
                                            <input type="hidden" id="txt_name_tbl_{{ $data->id }}" value="{{ $data->name }}">
                                            <input type="hidden" id="txt_city_tbl_{{ $data->id }}" value="{{ $data->idCity }}">
                                            <input type="hidden" id="txt_email_tbl_{{ $data->id }}" value="{{ $data->email }}">
                                            <input type="hidden" id="txt_phone_tbl_{{ $data->id }}" value="{{ $data->phone }}">
                                            <input type="hidden" id="txt_address_tbl_{{ $data->id }}" value="{{ $data->address }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                                            <td class="text-center">{{ $data->cc }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->phone }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td>{{ $data->address }}</td>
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
            $('#txtCcE').val($('#txt_identi_tbl_'+id).val());
            $('#txtNombreE').val($('#txt_name_tbl_'+id).val());
            $('#txtCiudadE').val($('#txt_city_tbl_'+id).val());
            $('#txtEmailE').val($('#txt_email_tbl_'+id).val());
            $('#txtTelefonoE').val($('#txt_phone_tbl_'+id).val());
            $('#txtDireccionE').val($('#txt_address_tbl_'+id).val());
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
            
        }
    </script>
@endsection