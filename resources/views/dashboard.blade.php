@extends('layouts.app')

@section('title', 'Панель управления')

@section('content')
<div class="page-header">
    <h1>Панель управления производством</h1>
    <div class="last-update">
        <span class="material-icons">update</span>
        Обновлено: <span id="lastUpdateTime">--:--:--</span>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card oee">
        <div class="kpi-header">
            <h3>OEE</h3>
            <span class="material-icons">trending_up</span>
        </div>
        <div class="kpi-value">87.2%</div>
        <div class="kpi-trend positive">
            <span class="material-icons">arrow_upward</span>
            +2.1%
        </div>
        <div class="kpi-chart">
            <canvas id="oeeChart"></canvas>
        </div>
    </div>
    <div class="kpi-card defects">
        <div class="kpi-header">
            <h3>Уровень брака</h3>
            <span class="material-icons">warning</span>
        </div>
        <div class="kpi-value">1.8%</div>
        <div class="kpi-trend negative">
            <span class="material-icons">arrow_downward</span>
            -0.3%
        </div>
        <div class="kpi-chart">
            <canvas id="defectsChart"></canvas>
        </div>
    </div>
    <div class="kpi-card downtime">
        <div class="kpi-header">
            <h3>Простои</h3>
            <span class="material-icons">schedule</span>
        </div>
        <div class="kpi-value">4.2%</div>
        <div class="kpi-trend positive">
            <span class="material-icons">arrow_upward</span>
            -1.1%
        </div>
        <div class="kpi-chart">
            <canvas id="downtimeChart"></canvas>
        </div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <div class="chart-header">
            <h3>Производительность по линиям</h3>
            <select class="chart-filter">
                <option>За сегодня</option>
                <option>За неделю</option>
                <option>За месяц</option>
            </select>
        </div>
        <div class="chart-container">
            <canvas id="lineChart"></canvas>
        </div>
    </div>
    <div class="chart-card">
        <div class="chart-header">
            <h3>Распределение заказов по статусам</h3>
        </div>
        <div class="chart-container">
            <canvas id="pieChart"></canvas>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-header">
        <h2>Активные заказы</h2>
        <a href="{{ url('/orders') }}" class="view-all">
            Все заказы
            <span class="material-icons">arrow_forward</span>
        </a>
    </div>
    <div class="orders-table-container">
        <table class="orders-table data-table" id="activeOrdersTable">
            <thead>
                <tr>
                    <th>№ Заказа</th>
                    <th>Продукт</th>
                    <th>Статус</th>
                    <th>Текущая операция</th>
                    <th>Приоритет</th>
                    <th>Прогресс</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/charts.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/notifications.js') }}"></script>
@endpush
