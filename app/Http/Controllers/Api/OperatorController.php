<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Api\OperationsExecutionResource;
use App\Http\Resources\Api\ProductionOrderResource;
use App\Models\EquipmentDowntime;
use App\Models\OperationsExecution;
use App\Services\AuditService;
use App\Services\OperatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function __construct(
        private OperatorService $operatorService,
        private AuditService $audit
    ) {}

    public function tasks(Request $request): JsonResponse
    {
        $tasks = $this->operatorService->getTasksForOperator($request->user()->id);
        return $this->success($tasks);
    }

    public function startOperation(Request $request): JsonResponse
    {
        $request->validate([
            'production_order_id' => 'required|exists:production_orders,id',
            'route_operation_id' => 'required|exists:route_operations,id',
            'equipment_id' => 'nullable|exists:equipment,id',
        ]);
        $exec = $this->operatorService->startOperation(
            $request->production_order_id,
            $request->route_operation_id,
            $request->equipment_id,
            $request->user()->id
        );
        $this->audit->log('operation.started', $exec);
        return $this->success($exec->load(['productionOrder', 'routeOperation', 'equipment']), 'Операция начата', 201);
    }

    public function finishOperation(Request $request, OperationsExecution $execution): JsonResponse
    {
        $request->validate([
            'quantity_good' => 'required|numeric|min:0',
            'quantity_defect' => 'nullable|numeric|min:0',
            'parameters' => 'nullable|array',
        ]);
        if ($execution->operator_id !== $request->user()->id) {
            return $this->error('Forbidden.', [], 403);
        }
        $this->operatorService->finishOperation(
            $execution,
            (float) $request->quantity_good,
            (float) ($request->quantity_defect ?? 0),
            $request->parameters
        );
        $this->audit->log('operation.finished', $execution);
        return $this->success($execution->fresh()->load(['productionOrder', 'routeOperation']));
    }

    public function reportDowntime(Request $request): JsonResponse
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'started_at' => 'required|date',
            'reason' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
        ]);
        $d = $this->operatorService->reportDowntime(
            $request->equipment_id,
            $request->user()->id,
            \Carbon\Carbon::parse($request->started_at),
            $request->reason,
            $request->comment
        );
        $this->audit->log('downtime.reported', $d);
        return $this->success($d->load('equipment'), 'Простой зафиксирован', 201);
    }

    public function finishDowntime(EquipmentDowntime $downtime): JsonResponse
    {
        $this->operatorService->finishDowntime($downtime);
        $this->audit->log('downtime.finished', $downtime);
        return $this->success($downtime->fresh());
    }
}
