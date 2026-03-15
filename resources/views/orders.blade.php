@extends('layouts.app')

@section('title', 'Управление заказами')

@section('content')
<div class="page-header">
    <h1>Управление заказами и партиями</h1>
    <button class="btn btn-primary" onclick="showCreateOrderModal()">
        <span class="material-icons">add</span>
        Новый заказ
    </button>
</div>

<div class="filters-section">
    <div class="search-box">
        <span class="material-icons">search</span>
        <input type="text" id="searchInput" placeholder="Поиск по номеру заказа, продукту, артикулу...">
    </div>
    <div class="filter-chips">
        <div class="filter-group">
            <label>Статус:</label>
            <div class="chips-container">
                <button class="chip active" data-filter="status" data-value="all">Все</button>
                <button class="chip" data-filter="status" data-value="planned">Планируется</button>
                <button class="chip" data-filter="status" data-value="in_progress">В работе</button>
                <button class="chip" data-filter="status" data-value="paused">На паузе</button>
                <button class="chip" data-filter="status" data-value="completed">Завершен</button>
            </div>
        </div>
        <div class="filter-group">
            <label>Приоритет:</label>
            <div class="chips-container">
                <button class="chip active" data-filter="priority" data-value="all">Все</button>
                <button class="chip" data-filter="priority" data-value="high">Высокий</button>
                <button class="chip" data-filter="priority" data-value="medium">Средний</button>
                <button class="chip" data-filter="priority" data-value="low">Низкий</button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <table class="data-table" id="ordersTable">
        <thead>
            <tr>
                <th>№ Заказа</th>
                <th>Продукт</th>
                <th>Артикул</th>
                <th>Статус</th>
                <th>Текущая операция</th>
                <th>Приоритет</th>
                <th>Количество</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div id="createOrderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Создание нового заказа</h2>
            <button class="close-modal" onclick="closeCreateOrderModal()"><span class="material-icons">close</span></button>
        </div>
        <form id="createOrderForm" class="modal-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="orderProduct">Продукт</label>
                    <input type="text" id="orderProduct" required>
                </div>
                <div class="form-group">
                    <label for="orderArticle">Артикул</label>
                    <input type="text" id="orderArticle" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="orderQuantity">Количество</label>
                    <input type="number" id="orderQuantity" required min="1">
                </div>
                <div class="form-group">
                    <label for="orderPriority">Приоритет</label>
                    <select id="orderPriority" required>
                        <option value="low">Низкий</option>
                        <option value="medium">Средний</option>
                        <option value="high">Высокий</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeCreateOrderModal()">Отмена</button>
                <button type="submit" class="btn btn-primary">Создать заказ</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/filters.js') }}"></script>
@endpush
