@extends('layouts.app')

@section('content-head')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.15/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
@endsection

@section('content')

    <div class="modal modal-primary fade bs-modal-lg-primary" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" style="display: none">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form class="form-material" method="POST" action="{{ route('conf_typeservice_store') }}">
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
                                            <input class="form-control" id="l30" placeholder="Por favor coloque un nombre" type="text" name="txtNombre" required>
                                            <label for="l30">Nombre del Tipo de Servicio</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form-control" id="l38" rows="3"  placeholder="Por favor coloque una observacion" name="txtObservacion"></textarea>
                                            <label for="l38">Observacion</label>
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
                <form class="form-material" method="POST" action="{{ route('conf_typeservice_update') }}">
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
                                            <input type="hidden" name="txtIdE" id="txtIdE" required>
                                            <input class="form-control" placeholder="Por favor coloque un nombre" type="text" name="txtNombreE" id="txtNombreE" required>
                                            <label>Nombre del Tipo de Servicio</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" placeholder="Por favor coloque una observacion" name="txtObservacionE" id="txtObservacionE"></textarea>
                                            <label>Observacion</label>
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
                    <p class="page-title-description mr-0 d-none d-md-inline-block">Tipos de Servicio </p>
                </b>
            </div>
            <div class="page-title-right d-none d-sm-inline-flex">
                <ol class="breadcrumb">
                    <button data-toggle="modal" data-target=".bs-modal-lg-primary" type="button" class="btn btn-sm btn-twitter ripple"><i class="social-icons list-icon">addme</i> Nuevo Tipo</button>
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
                            <h5>Listado de Tipos de Servicios</h5>
                        </div>
                        <!-- /.widget-heading -->
                        <div class="widget-body clearfix">
                            <table id="datatable" class="table table-sm table-responsive table-bordered">
                                <thead>
                                    <tr class="thead-inverse bg-primary">
                                        <th class="text-center" width="100">ID</th>
                                        <th>NOMBRE</th>
                                        <th class="text-center" width="100">ESTADO</th>
                                        <th class="text-center" width="150">ACCION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_name_tbl_{{ $data->id }}" value="{{ $data->name }}">
                                            <input type="hidden" id="txt_comment_tbl_{{ $data->id }}" value="{{ $data->comment }}">
                                            <td class="text-center">{{ str_pad($data->id, 3, 0, STR_PAD_LEFT) }}</td>
                                            <td>{{ $data->name }}</td>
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
                                            <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('conf_typeservice_delete') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                            </form>
                                            <form id="form_change_{{ $data->id }}" method="POST" action="{{ route('conf_typeservice_change') }}">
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
            document.getElementById("txtNombreE").focus();
            $('#txtObservacionE').val($('#txt_comment_tbl_'+id).val());
        }
    </script>
@endsection