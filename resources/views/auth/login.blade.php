<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>ServiCost | AGH</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="author" content="lcsalazar" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('src/images/favicon.png') }}" />
        <!-- Theme Config Js -->
        <script src="{{ asset('src/js/config.js') }}"></script>

        <!-- Vendor css -->
        <link href="{{ asset('src/css/vendors.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- App css -->
        <link id="app-style" href="{{ asset('src/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    </head>

    <body>
        <div class="auth-box overflow-hidden align-items-center d-flex">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-4 col-md-6 col-sm-8">
                        <div class="card p-4">
                            <div class="position-absolute top-0 end-0" style="width: 180px">
                                <img src="{{ asset('src/images/auth-card-bg.svg') }}" class="auth-card-bg-img" alt="auth-card-bg" />
                            </div>
                            <div class="auth-brand text-center mb-4">
                                <a href="index.html" class="logo-dark"> <img src="{{ asset('src/images/logo-black.png') }}" alt="dark logo" /> </a>
                                <p class="text-muted w-lg-75 mt-3 mx-auto">Bienvenido de Vuelta!<br> Introduce tu correo electrónico y tu contraseña para continuar.</p>
                            </div>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label"> Correo <span class="text-danger">*</span> </label>
                                    <div class="input-group">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required />
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="userPassword" class="form-label"> Contraseña <span class="text-danger">*</span> </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required />
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary fw-semibold py-2">Iniciar sesión</button>
                                </div>
                            </form>
                            
                        </div>

                        <p class="text-center text-muted mt-4 mb-0">
                            Copyright @ {{ date('Y') }} | <b>AGH</b> | Hecho con el <span class="fa fa-heart text-danger"></span> by <a target="new" href="https://lcsalazar.com/">lcsalazar</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- end auth-fluid-->
        <!-- Vendor js -->
        <script src="{{ asset('src/js/vendors.min.js') }}"></script>

        <!-- App js -->
        <script src="{{ asset('src/js/app.js') }}"></script>

    </body>
</html>