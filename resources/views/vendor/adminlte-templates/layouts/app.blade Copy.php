<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gestion Courriers')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    @stack('third_party_stylesheets')
    @stack('page_css')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Bouton gauche (menu hamburger) -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Bouton droite -->
            <ul class="navbar-nav ml-auto">
                <!-- Fullscreen -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#"><i
                            class="fas fa-expand-arrows-alt"></i></a>
                </li>

                <!-- Déconnexion -->
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link" style="color: #dc3545;">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Logo / Nom -->
            <a href="{{ url('/') }}" class="brand-link text-center">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="brand-image img-circle elevation-3"
                    style="opacity:.9; width:35px; height:35px; object-fit:cover;">
                <span class="brand-text font-weight-light">📨 Gestion Courriers</span>
            </a>

            <!-- Profil utilisateur -->
            <div class="sidebar-user text-center p-3 mb-3" style="background-color: #1e3a8a; border-radius: 8px;">
                <div class="image mb-2">
                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('images/default-avatar.png') . urlencode(Auth::user()->name) . '&background=0D8ABC&color=fff&size=150' }}"
                        class="img-circle elevation-3" alt="Avatar de {{ Auth::user()->name }}"
                        style="width:80px; height:80px; border:3px solid #fff; object-fit:cover;">
                </div>
                <div class="info">
                    <a href="{{ route('profile.index') }}" class="d-block text-white font-weight-bold">
                        {{ Auth::user()->name }}
                    </a>
                    <small class="text-light">{{ Auth::user()->email }}</small>
                </div>
            </div>

            <!-- Menu -->
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <!-- Mon Profil -->
                        <li class="nav-item">
                            <a href="{{ route('profile.index') }}"
                                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>Mon Profil</p>
                            </a>
                        </li>

                        <!-- Menu Gestion des Courriers -->
                        <li
                            class="nav-item has-treeview 
                        {{ request()->routeIs('courriers.*') || request()->routeIs('typeCourriers.*') || request()->routeIs('suiviCourriers.*') || request()->routeIs('notifications.*') ? 'menu-open' : '' }}">

                            <a href="#"
                                class="nav-link 
                           {{ request()->routeIs('courriers.*') || request()->routeIs('typeCourriers.*') || request()->routeIs('suiviCourriers.*') || request()->routeIs('notifications.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-envelope-open-text"></i>
                                <p>
                                    Gestion des Courriers
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('courriers.index') }}"
                                        class="nav-link {{ request()->routeIs('courriers.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Courriers</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('typeCourriers.index') }}"
                                        class="nav-link {{ request()->routeIs('typeCourriers.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Types de Courriers</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('suiviCourriers.index') }}"
                                        class="nav-link {{ request()->routeIs('suiviCourriers.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Suivis</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('notifications.index') }}"
                                        class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Notifications</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content -->
        <div class="content-wrapper">
            <section class="content pt-3">
                @yield('content')
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer text-center">
            <strong>Gestion Electronique de Documents, developpé par Moussa KOUROUMA &copy; 2025</strong>
        </footer>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    @stack('third_party_scripts')
    @stack('page_scripts')

    <!-- Toast Notification -->
    @if (session('success'))
        <script>
            $(document).ready(function() {
                $(document.body).append(`
            <div class="toast bg-success text-white" role="alert" aria-live="assertive" aria-atomic="true"
                 style="position: fixed; top: 1rem; right: 1rem; z-index: 1055;" data-delay="3000">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong class="mr-auto">Succès</strong>
                    <small>Maintenant</small>
                    <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast">&times;</button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        `);
                $('.toast').toast('show');
            });
        </script>
    @endif

</body>

</html>
