@extends('layouts.app')

@section('content-head')
    <!-- Datatables css -->
    <link href="{{ asset('src/plugins/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<?php
    function sql_like($texto, $patron) {
        // Convertir el patrón SQL a una expresión regular
        $regex = preg_quote($patron, '/');
    
        // Reemplazar comodines SQL
        $regex = str_replace(
            ['%', '_'],
            ['.*', '.'],
            $regex
        );
    
        return preg_match('/^' . $regex . '$/iu', $texto) === 1;
    }
?>
    <div class="content-page">
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Servicios</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Servicios</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('service_inicio') }}">Gestion de Servicios</a></li>
                        <li class="breadcrumb-item active">Detalle del Servicio</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header card-tabs d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="card-title">Autorizacion: {{ $dataIns_authorization }}</h4>
                            </div>
                            <ul class="nav nav-tabs card-header-tabs nav-bordered">
                                <?php $f = 1; 
                                
                                ?>
                                @foreach($datasServ as $data)
                                    <?php
                                        if($f == 1){ $cl_active = 'active'; $f++;
                                        }else{ $cl_active = ''; }
                                    ?>

                                    <li class="nav-item">
                                        <a href="#data_v{{ $data->visit }}" data-bs-toggle="tab" aria-expanded="false" class="nav-link {{ $cl_active }}">
                                            <i data-lucide="circle-user-round" class="d-md-none d-block fs-lg"></i>
                                            <span class="d-none d-md-block fw-bold">{{ $data->date }} | v{{ $data->visit }}</span>
                                        </a>
                                    </li>
                                @endforeach                                
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content">
                                <?php $f = 1; ?>
                                @foreach($datasServ as $data)
                                    <?php
                                        if($f == 1){ $cl_active = 'show active'; $f++;
                                        }else{ $cl_active = ''; }

                                        //Variables
                                        $serv_add = 0; $serv_add_tec = 0;
                                        $adicional = 0; $fest = '';
                                        $p_ini = ''; $p_end = ''; $p_value = 0;

                                        //Obtenemos detalle de la fecha
                                        //validamos si es festivo
                                        foreach ($param_fes as $fes) {
                                            if($fes->date == $data->date){
                                                $fest = ' - Festivo';
                                            }
                                        }
                                        $dia = $carbon::parse($data->date)->dayOfWeek;
                                        if($fest == ''){
                                            //Detalle de la fecha
                                            foreach ($param_add as $adc) {
                                                if($adc->id == $dia){
                                                    $p_ini   = $adc->ini;
                                                    $p_end   = $adc->end;
                                                    $p_value = $adc->value;
                                                }
                                            }

                                            //cruzamos la informacion para saber si es fectivo
                                            //Saber si se esta dentro del rango
                                            if($p_ini == '00:00' && $p_end == '12:00'){  $adicional = 1;
                                            }else{
                                                $hora = $carbon::parse($data->time);
                                                $horaInicioAdicional = $carbon::parse($p_ini);
                                                $horaFinAdicional = $carbon::parse($p_end);
                                                if ($hora < $horaInicioAdicional || $hora > $horaFinAdicional) { $adicional = 1;
                                                } else { $adicional = 0; }
                                            }
                                        }else{//valor a pagar cuando es fectivo
                                            $adicional = 1;
                                            foreach ($param_add as $adc) {
                                                if($adc->id == 7){
                                                    $p_value = $adc->value;
                                                }
                                            }
                                        }

                                    ?>
                                    <div class="tab-pane {{ $cl_active }}" id="data_v{{ $data->visit }}">
                                        <form>
                                            <h5 style="background-color: #313a46 !important; color: white;" class="mb-3 text-uppercase bg-light-subtle p-1 border-dashed border rounded border-light d-flex justify-content-center align-items-center gap-1">
                                                Informacion del Cliente
                                            </h5>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Nombre</label> 
                                                        <input type="text" class="form-control" value="{{ $data->insured_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Telefono</label> 
                                                        <input type="text" class="form-control" value="{{ $data->insured_phone }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Direccion</label> 
                                                        <input type="text" class="form-control" value="{{ $data->insured_address }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Ciudad</label> 
                                                        <input type="text" class="form-control" value="{{ $data->insured_city }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                            </div>

                                            <h5 style="background-color: #313a46 !important; color: white;" class="mb-3 text-uppercase bg-light-subtle p-1 border-dashed border rounded border-light d-flex justify-content-center align-items-center gap-1">
                                                Informacion del Servicio
                                                <span class="badge badge-success py-1 px-2" style="background-color: {{ $data->state_color }}; color: {{ $data->state_text_color }};">{{ $data->state_name }} </span>
                                            </h5>
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Visita</label>
                                                        <input type="text" class="form-control" value="{{ $data->visit }}" placeholder="..."  disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Fecha</label>
                                                        <input type="text" class="form-control" value="{{ $data->date }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Hora</label>
                                                        <input type="text" class="form-control" value="{{ $data->time }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Dia Semana</label>
                                                        <?php
                                                            switch ($dia) {
                                                                case 0: $diaNombre = 'Domingo'; break;
                                                                case 1: $diaNombre = 'Lunes'; break;
                                                                case 2: $diaNombre = 'Martes'; break;
                                                                case 3: $diaNombre = 'Miercoles'; break;
                                                                case 4: $diaNombre = 'Jueves'; break;
                                                                case 5: $diaNombre = 'Viernes'; break;
                                                                case 6: $diaNombre = 'Sabado'; break;
                                                            }
                                                        ?>
                                                        <input type="text" class="form-control" value="{{ $diaNombre }} {{ $fest }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Valor Adicional</label>
                                                        <input type="text" class="form-control" value="$ {{ number_format($p_value, 2, '.', ',') }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Tipo</label>
                                                        <input type="text" class="form-control" value="{{ $data->type_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Clase</label>
                                                        <input type="text" class="form-control" value="{{ $data->class_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Aseguradora</label> 
                                                        <input type="text" class="form-control" value="{{ $data->insurances_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Servicio</label> 
                                                        <input type="text" class="form-control" value="{{ $data->service_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Recurso</label> 
                                                        <input type="text" class="form-control" value="{{ $data->resources_firstname }} {{ $data->resources_lastname }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Vehiculo</label> 
                                                        <input type="text" class="form-control" value="{{ $data->transporte_firstname }} {{ $data->transporte_lastname }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Km Adicional</label> 
                                                        <input type="text" class="form-control" value="{{ $data->km }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Valor Servicio</label> 
                                                        <input type="text" class="form-control" value="$ {{ number_format($data->price, 2, '.', ',') }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Valor Recurso</label> 
                                                        <input type="text" class="form-control" value="$ {{ number_format($data->price_tec, 2, '.', ',') }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Valor Vehiculo</label> 
                                                        <input type="text" class="form-control" value="$ {{ number_format($data->price_veh, 2, '.', ',') }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Valor Km Adicional</label> 
                                                        <?php
                                                            $valor = $data->km * $value_km;
                                                        ?>
                                                        <input type="text" class="form-control" value="$ {{ number_format($valor, 2, '.', ',') }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Gestor</label> 
                                                        <input type="text" class="form-control" value="{{ $data->manager_firstname }} {{ $data->manager_lastname }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Definicion</label> 
                                                        <input type="text" class="form-control" value="{{ $data->definitions_name }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Diagnostico</label>
                                                        <input type="text" class="form-control" value="@if( $data->IdDiagnosis == 1) Aceptado @else No Aplica @endif" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label for="" class="form-label">Responsable</label> 
                                                        <input type="text" class="form-control" value="{{ $data->responsible_firstname }} {{ $data->responsible_lastname }}" placeholder="..." disabled/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <!-- Servicios Adicionales -->
                                                <div class="col-md-4">
                                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableServiceAdd">
                                                        <thead class="thead-sm text-uppercase fs-xxs table-dark">
                                                            <tr>
                                                                <th colspan="3" class="text-center">Servicios Adicionales</th>
                                                            </tr>
                                                            <tr>
                                                                <th>Nombre</th>
                                                                <th class="text-right">Valor</th>
                                                                <th class="text-right">Recurso</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($serv_adici as $sAd)
                                                            @if($sAd->idService == $data->id)
                                                                <?php
                                                                    $serv_add += $sAd->price;
                                                                    $serv_add_tec += $sAd->price_tec;
                                                                ?>
                                                                <tr>
                                                                    <td>{{ $sAd->name }}</td>
                                                                    <td class="text-right">$ {{ number_format($sAd->price, 2, '.', ',') }}</td>
                                                                    <td class="text-right">$ {{ number_format($sAd->price_tec, 2, '.', ',') }}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-3">
                                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableServiceAdd">
                                                        <thead class="thead-sm text-uppercase fs-xxs table-dark">
                                                            <tr>
                                                                <th class="text-center">Recursos Adicionales</th>
                                                            </tr>
                                                            <tr>
                                                                <th>Nombre</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($recu_adici as $sAd)
                                                            @if($sAd->idService == $data->id)
                                                                <tr>
                                                                    <td>{{ $sAd->firstname }} {{ $sAd->lastname }}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <!-- Compras -->
                                                <div class="col-md-5">
                                                    <table class="table table-bordered dt-responsive align-middle mb-0" id="tableServiceAdd">
                                                        <thead class="thead-sm text-uppercase fs-xxs table-dark">
                                                            <tr>
                                                                <th colspan="5" class="text-center">Compras</th>
                                                            </tr>
                                                            <tr>
                                                                <th>Tipo</th>
                                                                <th>Fecha</th>
                                                                <th>N. Factura</th>
                                                                <th>Proveedor</th>
                                                                <th class="text-right">Valor</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($shop_serv as $shop)
                                                                @if($shop->idService == $data->id)
                                                                    <tr>
                                                                        <td class="text-center">
                                                                            @if($shop->type == 1)
                                                                                Gastos
                                                                            @else
                                                                                Materiales
                                                                            @endif
                                                                        </td>
                                                                        <td class="text-center">{{ $shop->date }}</td>
                                                                        <td>{{ $shop->invoice }}</td>
                                                                        <td>{{ $shop->name }}</td>
                                                                        <td class="text-right">$ {{ number_format($shop->total, 2, '.', ',') }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-12">
                                                        <table class="table table-bordered dt-responsive align-middle mb-0" id="tableServiceAdd">
                                                            <thead class="thead-sm text-uppercase fs-xxs table-dark">
                                                                <tr>
                                                                    <th class="text-center" colspan="4">Costos</th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="3">Concepto</th> <th class="text-right">Valor</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    //Definicion de variables para el calculo de los costos
                                                                    $valor_servicio = $data->price;
                                                                    $valor_recurso = $data->price_tec;
                                                                    $valor_vehiculo = $data->price_veh;
                                                                    $valor_km = $data->km;
                                                                    $valor_km_adicional = $valor_km * $value_km;
                                                                    $tec_km = 0;
                                                                    $valor_iva_km = 0;
                                                                    $valor_iva_has = 0;
                                                                ?>
                                                                <tr><th colspan="3">Servicios</th><th class="text-right">$ {{ number_format($valor_servicio + $serv_add, 2, '.', ',') }}</th></tr>
                                                                <tr><th colspan="3">Transporte</th><th class="text-right">$ {{ number_format($valor_vehiculo + $valor_km_adicional, 2, '.', ',') }}</th></tr>
                                                                @if($adicional != 0)
                                                                    <tr>
                                                                        <th colspan="3">Adicional {{ $fest }}</th>
                                                                        <th class="text-right">$ {{ number_format($p_value, 2, '.', ',') }}</th>
                                                                    </tr>
                                                                @endif  
                                                                <tr><th colspan="3">Impuestos</th><td class="text-right"></td></tr>
                                                                @foreach($taxes_serv as $tax)
                                                                    @if($tax->idType == 1 || $tax->idType == -1)
                                                                        <?php
                                                                            $valor_impuesto = ($valor_servicio + $serv_add) * $tax->percentage / 100;
                                                                        ?>
                                                                        <tr>
                                                                            <td></td>
                                                                            <td><i class="text-danger">{{ $tax->name }}<i></td>
                                                                            <td class="text-center"><i class="text-danger">{{ $tax->percentage }}%<i></td>
                                                                            <td class="text-right"><i class="text-danger">$ {{ number_format($valor_impuesto, 2, '.', ',') }}<i></td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                                @foreach($taxes_tran as $tax)
                                                                    <?php
                                                                        $valor_impuesto = ($valor_vehiculo) * $tax->percentage / 100;
                                                                    ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><i class="text-danger">{{ $tax->name }}<i></td>
                                                                        <td class="text-center"><i class="text-danger">{{ $tax->percentage }}%<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($valor_impuesto, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endforeach
                                                                
                                                                <!-- Impuesto Kilometro Adicional -->
                                                                @if($valor_km_adicional != 0)
                                                                    <?php
                                                                        $valor_impuesto = ($valor_km_adicional) * $value_imp_km / 100;
                                                                        $valor_iva_km = ($valor_km_adicional) * $value_iva_km / 100;
                                                                    ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><i class="text-danger">Impuesto Kilometro Adicional<i></td>
                                                                        <td class="text-center"><i class="text-danger">{{ $value_imp_km }}%<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($valor_impuesto, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><i class="text-danger">Iva Kilometro Adicional<i></td>
                                                                        <td class="text-center"><i class="text-danger">{{ $value_iva_km }}%<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($valor_iva_km, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endif

                                                                <!-- Impuesto Horario Adicionale -->
                                                                @if($adicional != 0)
                                                                    <?php
                                                                        $valor_impuesto = ($p_value) * $value_imp_ha / 100;
                                                                        $valor_iva_has = ($p_value) * $value_iva_ha / 100;
                                                                    ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><i class="text-danger">Impuesto Horario Adicional<i></td>
                                                                        <td class="text-center"><i class="text-danger">{{ $value_imp_ha }}%<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($valor_impuesto, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><i class="text-danger">Iva Horario Adicional<i></td>
                                                                        <td class="text-center"><i class="text-danger">{{ $value_iva_ha }}%<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($valor_iva_has, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endif 
                                                                <?php
                                                                    //IMPUESTOS
                                                                        $total_impuesto = 0; $total_impuesto_tran = 0; $total_impuesto_km = 0; $total_impuesto_ha = 0; $total_ha = 0;
                                                                        foreach ($taxes_serv as $tax) {
                                                                            if ($tax->idType == 1 || $tax->idType == -1) {
                                                                                if(!sql_like($tax->name, "%iva%")){
                                                                                    $total_impuesto += ($valor_servicio + $serv_add) * $tax->percentage / 100;
                                                                                }
                                                                            }
                                                                        }
                                                                        foreach ($taxes_tran as $tax) {
                                                                            if(!sql_like($tax->name, "%iva%")){
                                                                                $total_impuesto_tran += ($valor_vehiculo) * $tax->percentage / 100;
                                                                            }
                                                                        }
                                                                        if($valor_km_adicional != 0){
                                                                            $total_impuesto_km += ($valor_km_adicional) * $value_imp_km / 100;
                                                                        }
                                                                        if($adicional != 0){
                                                                            $total_impuesto_ha += ($p_value) * $value_imp_ha / 100;
                                                                        }
                                                                    //

                                                                    //IVA
                                                                        $total_iva = 0;
                                                                        foreach ($taxes_serv as $tax) {
                                                                            if ($tax->idType == 1 || $tax->idType == -1) {
                                                                                if(sql_like($tax->name, "%iva%")){
                                                                                    $total_iva += ($valor_servicio + $serv_add) * $tax->percentage / 100;
                                                                                }
                                                                            }
                                                                        }
                                                                        foreach ($taxes_tran as $tax) {
                                                                            if(sql_like($tax->name, "%iva%")){
                                                                                $total_iva += ($valor_vehiculo) * $tax->percentage / 100;
                                                                            }
                                                                        }
                                                                    //
                                                                ?>
                                                                <tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><b class="">Total Impuestos<b></td>
                                                                        <td class="text-center"></td>
                                                                        <td class="text-right"><b class="">$ {{ number_format($total_impuesto + $total_impuesto_tran + $total_impuesto_km + $total_impuesto_ha, 2, '.', ',') }}<b></td>
                                                                    </tr>
                                                                </tr>
                                                                <tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td><b class="">Total Iva<b></td>
                                                                        <td class="text-center"></td>
                                                                        <td class="text-right"><b class="">$ {{ number_format($total_iva + $valor_iva_km + $valor_iva_has, 2, '.', ',') }}<b></td>
                                                                    </tr>
                                                                </tr>
                                                                <?php $valor_gastos = 0; $valor_materiales = 0; ?>
                                                                @foreach($shop_serv as $sh)
                                                                    @if($sh->idService == $data->id && $sh->type == 1)
                                                                        <?php
                                                                            $valor_gastos += $sh->total;
                                                                        ?>
                                                                    @endif
                                                                    @if($sh->idService == $data->id && $sh->type == 2)
                                                                        <?php
                                                                            $valor_materiales += $sh->total;
                                                                        ?>
                                                                    @endif
                                                                @endforeach
                                                                <tr><th colspan="3">Gastos</th><th class="text-right">$ {{ number_format($valor_gastos, 2, '.', ',') }}</th></tr>
                                                                <tr><th colspan="3">Materiales</th><th class="text-right">$ {{ number_format($valor_materiales, 2, '.', ',') }}</th></tr>
                                                                <tr><th colspan="3">Pago a Terceros</th><td class="text-right"></td></tr>
                                                                <tr>
                                                                    <td></td>
                                                                    <td colspan="2"><i class="text-danger">{{ $data->service_name }}<i></td>
                                                                    <td class="text-right"><i class="text-danger">$ {{ number_format($valor_recurso, 2, '.', ',') }}<i></td>
                                                                </tr>
                                                                @if($valor_vehiculo != 0)
                                                                    <?php $tec_vehi = $valor_vehiculo - $total_impuesto_tran; ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td colspan="2"><i class="text-danger">Transporte<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($tec_vehi, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endif
                                                                @if($valor_km_adicional != 0)
                                                                    <?php $tec_km = ($valor_km_adicional - $total_impuesto_km)/2; ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td colspan="2"><i class="text-danger">Kilometro adicional<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($tec_km, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endif
                                                                @if($adicional != 0)
                                                                    <?php $total_ha = ($p_value - $total_impuesto_ha); ?>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td colspan="2"><i class="text-danger">Horario adicional<i></td>
                                                                        <td class="text-right"><i class="text-danger">$ {{ number_format($total_ha, 2, '.', ',') }}<i></td>
                                                                    </tr>
                                                                @endif
                                                                <?php 
                                                                    $total_pagar_tecn = $valor_recurso + $tec_vehi + $tec_km + $total_ha;

                                                                    //utilidades
                                                                    $servicios = $valor_servicio + $serv_add + $valor_vehiculo + $valor_km_adicional + $p_value;
                                                                    $impuestos = $total_impuesto + $total_impuesto_tran + $total_impuesto_km + $total_impuesto_ha + $valor_gastos + $valor_materiales;

                                                                    $utilidades = $servicios - $impuestos - $total_pagar_tecn;
                                                                ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td colspan="2"><b>Total a Pagar<b></td>
                                                                    <td class="text-right"><b>$ {{ number_format($total_pagar_tecn, 2, '.', ',') }}<b></td>
                                                                </tr>
                                                                <tr class="table-success">
                                                                    <th colspan="3">Utilidades</th>
                                                                    <th class="text-right">$ {{ number_format($utilidades, 2, '.', ',') }}</th></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                        </form>
                                    </div>
                                @endforeach                                
                            </div>
                        </div>

                    </div>
                    <!-- end card-->
                </div>
                <!-- end col-->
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
        document.getElementById("side_li_servic").classList.add("active");
        document.getElementById("services").classList.add("show");
        document.getElementById("services_a_menu").classList.add("active");
        document.getElementById("services_menu").classList.add("active");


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