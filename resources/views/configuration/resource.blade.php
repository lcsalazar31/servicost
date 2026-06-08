@extends('layouts.app')

@section('content-head')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.15/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
@endsection

@section('content')

    <div class="modal modal-primary fade bs-modal-lg-primary" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" style="display: none">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form class="form-material" method="POST" action="{{ route('conf_resource_store') }}">
                    {{ csrf_field() }}
                    <div class="modal-header text-inverse">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h5 class="modal-title" id="myLargeModalLabel2">Agregar Informacion</h5>
                    </div>
                    <div class="modal-body" >
                        <div class="row" style="padding: 20px;">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" placeholder="Por favor coloque la identificacion" type="number" name="txtIdentificacion" required>
                                            <label for="l30">Identificacion del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" placeholder="Por favor coloque un nombre" type="text" name="txtNombre" required>
                                            <label for="l30">Nombre del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" placeholder="Por favor coloque un apellido" type="text" name="txtApellido" required>
                                            <label for="l30">Apellido del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" placeholder="Por favor coloque un telefono" type="text" name="txtTelefono">
                                            <label for="l30">Telefono del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" placeholder="Por favor coloque un email" type="email" name="txtEmail">
                                            <label for="l30">Email del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" type="checkbox" name="txtEsTecnico">
                                            <label for="l38">Es Tecnico?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" type="checkbox" name="txtEsTransporte">
                                            <label for="l38">Es Transporte?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" id="l30" type="checkbox" name="txtEsAdministrativo">
                                            <label for="l38">Es Administrativo?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-rounded ripple text-left">Guardar</button> 
                        <button type="button" class="btn btn-danger btn-rounded ripple text-left" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal modal-primary fade bs-modal-lg-primary-edit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" style="display: none">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form class="form-material" method="POST" action="{{ route('conf_resource_update') }}">
                    {{ csrf_field() }}
                    <div class="modal-header text-inverse">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title" id="myLargeModalLabel2">Editar Informacion</h5>
                    </div>
                    <div class="modal-body" >
                        <div class="row" style="padding: 20px;">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="hidden" name="txtIdE" id="txtIdE">
                                            <input class="form-control" placeholder="Por favor coloque la identificacion" type="number" name="txtIdentificacionE" id="txtIdentificacionE" required>
                                            <label for="l30">Identificacion del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" placeholder="Por favor coloque un nombre" type="text" name="txtNombreE" id="txtNombreE"required>
                                            <label for="l30">Nombre del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" placeholder="Por favor coloque un apellido" type="text" name="txtApellidoE" id="txtApellidoE" required>
                                            <label for="l30">Apellido del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" placeholder="Por favor coloque un telefono" type="text" name="txtTelefonoE" id="txtTelefonoE">
                                            <label for="l30">Telefono del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control" placeholder="Por favor coloque un email" type="email" name="txtEmailE" id="txtEmailE">
                                            <label for="l30">Email del Recurso</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" type="checkbox" name="txtEsTecnicoE" id="txtEsTecnicoE">
                                            <label for="l38">Es Tecnico?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" type="checkbox" name="txtEsTransporteE" id="txtEsTransporteE">
                                            <label for="l38">Es Transporte?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" type="checkbox" name="txtEsAdministrativoE" id="txtEsAdministrativoE">
                                            <label for="l38">Es Administrativo?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-rounded ripple text-left">Guardar</button> 
                        <button type="button" class="btn btn-danger btn-rounded ripple text-left" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

     <main class="main-wrapper clearfix">
        <div class="row page-title clearfix">
            <div class="page-title-left">
                <b>
                    <p class="page-title-description mr-0 d-none d-md-inline-block">Configuración / </p>
                    <p class="page-title-description mr-0 d-none d-md-inline-block">Servicio / </p>
                    <p class="page-title-description mr-0 d-none d-md-inline-block">Recursos </p>
                </b>
            </div>
            <div class="page-title-right d-none d-sm-inline-flex">
                <ol class="breadcrumb">
                    <button data-toggle="modal" data-target=".bs-modal-lg-primary" type="button" class="btn btn-sm btn-twitter ripple"><i class="social-icons list-icon">addme</i> Nuevo Recurso</button>
                </ol>
            </div>
        </div>
        <!-- =================================== -->
        <!-- Different data widgets ============ -->
        <!-- =================================== -->
        <div class="widget-list">
            <div class="row">
                <div class="col-md-12 widget-holder">
                    <div class="widget-bg">
                        <div class="widget-heading clearfix">
                            <h5>Listado de Recursos</h5>
                        </div>
                        <!-- /.widget-heading -->
                        <div class="widget-body clearfix">
                            <table id="datatable" class="table table-sm table-responsive table-bordered">
                                <thead>
                                    <tr class="thead-inverse bg-primary">
                                        <th class="text-center" width="100">IDENTIFICACION</th>
                                        <th>NOMBRE</th>
                                        <th>TELEFONO</th>
                                        <th>EMAIL</th>
                                        <th class="text-center" width="100">TECNICO</th>
                                        <th class="text-center" width="100">TRANSPORTE</th>
                                        <th class="text-center" width="100">ADMINISTRATIVO</th>
                                        <th class="text-center" width="100">ESTADO</th>
                                        <th class="text-center" width="150">ACCION</th>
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
                                                    <span class="badge badge-success py-1 px-2">SI</span>
                                                @else
                                                    <span class="badge badge-default py-1 px-2">NO</span>
                                                @endif
                                            </td>
                                             <td class="text-center">@if($data->isTransport == 'on')
                                                    <span class="badge badge-success py-1 px-2">SI</span>
                                                @else
                                                    <span class="badge badge-default py-1 px-2">NO</span>
                                                @endif
                                            </td>
                                             <td class="text-center">@if($data->isAdministrative == 'on')
                                                    <span class="badge badge-success py-1 px-2">SI</span>
                                                @else
                                                    <span class="badge badge-default py-1 px-2">NO</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($data->state == 1)
                                                    <span class="badge badge-success py-1 px-2">Activo</span>
                                                @else
                                                    <span class="badge badge-info py-1 px-2">Inactivo</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-circle btn-sm btn-outline-primary" onclick="getData({{$data->id}})" data-toggle="modal" data-target=".bs-modal-lg-primary-edit"><i class="material-icons md-18">mode_edit</i></button>
                                                <button class="btn btn-circle btn-sm btn-outline-danger" onclick="deleteData({{$data->id}})"><i class="material-icons md-18">clear</i></button>
                                                @if($data->state == 1)
                                                    <button class="btn btn-circle btn-sm btn-outline-info" onclick="disableData({{$data->id}},2)"><i class="fa fa-thumbs-o-down"></i></button>
                                                @else
                                                    <button class="btn btn-circle btn-sm btn-outline-success" onclick="disableData({{$data->id}},1)"><i class="fa fa-thumbs-o-up"></i></button>
                                                @endif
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
                        <!-- /.widget-body -->
                    </div>
                    <!-- /.widget-bg -->
                </div>
                <!-- /.widget-holder -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.widget-list -->
    </main>
@endsection

@section('content-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.15/js/jquery.dataTables.min.js"></script>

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