<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transit-Eye | Système Logistique</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    @stack('styles')
    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-sidebar: #1a222b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }

        /* Sidebar Design */
        .main-sidebar {
            background-color: var(--dark-sidebar) !important;
            elevation: 4;
        }

        .brand-link {
            border-bottom: 1px solid #343a40 !important;
            padding: 15px 10px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-image-custom {
            max-height: 40px;
            width: auto;
        }

        .nav-link.active {
            background-color: var(--primary-color) !important;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }

        .nav-header {
            color: #6c757d !important;
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 1.5rem 1rem 0.5rem !important;
        }

        .main-header {
            border-bottom: 1px solid #e9ecef !important;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .content-wrapper {
            background-color: #f4f6f9;
        }

        .nav-logout {
            margin-top: 30px;
            border-top: 1px solid #343a40;
            padding-top: 15px;
        }

        .user-panel img {
            border: 2px solid var(--primary-color);
        }

        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light sticky-top">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-muted" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <span class="badge badge-light border p-2 text-muted">
                        <i class="far fa-calendar-alt mr-1"></i> {{ now()->translatedFormat('d F Y') }}
                    </span>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary">
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" alt="Transit-Eye Logo"
                    class="brand-image-custom">
            </a>

            <div class="sidebar px-3">
                <div class="user-panel mt-4 pb-4 mb-4 d-flex align-items-center">
                    <div class="image">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff&bold=true"
                            class="img-circle elevation-2" alt="Avatar">
                    </div>
                    <div class="info ml-2">
                        <a href="#" class="d-block font-weight-bold text-white">{{ auth()->user()->name }}</a>
                        <small class="text-muted text-uppercase">{{ auth()->user()->role }}</small>
                    </div>
                </div>
                
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                        @php
                            $role = auth()->user()->role;
                            $dashboardRoute = $role === 'admin' ? 'admin.dashboard' : 'agent.dashboard';
                            $packageRoute = $role === 'admin' ? 'admin.packages.index' : 'agent.packages.index';
                        @endphp

                        <li class="nav-item">
                            <a href="{{ route($dashboardRoute) }}"
                                class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-th-large"></i>
                                <p>Tableau de Bord</p>
                            </a>
                        </li>

                        @if ($role === 'admin')
                            <li class="nav-header text-uppercase">Administration</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.agences.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.agences.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-map-marked-alt"></i>
                                    <p>Réseau d'Agences</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.users.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-user-shield"></i>
                                    <p>Équipe & Agents</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-header text-uppercase">Logistique</li>
                        <li class="nav-item">
                            <a href="{{ route($packageRoute) }}"
                                class="nav-link {{ request()->routeIs('*.packages.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-box-open"></i>
                                <p>Gestion des Colis</p>
                            </a>
                        </li>

                        @if ($role === 'agent')
                            <li class="nav-item">
                                <a href="{{ route('agent.packages.create') }}" class="nav-link">
                                    <i class="nav-icon fas fa-plus-circle"></i>
                                    <p>Enregistrer un Colis</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-header text-uppercase">Système</li>
                        <li class="nav-item">
                            <a href="{{ route('tracking.index') }}"
                                class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-broadcast-tower"></i>
                                <p>Suivi en Temps Réel</p>
                            </a>
                        </li>

                        <li class="nav-item nav-logout">
                            <a href="#" class="nav-link text-danger"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="nav-icon fas fa-power-off"></i>
                                <p>Déconnexion</p>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <div class="container-fluid pt-3">
                {{-- Bloc de notification unique et stylisé --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle mr-3 fa-lg"></i>
                            <div><strong>Opération réussie !</strong><br>{{ session('success') }}</div>
                        </div>
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    </div>
                @endif
            </div>

            <section class="content mt-2">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        <footer class="main-footer bg-white border-top-0 small text-muted text-center py-3">
            <div class="float-right d-none d-sm-inline"><b>Transit-Eye</b> System</div>
            <strong>&copy; {{ date('Y') }} &bull; Développée par Kenne Amstron Dessaïe.</strong>
        </footer>
    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('scripts')
</body>
</html>