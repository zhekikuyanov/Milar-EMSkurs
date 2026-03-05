<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\WarehouseRequest;
use App\Http\Resources\Api\WarehouseResource;
use App\Models\Warehouse;
use App\Services\AuditService;
use App\Services\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function __construct(
        private AuditService $audit,
        private WarehouseService $warehouseService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Warehouse::query()->orderBy('code');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(WarehouseResource::collection($items));
    }

    public function store(WarehouseRequest $request): JsonResponse
    {
        $warehouse = Warehouse::create($request->validated());
        $this->audit->log('warehouse.created', $warehouse, null, $warehouse->toArray());
        return $this->success(new WarehouseResource($warehouse), 'Склад создан', 201);
    }

    public function show(Warehouse $warehouse): JsonResponse
    {
        return $this->success(new WarehouseResource($warehouse));
    }

    public function update(WarehouseRequest $request, Warehouse $warehouse): JsonResponse
    {
        $old = $warehouse->toArray();
        $warehouse->update($request->validated());
        $this->audit->log('warehouse.updated', $warehouse, $old, $warehouse->toArray());
        return $this->success(new WarehouseResource($warehouse));
    }

    public function destroy(Warehouse $warehouse): JsonResponse
    {
        $this->audit->log('warehouse.deleted', $warehouse, $warehouse->toArray(), null);
        $warehouse->delete();
        return $this->success(null, 'Склад удалён');
    }

    public function receipt(Request $request): JsonResponse
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'nomenclature_id' => 'required|exists:nomenclature,id',
            'quantity' => 'required|numeric|min:0.0001',
            'batch_number' => 'nullable|string|max:100',
            'document_ref' => 'nullable|string|max:255',
        ]);
        $m = $this->warehouseService->receipt(
            $request->warehouse_id,
            $request->nomenclature_id,
            (float) $request->quantity,
            $request->batch_number,
            $request->document_ref
        );
        $this->audit->log('warehouse.receipt', $m);
        return $this->success($m->load(['warehouse', 'nomenclature']), 'Приход оформлен', 201);
    }

    public function issue(Request $request): JsonResponse
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'nomenclature_id' => 'required|exists:nomenclature,id',
            'quantity' => 'required|numeric|min:0.0001',
            'production_order_id' => 'nullable|exists:production_orders,id',
            'batch_number' => 'nullable|string|max:100',
        ]);
        $m = $this->warehouseService->issue(
            $request->warehouse_id,
            $request->nomenclature_id,
            (float) $request->quantity,
            $request->production_order_id,
            $request->batch_number
        );
        $this->audit->log('warehouse.issue', $m);
        return $this->success($m->load(['warehouse', 'nomenclature']), 'Списание оформлено', 201);
    }

    public function transfer(Request $request): JsonResponse
    {
        $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id',
            'nomenclature_id' => 'required|exists:nomenclature,id',
            'quantity' => 'required|numeric|min:0.0001',
            'batch_number' => 'nullable|string|max:100',
        ]);
        $m = $this->warehouseService->transfer(
            $request->from_warehouse_id,
            $request->to_warehouse_id,
            $request->nomenclature_id,
            (float) $request->quantity,
            $request->batch_number
        );
        $this->audit->log('warehouse.transfer', $m);
        return $this->success($m->load(['warehouse', 'toWarehouse', 'nomenclature']), 'Перемещение оформлено', 201);
    }

    public function shipment(Request $request): JsonResponse
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'nomenclature_id' => 'required|exists:nomenclature,id',
            'quantity' => 'required|numeric|min:0.0001',
            'batch_number' => 'nullable|string|max:100',
            'document_ref' => 'nullable|string|max:255',
        ]);
        $m = $this->warehouseService->shipment(
            $request->warehouse_id,
            $request->nomenclature_id,
            (float) $request->quantity,
            $request->batch_number,
            $request->document_ref
        );
        $this->audit->log('warehouse.shipment', $m);
        return $this->success($m->load(['warehouse', 'nomenclature']), 'Отгрузка оформлена', 201);
    }

    public function balances(Request $request): JsonResponse
    {
        $query = \App\Models\WarehouseBalance::with(['warehouse', 'nomenclature'])
            ->where('quantity', '>', 0);
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('nomenclature_id')) {
            $query->where('nomenclature_id', $request->nomenclature_id);
        }
        $items = $query->paginate($request->integer('per_page', 50));
        return $this->success($items);
    }
}
