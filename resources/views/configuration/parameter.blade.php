@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    <div class="content-page">
        <!--  Editar Parametros -->
            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Parametro General</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_parameter_update') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <input type="hidden" name="txtIdE" id="txtIdE">
                                        <input type="hidden" name="txtType" id="txtType">
                                        <label class="form-label">Nombre del Parametro</label>
                                        <input type="text" class="form-control" id="txtNombre" name="txtNombre" required readonly/>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Valor del Parametro</label>
                                        <input type="number" class="form-control" id="txtValorNum" name="txtValorNum" required value="0"/>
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
            <div class="modal fade" id="adicional-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Configuracion de Horario Adicional</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_parameter_add_update') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <table class="table table-bordered dt-responsive align-middle mb-0">
                                        <thead class="thead-sm text-uppercase fs-xxs">
                                            <tr>
                                                <th>Dia</th>
                                                <th>Hora Inicial</th>
                                                <th>Hora Final</th>
                                                <th>Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas_pa as $data)
                                                <tr>
                                                    <th>{{ $data->name }}</th>
                                                    <td><input type="time" class="form-control" name="txtHoraIni_{{ $data->id }}" value="{{ $data->ini }}"/></td>
                                                    <td><input type="time" class="form-control" name="txtHoraFin_{{ $data->id }}" value="{{ $data->end }}"/></td>
                                                    <td><input type="number" class="form-control" name="txtValor_{{ $data->id }}" value="{{ $data->value }}"/></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
            <div class="modal fade" id="festivo-modal" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Parametro General</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form  method="POST" action="{{ route('conf_parameter_store') }}">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Fecha del Festivo </label>
                                        <input type="date" class="form-control" id="txtDate" name="txtDate" required/>
                                    </div>
                                </div><br>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered dt-responsive align-middle mb-0">
                                            <thead class="thead-sm text-uppercase fs-xxs">
                                                <tr>
                                                    <th>Dia</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($datas_fe as $data)
                                                    <tr>
                                                        <td>{{ $data->date }}</td>
                                                        <td class="text-center">
                                                            <a data-bs-placement="top" title="Eliminar" onclick="deleteData({{$data->id}})" class="text-danger cursor_pointer"> <i class="fa-solid fa-trash-can"></i> </a>
                                                        </td>
                                                    </tr>
                                                    <form id="form_delete_{{ $data->id }}" method="POST" action="{{ route('conf_parameter_delete') }}">
                                                        {{ csrf_field() }}
                                                        <input type="hidden" name="txtIdD" value="{{ $data->id }}">
                                                    </form>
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
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        <!-- /.modal -->
       
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Parametros Generales</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Configuración</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">General</a></li>
                        <li class="breadcrumb-item active">Parametros Generales</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <h4 class="card-title">Listado de Parametros</h4>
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
                                        <th class="text-center" width="100">Valor</th>
                                        <th class="text-center" width="100">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas as $data)
                                        <tr>
                                            <input type="hidden" id="txt_name_tbl_{{ $data->id }}" value="{{ $data->name }}">
                                            <input type="hidden" id="txt_value_tbl_{{ $data->id }}" value="{{ $data->value }}">
                                            <input type="hidden" id="txt_type_tbl_{{ $data->id }}" value="{{ $data->type }}">
                                            <td class="text-center">{{ str_pad($data->id, 3, 0, STR_PAD_LEFT) }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td class="text-center">
                                                @if($data->type == 1)
                                                    $ {{ number_format($data->value, 2, '.', ',') }}
                                                @elseif($data->type == 2)
                                                    
                                                @elseif($data->type == 3)
                                                    {{ $data->value }} %
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($data->type == 2)
                                                    <a data-bs-placement="top" title="Editar Parametro" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#adicional-modal"> <i class="fa-solid fa-code-commit"></i> </a>
                                                @elseif($data->type == 4)
                                                    <a data-bs-placement="top" title="Editar Parametro" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#festivo-modal"> <i class="fa-solid fa-code-commit"></i> </a>
                                                @else
                                                    <a data-bs-placement="top" title="Editar Parametro" onclick="getData({{$data->id}})" class="text-primary cursor_pointer" data-bs-toggle="modal" data-bs-target="#edit-modal"> <i class="fa-solid fa-code-commit"></i> </a>
                                                @endif
                                            </td>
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
         
        function getData(id){
            $('#txtIdE').val(id);
            $('#txtNombre').val($('#txt_name_tbl_'+id).val());
            $('#txtType').val($('#txt_type_tbl_'+id).val());

            $('#txtValorNum').val($('#txt_value_tbl_'+id).val());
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
    </script>
@endsection