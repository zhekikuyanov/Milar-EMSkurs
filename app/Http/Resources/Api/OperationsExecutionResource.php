<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OperationsExecutionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'production_order_id' => $this->production_order_id,
            'route_operation_id' => $this->route_operation_id,
            'route_operation' => $this->whenLoaded('routeOperation'),
            'equipment_id' => $this->equipment_id,
            'operator_id' => $this->operator_id,
            'operator' => $this->whenLoaded('operator'),
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'quantity_good' => (float) $this->quantity_good,
            'quantity_defect' => (float) $this->quantity_defect,
            'parameters' => $this->parameters,
            'status' => $this->status,
        ];
    }
}
