@extends('layouts.app')

<?php
    $totaInv = 0; $totaSer = 0;
    foreach ($invoices as $i) { $totaInv += $i->cont; }
    foreach ($services as $i) { $totaSer += $i->cont; }
    $total_i = count($insureds);
    $total_s = count($shoppings);
?>

@section('content')
    <div class="content-page">
        <div class="container-fluid">
            <div class="page-title-head d-flex align-items-center">
                <div class="flex-grow-1">
                    <h4 class="page-main-title m-0">Dashboards</h4>
                </div>
            </div>

            <div class="row row-cols-xxl-4 row-cols-md-2 row-cols-1">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="avatar fs-60 avatar-img-size flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-24">
                                        <i data-lucide="server"></i>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-2 fw-normal">{{ $totaSer }}</h3>
                                    <p class="mb-0 text-muted"><span>Total Servicios</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="avatar fs-60 avatar-img-size flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle text-success rounded-circle fs-24">
                                        <i data-lucide="receipt"></i>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-2 fw-normal"><span>{{ $totaInv }}</span></h3>
                                    <p class="mb-0 text-muted"><span>Total Facturas</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="avatar fs-60 avatar-img-size flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle text-info rounded-circle fs-24">
                                        <i data-lucide="users"></i>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-2 fw-normal">{{ $total_i }}</h3>
                                    <p class="mb-0 text-muted"><span>Total Asegurados</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="avatar fs-60 avatar-img-size flex-shrink-0">
                                    <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-24">
                                        <i data-lucide="shopping-bag"></i>
                                    </span>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-2 fw-normal">{{ $total_s }}</h3>
                                    <p class="mb-0 text-muted"><span>Total Compras</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-6">
                    <div data-table data-table-rows-per-page="7" class="card">
                        <div class="card-header justify-content-between align-items-center border-dashed">
                            <h4 class="card-title mb-0">Estados de Servicios</h4>
                        </div>

                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table data-tables="basic" class="table table-bordered dt-responsive align-middle mb-0">
                                    <thead class="thead-sm text-uppercase fs-xxs">
                                        <tr>
                                            <th>Estado</th>
                                            <th width="50"></th>
                                            <th class="text-center" width="100">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($services as $data)
                                            <tr>
                                                <td>{{ $data->name }}</td>
                                                <td class="text-center" ><i style="color: {{ $data->color }};" class="fa-solid fa-circle"></i></td>
                                                <td class="text-center" width="100">{{ $data->cont }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- end table-responsive-->
                        </div>
                        <!-- end card-body-->
                    </div>
                    <!-- end card-->
                </div>
                <div class="col-xxl-6">
                    <div data-table data-table-rows-per-page="7" class="card">
                        <div class="card-header justify-content-between align-items-center border-dashed">
                            <h4 class="card-title mb-0">Estados de Facturas</h4>
                        </div>

                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table data-tables="basic" class="table table-bordered dt-responsive align-middle mb-0">
                                    <thead class="thead-sm text-uppercase fs-xxs">
                                        <tr>
                                            <th>Estado</th>
                                            <th width="50"></th>
                                            <th class="text-center" width="100">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($invoices as $data)
                                            <tr>
                                                <td>{{ $data->name }}</td>
                                                <td class="text-center" ><i style="color: {{ $data->color }};" class="fa-solid fa-circle"></i></td>
                                                <td class="text-center" width="100">{{ $data->cont }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- end table-responsive-->
                        </div>
                        <!-- end card-body-->
                    </div>
                    <!-- end card-->
                </div>
                <!-- end col-->
            </div>
            <!-- end row-->

        </div>
        <!-- container -->

        

    </div>
@endsection

@section('content-script')
    <script type="text/javascript">
        document.getElementById("li_inicio").classList.add("active");
        
        document.getElementById("li_configuracion").classList.remove("active");
    </script>
@endsection
