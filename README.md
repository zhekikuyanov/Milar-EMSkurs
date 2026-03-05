# Milar MES Server

Серверная часть информационной системы дистанционного мониторинга производства электронных компонентов (Manufacturing Execution System). Курсовой проект по дисциплине «Разработка серверных частей веб-приложений».

## Стек

- **Laravel 11**, PHP 8.2+
- **MySQL 8.0** (или PostgreSQL 15)
- **Laravel Sanctum** — аутентификация по токенам
- **Redis** (рекомендуется для кэша и очередей)

## Требования

- PHP 8.2+
- Composer
- MySQL 8.0 (или совместимая СУБД)
- Redis (опционально, для кэша и очередей)

## Установка

1. Установите зависимости:

```bash
composer install
```

2. Настройте окружение:

```bash
copy .env.example .env
php artisan key:generate
```

В `.env` укажите:

- `DB_CONNECTION=mysql`
- `DB_DATABASE=milar_mes`
- `DB_USERNAME`, `DB_PASSWORD`
- При использовании Redis: `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`

3. Выполните миграции и сидеры:

```bash
php artisan migrate
php artisan db:seed
```

4. Запуск сервера:

```bash
php artisan serve
```

API доступен по адресу: **http://localhost:8000/api/v1**

## Учётная запись по умолчанию

После `php artisan db:seed`:

- **Email:** admin@milar.local  
- **Пароль:** password  

Рекомендуется сменить пароль после первого входа.

## API

Версионирование: **/api/v1/...**

### Авторизация

- `POST /api/v1/login` — вход (email, password), возвращает токен.
- `POST /api/v1/logout` — выход (заголовок `Authorization: Bearer {token}`).
- `GET /api/v1/user` — текущий пользователь.
- `POST /api/v1/forgot-password` — восстановление пароля (email).

Все остальные маршруты требуют заголовка: `Authorization: Bearer {token}`.

### Основные блоки

- **НСИ:** номенклатура, склады, оборудование, дефекты, спецификации (BOM), технологические маршруты.
- **Производственные заказы:** CRUD, смена статуса (new, in_progress, completed, suspended).
- **Операторский модуль:** задания, старт/завершение операции, фиксация простоев.
- **Склад:** приход, списание, перемещение, отгрузка, остатки.
- **Качество:** контроль (входной/операционный/приёмочный), акты о браке (NCR).
- **Отчёты:** сводка по выпуску, OEE, анализ брака, экспорт.
- **Администрирование** (роль `admin`): пользователи, роли, аудит, настройки.

Формат ответа:

```json
{
  "data": { ... },
  "message": "Операция выполнена успешно",
  "status": 200
}
```

Ошибки валидации (422):

```json
{
  "message": "Ошибка валидации",
  "errors": { "field": ["Поле обязательно"] },
  "status": 422
}
```

## Postman

Импортируйте коллекцию: **postman/Milar_MES_Server_API.json**

Переменные:

- `base_url` — http://localhost:8000/api/v1
- `token` — после логина подставьте значение из ответа в Authorization (Bearer).

## Структура проекта (MES)

- `app/Models` — модели (User, Role, Nomenclature, ProductionOrder, …).
- `app/Http/Controllers/Api` — контроллеры API.
- `app/Http/Requests` — Form Request валидация.
- `app/Http/Resources` — API Resources (JSON).
- `app/Services` — бизнес-логика (Auth, Warehouse, Operator, Report, Audit).
- `app/Http/Middleware` — например, проверка роли (`role:admin`).
- `routes/api.php` — маршруты API v1.
- `database/migrations` — миграции БД.
- `database/seeders` — роли, права, пользователь администратора.

## Тесты

```bash
php artisan test
```

Есть тесты авторизации и API производственных заказов.

## Документация по ТЗ

- Пояснительная записка, руководство пользователя и программиста оформляются отдельно по требованиям кафедры.
