<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductionOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'nomenclature_id' => $this->nomenclature_id,
            'nomenclature' => $this->whenLoaded('nomenclature', fn () => new NomenclatureResource($this->nomenclature)),
            'quantity' => (float) $this->quantity,
            'technology_route_id' => $this->technology_route_id,
            'technology_route' => $this->whenLoaded('technologyRoute'),
            'status' => $this->status,
            'planned_start' => $this->planned_start?->toDateString(),
            'planned_end' => $this->planned_end?->toDateString(),
            'started_at' => $this->started_at?->toIso8601String(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'executions' => OperationsExecutionResource::collection($this->whenLoaded('executions')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
