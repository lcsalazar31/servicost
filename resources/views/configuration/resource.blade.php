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
                            <h4 class="modal-title" id="myLargeModalLabel">Agregar Recurso</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_resource_store') }}">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Identificacion del Recurso</label>
                                        <input type="number" class="form-control" placeholder="# Identificacion" id="txtIdentificacion" name="txtIdentificacion" required />
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Nombre del Recurso</label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombre" name="txtNombre" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Apellido del Recurso</label>
                                        <input type="text" class="form-control" placeholder="Coloque un apellido" id="txtApellido" name="txtApellido" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Telefono</label>
                                        <input type="text" class="form-control" placeholder="Coloque un telefono" id="txtTelefono" name="txtTelefono" />
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmail" name="txtEmail" />
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsTecnico" name="txtEsTecnico" />
                                            <label class="form-check-label" for="checkInline1">Es Tecnico?</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsTransporte" name="txtEsTransporte"/>
                                            <label class="form-check-label" for="checkInline2">Es Transporte?</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsAdministrativo" name="txtEsAdministrativo"/>
                                            <label class="form-check-label" for="checkInline2">Es Administrativo?</label>
                                        </div>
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
                            <h4 class="modal-title" id="myLargeModalLabel">Editar Recurso</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_resource_update') }}">
                            {{ csrf_field() }}  
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <input type="hidden" name="txtIdE" id="txtIdE">
                                        <label class="form-label">Identificacion del Recurso</label>
                                        <input type="number" class="form-control" placeholder="# Identificacion" id="txtIdentificacionE" name="txtIdentificacionE" required />
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Nombre del Recurso</label>
                                        <input type="text" class="form-control" placeholder="Coloque un nombre" id="txtNombreE" name="txtNombreE" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Apellido del Recurso</label>
                                        <input type="text" class="form-control" placeholder="Coloque un apellido" id="txtApellidoE" name="txtApellidoE" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Telefono</label>
                                        <input type="text" class="form-control" placeholder="Coloque un telefono" id="txtTelefonoE" name="txtTelefonoE" />
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" placeholder="Coloque un email" id="txtEmailE" name="txtEmailE" />
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsTecnicoE" name="txtEsTecnicoE" />
                                            <label class="form-check-label" for="checkInline1">Es Tecnico?</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsTransporteE" name="txtEsTransporteE"/>
                                            <label class="form-check-label" for="checkInline2">Es Transporte?</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" class="form-check-input" id="txtEsAdministrativoE" name="txtEsAdministrativoE"/>
                                            <label class="form-check-label" for="checkInline2">Es Administrativo?</label>
                                        </div>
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
                    <h4 class="page-main-title m-0">Recursos</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Configuración</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Servicio</a></li>
                        <li class="breadcrumb-item active">Recursos</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Recursos</h4>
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
                                        <th class="text-center" width="100">Identificacion</th>
                                        <th>Nombre</th>
                                        <th>Telefono</th>
                                        <th>Email</th>
                                        <th class="text-center" width="100">Tecnico</th>
                                        <th class="text-center" width="100">Transporte</th>
                                        <th class="text-center" width="100">Administrativo</th>
                                        <th class="text-center" width="100">Estado</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                        <input type="hidden" id="txt_identi_tbl_{{ $data->id }}" value="{{ $data->identi }}">
                                            <input type="hidden" id="txt_firstname_tbl_{{ $data->id }}" value="{{ $data->firstname }}">
                                            <input type="hidden" id="txt_lastname_tbl_{{ $data->id }}" value="{{ $data->lastname }}">
                                            <input type="hidden" id="txt_phone_tbl_{{ $data->id }}" value="{{ $data->phone }}">
                                            <input type="hidden" id="txt_email_tbl_{{ $data->id }}" value="{{ $data->email }}">
                                            <input type="hidden" id="txt_tecnical_tbl_{{ $data->id }}" value="{{ $data->isTecnical }}">
                                            <input type="hidden" id="txt_transport_tbl_{{ $data->id }}" value="{{ $data->isTransport }}">
                                            <input type="hidden" id="txt_administrative_tbl_{{ $data->id }}" value="{{ $data->isAdministrative }}">

                                            <td class="text-center">{{ $data->identi }}</td>
                                            <td>{{ $data->firstname }} {{ $data->lastname }}</td>
                                            <td>{{ $data->phone }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td class="text-center">@if($data->isTecnical == 'on')
                                                    <span class="badge badge-label badge-soft-primary">SI</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-warning">NO</span>
                                                @endif
                                            </td>
                                             <td class="text-center">@if($data->isTransport == 'on')
                                                    <span class="badge badge-label badge-soft-primary">SI</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-warning">NO</span>
                                                @endif
                                            </td>
                                             <td class="text-center">@if($data->isAdministrative == 'on')
                                                    <span class="badge badge-label badge-soft-primary">SI</span>
                                                @else
                                                    <span class="badge badge-label badge-soft-warning">NO</span>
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
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('conf_resource_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('conf_resource_change') }}">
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
            $('#txtIdentificacionE').val($('#txt_identi_tbl_'+id).val());
            $('#txtNombreE').val($('#txt_firstname_tbl_'+id).val());
            $('#txtApellidoE').val($('#txt_lastname_tbl_'+id).val());
            $('#txtPhoneE').val($('#txt_phone_tbl_'+id).val());
            $('#txtEmailE').val($('#txt_email_tbl_'+id).val());
            if($('#txt_tecnical_tbl_'+id).val() == 'on'){ $('#txtEsTecnicoE').prop('checked', true);
            }else{ $('#txtEsTecnicoE').prop('checked', false); }

            if($('#txt_transport_tbl_'+id).val() == 'on'){ $('#txtEsTransporteE').prop('checked', true);
            }else{ $('#txtEsTransporteE').prop('checked', false); }

            if($('#txt_administrative_tbl_'+id).val() == 'on'){ $('#txtEsAdministrativoE').prop('checked', true);
            }else{ $('#txtEsAdministrativoE').prop('checked', false); }
        }
    </script>
@endsection