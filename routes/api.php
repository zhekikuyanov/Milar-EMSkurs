<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Milar MES Server - API v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Публичные маршруты (авторизация)
    Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/forgot-password', [App\Http\Controllers\Api\AuthController::class, 'forgotPassword']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::get('/user', [App\Http\Controllers\Api\AuthController::class, 'user']);

        // Справочники (НСИ)
        Route::apiResource('nomenclature', App\Http\Controllers\Api\NomenclatureController::class);
        Route::apiResource('warehouses', App\Http\Controllers\Api\WarehouseController::class);
        Route::apiResource('equipment', App\Http\Controllers\Api\EquipmentController::class);
        Route::apiResource('defects', App\Http\Controllers\Api\DefectController::class);

        Route::apiResource('boms', App\Http\Controllers\Api\BomController::class);
        Route::post('boms/{bom}/items', [App\Http\Controllers\Api\BomController::class, 'addItem']);
        Route::delete('boms/{bom}/items/{item}', [App\Http\Controllers\Api\BomController::class, 'removeItem'])->name('boms.items.destroy');

        Route::apiResource('technology-routes', App\Http\Controllers\Api\TechnologyRouteController::class)->parameters(['technology-routes' => 'technology_route']);
        Route::post('technology-routes/{technology_route}/operations', [App\Http\Controllers\Api\TechnologyRouteController::class, 'addOperation']);
        Route::delete('technology-routes/{technology_route}/operations/{operation}', [App\Http\Controllers\Api\TechnologyRouteController::class, 'removeOperation']);

        // Производственные заказы
        Route::apiResource('production-orders', App\Http\Controllers\Api\ProductionOrderController::class)->parameters(['production-orders' => 'production_order']);
        Route::post('production-orders/{production_order}/status', [App\Http\Controllers\Api\ProductionOrderController::class, 'updateStatus']);

        // Операторский модуль
        Route::get('operator/tasks', [App\Http\Controllers\Api\OperatorController::class, 'tasks']);
        Route::post('operator/operations/start', [App\Http\Controllers\Api\OperatorController::class, 'startOperation']);
        Route::post('operator/operations/{execution}/finish', [App\Http\Controllers\Api\OperatorController::class, 'finishOperation']);
        Route::post('operator/downtime', [App\Http\Controllers\Api\OperatorController::class, 'reportDowntime']);
        Route::post('operator/downtime/{downtime}/finish', [App\Http\Controllers\Api\OperatorController::class, 'finishDowntime']);

        // Складской учёт
        Route::post('warehouse/receipt', [App\Http\Controllers\Api\WarehouseController::class, 'receipt']);
        Route::post('warehouse/issue', [App\Http\Controllers\Api\WarehouseController::class, 'issue']);
        Route::post('warehouse/transfer', [App\Http\Controllers\Api\WarehouseController::class, 'transfer']);
        Route::post('warehouse/shipment', [App\Http\Controllers\Api\WarehouseController::class, 'shipment']);
        Route::get('warehouse/balances', [App\Http\Controllers\Api\WarehouseController::class, 'balances']);

        // Контроль качества
        Route::apiResource('quality-control', App\Http\Controllers\Api\QualityControlController::class)->parameters(['quality-control' => 'qualityControl']);
        Route::apiResource('nonconformance-reports', App\Http\Controllers\Api\NonconformanceReportController::class)->parameters(['nonconformance-reports' => 'nonconformanceReport']);

        // Отчётность
        Route::get('reports/production-summary', [App\Http\Controllers\Api\ReportController::class, 'productionSummary']);
        Route::get('reports/oee', [App\Http\Controllers\Api\ReportController::class, 'oee']);
        Route::get('reports/defects-analysis', [App\Http\Controllers\Api\ReportController::class, 'defectsAnalysis']);
        Route::get('reports/export/{type}', [App\Http\Controllers\Api\ReportController::class, 'export']);

        // Администрирование (только для роли admin)
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::apiResource('users', App\Http\Controllers\Api\Admin\UserController::class);
            Route::put('users/{user}/password', [App\Http\Controllers\Api\Admin\UserController::class, 'register']);
            Route::post('users/{user}/block', [App\Http\Controllers\Api\Admin\UserController::class, 'block']);
            Route::post('users/{user}/role', [App\Http\Controllers\Api\Admin\UserController::class, 'setRole']);
            Route::apiResource('roles', App\Http\Controllers\Api\Admin\RoleController::class);
            Route::get('audit-logs', [App\Http\Controllers\Api\Admin\AuditLogController::class, 'index']);
            Route::get('settings', [App\Http\Controllers\Api\Admin\SettingsController::class, 'index']);
            Route::put('settings', [App\Http\Controllers\Api\Admin\SettingsController::class, 'update']);
        });
    });
});
