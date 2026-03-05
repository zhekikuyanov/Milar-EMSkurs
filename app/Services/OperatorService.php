<?php

namespace App\Services;

use App\Models\EquipmentDowntime;
use App\Models\OperationsExecution;
use App\Models\ProductionOrder;
use Illuminate\Support\Carbon;

class OperatorService
{
    /**
     * Задания для оператора на смену (заказы в работе с незавершёнными операциями).
     */
    public function getTasksForOperator(int $operatorId): array
    {
        $orders = ProductionOrder::with(['nomenclature', 'technologyRoute.routeOperations.equipment'])
            ->where('status', 'in_progress')
            ->orderBy('planned_end')
            ->get();

        $tasks = [];
        foreach ($orders as $order) {
            $routeOps = $order->technologyRoute->routeOperations;
            foreach ($routeOps as $routeOp) {
                $exec = $order->executions()->where('route_operation_id', $routeOp->id)->first();
                $tasks[] = [
                    'production_order' => $order,
                    'route_operation' => $routeOp,
                    'execution' => $exec,
                    'status' => $exec ? $exec->status : 'pending',
                ];
            }
        }
        return $tasks;
    }

    public function startOperation(int $productionOrderId, int $routeOperationId, ?int $equipmentId, int $operatorId): OperationsExecution
    {
        $order = ProductionOrder::findOrFail($productionOrderId);
        if ($order->status !== 'in_progress') {
            throw new \InvalidArgumentException('Заказ не в статусе "В работе".');
        }
        $exec = OperationsExecution::create([
            'production_order_id' => $productionOrderId,
            'route_operation_id' => $routeOperationId,
            'equipment_id' => $equipmentId,
            'operator_id' => $operatorId,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);
        return $exec;
    }

    public function finishOperation(OperationsExecution $exec, float $quantityGood, float $quantityDefect = 0, ?array $parameters = null): void
    {
        $exec->update([
            'finished_at' => now(),
            'quantity_good' => $quantityGood,
            'quantity_defect' => $quantityDefect,
            'parameters' => $parameters,
            'status' => 'completed',
        ]);
    }

    public function reportDowntime(int $equipmentId, int $reporterId, Carbon $startedAt, ?string $reason = null, ?string $comment = null): EquipmentDowntime
    {
        return EquipmentDowntime::create([
            'equipment_id' => $equipmentId,
            'reported_by' => $reporterId,
            'started_at' => $startedAt,
            'reason' => $reason,
            'comment' => $comment,
        ]);
    }

    public function finishDowntime(EquipmentDowntime $downtime): void
    {
        $downtime->update(['finished_at' => now()]);
    }
}
