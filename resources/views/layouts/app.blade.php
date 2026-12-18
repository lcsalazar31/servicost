<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>ServiCost | AGH</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="author" content="lcsalazar" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('src/images/favicon.png') }}" />
        @yield('content-head')
        <!-- Theme Config Js -->
        <script src="{{ asset('src/js/config.js') }}"></script>
        <!-- Vendor css -->
        <link href="{{ asset('src/css/vendors.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App css -->
        <link id="app-style" href="{{ asset('src/css/app.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" type="text/css"/>
        <style>
            .cursor_pointer {
                cursor: pointer;
            }
            .text-right{
                text-align: right;
            }
            .mt_5{
                margin-top: 5px;
            }
            .display_none{
                display: none;
            }
            .font_bold{
                font-weight: bold;
            }
        </style>
    </head>

    <body>
        <!-- Begin page -->
        <div class="wrapper">
            <header class="app-topbar">
                <div class="container-fluid topbar-menu">
                    <div class="d-flex align-items-center gap-2">
                        <!-- Topbar Brand Logo -->
                        <div class="logo-topbar">
                            <!-- Logo light -->
                            <a class="logo-light">
                                <span class="logo-lg">
                                    <img src="{{ asset('src/images/logo.png') }}" alt="logo" />
                                </span>
                                <span class="logo-sm">
                                    <img src="{{ asset('src/images/logo-sm.png') }}" alt="small logo" />
                                </span>
                            </a>

                            <!-- Logo Dark -->
                            <a class="logo-dark">
                                <span class="logo-lg">
                                    <img src="{{ asset('src/images/logo-black.png') }}" alt="dark logo" />
                                </span>
                                <span class="logo-sm">
                                    <img src="{{ asset('src/images/logo-sm.png') }}" alt="small logo" />
                                </span>
                            </a>
                        </div>

                        <!-- Sidebar Menu Toggle Button -->
                        <button class="sidenav-toggle-button btn btn-default btn-icon">
                            <i data-lucide="menu"></i>
                        </button>

                        <!-- Horizontal Menu Toggle Button -->
                        <button class="topnav-toggle-button px-2" data-bs-toggle="collapse" data-bs-target="#topnav-menu">
                            <i data-lucide="menu"></i>
                        </button>
                        
                    </div>

                    <div class="d-flex align-items-center gap-2">

                        <div id="fullscreen-toggler" class="topbar-item d-none d-md-flex">
                            <button class="topbar-link" type="button" data-toggle="fullscreen">
                                <i data-lucide="maximize" class="topbar-link-icon"></i>
                                <i data-lucide="minimize" class="topbar-link-icon d-none"></i>
                            </button>
                        </div>

                        <div id="simple-user-dropdown" class="topbar-item nav-user">
                            <div class="dropdown">
                                <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown" href="#!" aria-haspopup="false" aria-expanded="false">
                                    <img src="{{ asset('src/images/users/user-1.jpg') }}" width="32" class="rounded-circle me-lg-2 d-flex" alt="user-image" />
                                    <div class="d-lg-flex align-items-center gap-1 d-none">
                                        <h5 class="my-0">{{ auth()->user()->name }}</h5>
                                        <i data-lucide="chevron-down" class="align-middle"></i>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- Header -->
                                    <div class="dropdown-header noti-title">
                                        <h6 class="text-overflow m-0">Bienvenido de Vuelta!</h6>
                                    </div>

                                    <!-- My Profile -->
                                    <a href="#!" class="dropdown-item">
                                        <i data-lucide="circle-user-round" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Perfil</span>
                                    </a>

                                    <!-- Logout -->
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item text-danger fw-semibold">
                                        <i data-lucide="log-out" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Cerrar Sesión</span>
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none"> @csrf </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Topbar End -->

            <div class="modal fade" id="searchModal" tabindex="-1" role="dialog" aria-labelledby="searchModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content bg-transparent">
                        <form>
                            <div class="card mb-1">
                                <div class="px-3 py-2 d-flex flex-row align-items-center" id="top-search">
                                    <i data-lucide="search" class="fs-22"></i>
                                    <input type="search" class="form-control border-0" id="search-modal-input" placeholder="Search for actions, people," />
                                    <button type="submit" class="btn p-0" data-bs-dismiss="modal" aria-label="Close">[esc]</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="sidenav-menu">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="logo">
                    <span class="logo logo-light">
                        <span class="logo-lg"><img src="{{ asset('src/images/logo.png') }}" alt="logo" /></span>
                        <span class="logo-sm"><img src="{{ asset('src/images/logo-sm.png') }}" alt="small logo" /></span>
                    </span>

                    <span class="logo logo-dark">
                        <span class="logo-lg"><img src="{{ asset('src/images/logo-black.png') }}" alt="dark logo" /></span>
                        <span class="logo-sm"><img src="{{ asset('src/images/logo-sm.png') }}" alt="small logo" /></span>
                    </span>
                </a>

                <!-- Sidebar Hover Menu Toggle Button -->
                <button class="button-on-hover">
                    <span class="btn-on-hover-icon"></span>
                </button>

                <!-- Full Sidebar Menu Close Button -->
                <button class="button-close-offcanvas">
                    <i data-lucide="menu" class="align-middle"></i>
                </button>

                <div class="scrollbar" data-simplebar="">
                    <div id="user-profile-settings" class="sidenav-user" style="background: url({{ asset('src/images/user-bg-pattern.svg') }})">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="#!" class="link-reset">
                                    <img src="{{ asset('src/images/users/user-1.jpg') }}" alt="user-image" class="rounded-circle mb-2 avatar-md" />
                                    <span class="sidenav-user-name fw-bold">{{ auth()->user()->name }}</span>
                                    <span class="fs-12 fw-semibold" data-lang="user-role">{{ auth()->user()->role }}</span>
                                </a>
                            </div>
                            <div>
                                <a class="dropdown-toggle drop-arrow-none link-reset sidenav-user-set-icon" data-bs-toggle="dropdown" data-bs-offset="0,12" href="#!" aria-haspopup="false" aria-expanded="false">
                                    <i data-lucide="settings" class="fs-24 align-middle ms-1"></i>
                                </a>

                                <div class="dropdown-menu">
                                    <!-- Header -->
                                    <div class="dropdown-header noti-title">
                                        <h6 class="text-overflow m-0">Welcome back 2!</h6>
                                    </div>

                                    <!-- My Profile -->
                                    <a href="#!" class="dropdown-item">
                                        <i data-lucide="circle-user-round" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Profile</span>
                                    </a>

                                    <!-- Settings -->
                                    <a href="javascript:void(0);" class="dropdown-item">
                                        <i data-lucide="bolt" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Account Settings</span>
                                    </a>

                                    <!-- Lock -->
                                    <a href="auth-lock-screen.html" class="dropdown-item">
                                        <i data-lucide="lock-keyhole" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Lock Screen</span>
                                    </a>

                                    <!-- Logout -->
                                    <a href="javascript:void(0);" class="dropdown-item text-danger fw-semibold">
                                        <i data-lucide="log-out" class="me-1 fs-lg align-middle"></i>
                                        <span class="align-middle">Log Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--- Sidenav Menu -->
                    <div id="sidenav-menu">
                        <ul class="side-nav">
                            <li class="side-nav-title mt-2" data-lang="main">Inicio</li>
                            <li class="side-nav-item">
                                <a href="{{ route('home') }}" class="side-nav-link">
                                    <span class="menu-icon"><i data-lucide="rocket"></i></span>
                                    <span class="menu-text" data-lang="landing">Dashboards</span>
                                </a>
                            </li>
                            <!-- Servicios -->
                            <li class="side-nav-item" id="side_li_servic">
                                <a id="side_a_servic" data-bs-toggle="collapse" href="#services" aria-expanded="false" aria-controls="services" class="side-nav-link">
                                    <span class="menu-icon"><i data-lucide="server"></i></span>
                                    <span class="menu-text" data-lang="server">Servicios</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="services">
                                    <ul class="sub-menu">
                                        <li id="services_menu" class="side-nav-item">
                                            <a id="services_a_menu" href="{{ route('service_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-contacts">Gestion de Servicios</span>
                                            </a>
                                        </li>
                                        <li class="side-nav-item">
                                            <a href="{{ route('insured_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-profile">Asegurados</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- Facturacion -->
                            <li class="side-nav-item">
                                <a data-bs-toggle="collapse" href="#invoices" aria-expanded="false" aria-controls="invoices" class="side-nav-link">
                                    <span class="menu-icon"><i data-lucide="receipt"></i></span>
                                    <span class="menu-text" data-lang="receipt">Facturacion</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="invoices">
                                    <ul class="sub-menu">
                                        <li class="side-nav-item">
                                            <a href="{{ route('management_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-contacts">Gestion de Facturas</span>
                                            </a>
                                        </li>
                                        <li class="side-nav-item">
                                            <a href="{{ route('client_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-profile">Clientes</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- Compras -->
                            <li class="side-nav-item">
                                <a data-bs-toggle="collapse" href="#buys" aria-expanded="false" aria-controls="buys" class="side-nav-link">
                                    <span class="menu-icon"><i data-lucide="shopping-bag"></i></span>
                                    <span class="menu-text" data-lang="shopping-bag">Compras</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="buys">
                                    <ul class="sub-menu">
                                        <li class="side-nav-item">
                                            <a href="{{ route('shopping_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-contacts">Gestion de Compras</span>
                                            </a>
                                        </li>
                                        <li class="side-nav-item">
                                            <a href="{{ route('supplier_inicio') }}" class="side-nav-link">
                                                <span class="menu-text" data-lang="apps-users-profile">Proveedores</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- Configuracion -->
                            <li class="side-nav-item">
                                <a data-bs-toggle="collapse" href="#configuration" aria-expanded="false" aria-controls="configuration" class="side-nav-link">
                                    <span class="menu-icon"><i data-lucide="settings"></i></span>
                                    <span class="menu-text" data-lang="settings">Configuracion</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="configuration">
                                    <ul class="sub-menu">
                                        <!-- General -->
                                        <li class="side-nav-item">
                                            <a data-bs-toggle="collapse" href="#conf_general" aria-expanded="false" aria-controls="conf_general" class="side-nav-link">
                                                <span class="menu-text" data-lang="conf_general">General</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="conf_general">
                                                <ul class="sub-menu">
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_parameter_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Parametros Generales</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_taxe_inicio') }}"l" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Impuestos</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_city_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-up">Ciudades</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <!-- Servicio -->
                                        <li class="side-nav-item">
                                            <a data-bs-toggle="collapse" href="#config_servicio" aria-expanded="false" aria-controls="config_servicio" class="side-nav-link">
                                                <span class="menu-text" data-lang="config_servicio">Servicio</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="config_servicio">
                                                <ul class="sub-menu">
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_insurances_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Aseguradora</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_definition_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Definicion</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_typeservice_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Tipo de Servicio</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_admService_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-up">Gestion de Servicios</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_stateservice_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Estado de Servicio</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_classservice_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Clase de Servicio</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_resource_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Recursos</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <!-- Facturacion -->
                                        <li class="side-nav-item">
                                            <a data-bs-toggle="collapse" href="#conf_facturacion" aria-expanded="false" aria-controls="conf_facturacion" class="side-nav-link">
                                                <span class="menu-text" data-lang="conf_facturacion">Facturacion</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="conf_facturacion">
                                                <ul class="sub-menu">
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_typeinvoice_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Tipos de Factura</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_stateinvoice_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-up">Estados de Factura</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <!-- Compras -->
                                        <li class="side-nav-item">
                                            <a data-bs-toggle="collapse" href="#conf_compra" aria-expanded="false" aria-controls="conf_compra" class="side-nav-link">
                                                <span class="menu-text" data-lang="conf_compra">Compra</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="conf_compra">
                                                <ul class="sub-menu">
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_typebuy_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Tipos de Compra</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_product_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-up">Productos</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <!-- Seguridad 
                                        <li class="side-nav-item">
                                            <a data-bs-toggle="collapse" href="#conf_seguridad" aria-expanded="false" aria-controls="conf_seguridad" class="side-nav-link">
                                                <span class="menu-text" data-lang="conf_seguridad">Seguridad</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="conf_seguridad">
                                                <ul class="sub-menu">
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_profile_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-in">Perfiles</span>
                                                        </a>
                                                    </li>
                                                    <li class="side-nav-item">
                                                        <a href="{{ route('conf_product_inicio') }}" class="side-nav-link">
                                                            <span class="menu-text" data-lang="auth-sign-up">Usuarios</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>-->
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Sidenav Menu End -->

            <!-- ============================================================== -->
            <!-- Start Main Content -->
            <!-- ============================================================== -->
            
            @yield('content')

            <!-- ============================================================== -->
            <!-- End of Main Content -->
            <!-- ============================================================== -->

            <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 text-center">
                                Copyright  © <span data-current-year></span> | <b>AGH</b> | Hecho con el <span class="fa fa-heart text-danger"></span> by <a target="new" href="https://lcsalazar.com/">lcsalazar</a>
                            </div>
                        </div>
                    </div>
                </footer>
            <!-- end Footer -->
        </div>
        <!-- END wrapper -->

        <!-- Vendor js -->
        <script src="{{ asset('src/js/vendors.min.js') }}"></script>
        <!-- App js -->
        <script src="{{ asset('src/js/app.js') }}"></script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                const botones = document.querySelectorAll('[title]');

                botones.forEach(function (boton) {
                    new bootstrap.Tooltip(boton);
                });
            });
        </script>

        @yield('content-script')
        <!-- E Charts js -->
        <script src="{{ asset('src/plugins/chartjs/chart.umd.js') }}"></script>
        <!-- Dashboard Page js -->
        <script src="{{ asset('src/js/pages/dashboard-ecommerce.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html>
