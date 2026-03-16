<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transit-Eye | Local</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>

            </ul>
        </nav>
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
    {{-- On intègre le style directement à l'intérieur de la balise <a> et on ajoute la classe "brand-link" --}}
    <a href="{{ route('admin.dashboard') }}" class="brand-link" style="display: flex; align-items: center; background-color: #343a40;">
        <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" alt="Transit-Eye Logo"
            class="brand-image img-circle elevation-3"
            style="opacity: .8; max-height: 33px; width: auto; background: white;">

        <span class="brand-text font-weight-bold" style="margin-left: 10px; color: white;">Transit-Eye</span>
        </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Tableau de Bord</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('agences.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Gestion des Agences</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('packages.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Gestion des Colis</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('tracking.search') }}" class="nav-link" target="_blank">
                                <i class="nav-icon fas fa-search"></i>
                                <p>Tester le Suivi Client</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <div class="p-3">
                @yield('content')
            </div>
        </div>

    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
    
    {{-- CETTE LIGNE EST OBLIGATOIRE --}}
    @stack('scripts') 
</body>

</html>
