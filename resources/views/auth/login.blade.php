<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Milar MES — Вход в систему</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/milar.css') }}">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-large">
                    <h1>Milar MES</h1>
                    <p>Информационная система управления производством</p>
                </div>
            </div>

            <form class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="email">Email (логин)</label>
                    <div class="input-with-icon">
                        <span class="material-icons">person</span>
                        <input type="email" id="email" name="email" required placeholder="admin@milar.local" autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <div class="input-with-icon">
                        <span class="material-icons">lock</span>
                        <input type="password" id="password" name="password" required placeholder="Введите пароль" autocomplete="current-password">
                    </div>
                </div>

                <div class="form-group">
                    <label for="role">Роль (отображение)</label>
                    <select id="role" name="role" class="role-select">
                        <option value="technologist">Технолог/Инженер</option>
                        <option value="manager">Менеджер производства</option>
                        <option value="quality">Специалист ОТК</option>
                    </select>
                </div>

                <div id="loginError" class="form-group" style="display:none;color:var(--error-color);font-size:0.875rem;"></div>

                <button type="submit" class="login-button" id="loginBtn">
                    <span class="material-icons">login</span>
                    Войти в систему
                </button>
            </form>

            <div class="login-footer">
                <p>По умолчанию: admin@milar.local / password</p>
            </div>
        </div>
    </div>

    <script>
        window.APP_URL = '{{ url("") }}';
        window.API_BASE = '{{ url("api/v1") }}';
    </script>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
