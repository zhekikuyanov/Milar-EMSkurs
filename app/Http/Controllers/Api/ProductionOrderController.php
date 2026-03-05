<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\ProductionOrderRequest;
use App\Http\Resources\Api\ProductionOrderResource;
use App\Models\ProductionOrder;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductionOrderController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = ProductionOrder::with(['nomenclature', 'technologyRoute'])->orderByDesc('created_at');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('nomenclature_id')) {
            $query->where('nomenclature_id', $request->nomenclature_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('planned_start', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('planned_end', '<=', $request->date_to);
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(ProductionOrderResource::collection($items));
    }

    public function store(ProductionOrderRequest $request): JsonResponse
    {
        $data = array_merge($request->validated(), ['created_by' => auth()->id()]);
        $order = ProductionOrder::create($data);
        $this->audit->log('production_order.created', $order, null, $order->toArray());
        return $this->success(new ProductionOrderResource($order->load(['nomenclature', 'technologyRoute'])), 'Заказ создан', 201);
    }

    public function show(ProductionOrder $production_order): JsonResponse
    {
        $production_order->load(['nomenclature', 'technologyRoute', 'executions.routeOperation', 'executions.operator']);
        return $this->success(new ProductionOrderResource($production_order));
    }

    public function update(ProductionOrderRequest $request, ProductionOrder $production_order): JsonResponse
    {
        $old = $production_order->toArray();
        $production_order->update($request->validated());
        $this->audit->log('production_order.updated', $production_order, $old, $production_order->toArray());
        return $this->success(new ProductionOrderResource($production_order->load(['nomenclature', 'technologyRoute'])));
    }

    public function destroy(ProductionOrder $production_order): JsonResponse
    {
        $this->audit->log('production_order.deleted', $production_order, $production_order->toArray(), null);
        $production_order->delete();
        return $this->success(null, 'Заказ удалён');
    }

    public function updateStatus(Request $request, ProductionOrder $production_order): JsonResponse
    {
        $request->validate(['status' => 'required|in:new,in_progress,completed,suspended']);
        $old = $production_order->status;
        $production_order->update([
            'status' => $request->status,
            'started_at' => $request->status === 'in_progress' && !$production_order->started_at ? now() : $production_order->started_at,
            'completed_at' => $request->status === 'completed' ? now() : $production_order->completed_at,
        ]);
        $this->audit->log('production_order.status_changed', $production_order, ['status' => $old], ['status' => $production_order->status]);
        return $this->success(new ProductionOrderResource($production_order->load(['nomenclature', 'technologyRoute'])));
    }
}
