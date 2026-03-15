<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Milar MES') - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/milar.css') }}">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <a href="{{ url('/') }}" style="color:inherit;text-decoration:none"><h1>Milar MES</h1></a>
            </div>
            <nav class="nav">
                <a href="{{ url('/') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="material-icons">dashboard</span>
                    Главная
                </a>
                <a href="{{ url('/orders') }}" class="nav-link {{ request()->routeIs('orders') ? 'active' : '' }}">
                    <span class="material-icons">inventory_2</span>
                    Заказы
                </a>
                <a href="{{ url('/operations') }}" class="nav-link {{ request()->routeIs('operations') ? 'active' : '' }}">
                    <span class="material-icons">precision_manufacturing</span>
                    Операции
                </a>
                <a href="{{ url('/quality') }}" class="nav-link {{ request()->routeIs('quality') ? 'active' : '' }}">
                    <span class="material-icons">verified</span>
                    Качество
                </a>
            </nav>
            <div class="user-menu">
                <div class="user-avatar">
                    <span class="material-icons">person</span>
                </div>
                <div class="user-info">
                    <span class="user-name" id="currentUser">—</span>
                    <span class="user-role" id="currentRole">—</span>
                </div>
                <div class="dropdown-menu">
                    <button class="dropdown-item" onclick="switchRole('technologist')">
                        <span class="material-icons">engineering</span>
                        Технолог
                    </button>
                    <button class="dropdown-item" onclick="switchRole('manager')">
                        <span class="material-icons">supervisor_account</span>
                        Менеджер
                    </button>
                    <button class="dropdown-item" onclick="switchRole('quality')">
                        <span class="material-icons">assignment_turned_in</span>
                        ОТК
                    </button>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item logout" onclick="logout()">
                        <span class="material-icons">logout</span>
                        Выйти
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <div id="notificationsContainer" class="notifications-container"></div>

    <script>
        window.APP_URL = '{{ url("") }}';
        window.API_BASE = '{{ url("api/v1") }}';
    </script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script src="{{ asset('js/notifications.js') }}"></script>
    @stack('scripts')
</body>
</html>
