<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Control Epp')}}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <script src="https://kit.fontawesome.com/1bf0086160.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        crossorigin="anonymous" />

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/generalStyle.css') }}" rel="stylesheet">
    <link href="{{ asset('css/navbar.css') }}" rel="stylesheet">

    
</head>

<body>
    <div id="app">

        {{-- Menu de SuperAdmin --}}
        <nav class="navbar-custom">
            @if (auth()->check() && auth()->user()->role == 'superAdmin')
            <div class="container-menu">
                <div class="header-navigation-menu">
                    <div class="header-icon">
                        <a href="{{ route('panel.index') }}" style="text-decoration: none;">
                            <img src="/img/ipletrasblco.png" alt="" style="width: 200px; height: 40px;">
                        </a>
                    </div>

                    <!-- ✅ AGREGADO -->
                    <input type="checkbox" id="menu-toggle-superadmin" class="menu-toggle-checkbox">
                    <label for="menu-toggle-superadmin" class="navbar-nav-toggle">
                        <span></span>
                    </label>

                    <div class="navbar-navigation">
                        <ul>
                            @guest
                            <li><a href="{{ route('login') }}">{{ __('Iniciar sesión') }} <i
                                        class="fas fa-sign-in-alt"></i></a></li>
                            <li><a href="{{ route('register') }}">{{ __('Crear Cuenta') }} <i
                                        class="fas fa-user-plus"></i></a></li>
                            @else
                            <li style="font-size: 12px;" class="dropdown">
                                <a href="#" class="sub-menu-toggle">
                                    {{ __('Resumen EPP') }} <span class="caret"></span><i class="far fa-file"></i>
                                </a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('valeEquipo.index') }}">{{ __('Autorizacion EPP') }} <i class="fa-solid fa-check"></i></a></li>
                                    <li><a href="{{ route('estadisticaVale.index') }}">{{ __('Estadísticas') }} <i class="fas fa-chart-line"></i></a></li>
                                </ul>
                            </li>

                            <li style="font-size: 12px;" class="dropdown">
                                <a href="#" class="sub-menu-toggle">
                                    {{ __('Vales') }} <i class="fas fa-folder-open"></i>
                                </a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('valeEquipo.create') }}">{{ __('Vales de EPP') }} <i class="fas fa-folder-open"></i></a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Cerrar Sesión') }} <i class="fas fa-sign-out-alt"></i>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">@csrf</form>
                                </a>
                            </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </nav>

        {{-- Menu de empleado --}}
        <nav class="navbar-custom">
            @if (auth()->check() && auth()->user()->role == 'empleado')
            <div class="container-menu">
                <div class="header-navigation-menu">
                    <div class="header-icon">
                        <img src="/img/ipletrasblco.png" alt="" style="width: 200px; height: 40px;">
                    </div>

                    <!-- ✅ AGREGADO -->
                    <input type="checkbox" id="menu-toggle-empleado" class="menu-toggle-checkbox">
                    <label for="menu-toggle-empleado" class="navbar-nav-toggle">
                        <span></span>
                    </label>

                    <div class="navbar-navigation">
                        <ul>
                            @guest
                            <li><a href="{{ route('login') }}">{{ __('Iniciar Sesión') }} <i
                                        class="fas fa-sign-in-alt"></i></a></li>
                            <li><a href="{{ route('register') }}">{{ __('Crear Cuenta') }} <i
                                        class="fas fa-user-plus"></i></a></li>
                            @else
                            <li class="dropdown">
                                <ul class="sub-menu">
                                    <li><a href="{{ route('valeEquipo.create') }}">{{ __('Vales EPP') }} <i
                                                class="fas fa-truck"></i></a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Cerrar Sesión') }} <i class="fas fa-sign-out-alt"></i>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">@csrf</form>
                                </a>
                            </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </nav>

        {{-- Menu de admin --}}
        <nav class="navbar-custom">
            @if (auth()->check() && auth()->user()->role == 'admin')
            <div class="container-menu">
                <div class="header-navigation-menu">
                    <div class="header-icon">
                        <a href="{{ route('panel.index') }}" style="text-decoration: none;">
                            <img src="/img/ipletrasblco.png" alt="" style="width: 200px; height: 40px;">
                        </a>
                    </div>

                    <!-- ✅ AGREGADO -->
                    <input type="checkbox" id="menu-toggle-admin" class="menu-toggle-checkbox">
                    <label for="menu-toggle-admin" class="navbar-nav-toggle">
                        <span></span>
                    </label>

                    <div class="navbar-navigation">
                        <ul>
                            @guest
                            <li><a href="{{ route('login') }}">{{ __('Iniciar Sesión') }} <i
                                        class="fas fa-sign-in-alt"></i></a></li>
                            <li><a href="{{ route('register') }}">{{ __('Crear Cuenta') }} <i
                                        class="fas fa-user-plus"></i></a></li>
                            @else
                            <li class="dropdown">
                                <a href="#" class="sub-menu-toggle">
                                    {{ __('Resumen EPP') }} <i class="far fa-file"></i>
                                </a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('valeEquipo.index') }}">{{ __('Autorizacion EPP') }} <i class="fa-solid fa-check"></i></a></li>
                                </ul>
                            </li>

                            <!-- <li class="dropdown">
                                <a href="#" class="sub-menu-toggle">
                                    {{ __('Vales') }} <i class="fas fa-folder-open"></i>
                                </a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('valeEquipo.create') }}">{{ __('Vales de EPP') }} <i class="fas fa-folder-open"></i></a></li>
                                </ul>
                            </li> -->

                            <li>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Cerrar Sesión') }} <i class="fas fa-sign-out-alt"></i>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">@csrf</form>
                                </a>
                            </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
