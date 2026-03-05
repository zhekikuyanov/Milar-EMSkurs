<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NonconformanceReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'defect_id' => $this->defect_id,
            'defect' => $this->whenLoaded('defect'),
            'nomenclature_id' => $this->nomenclature_id,
            'batch_number' => $this->batch_number,
            'production_order_id' => $this->production_order_id,
            'operations_execution_id' => $this->operations_execution_id,
            'quantity' => (float) $this->quantity,
            'decision' => $this->decision,
            'created_by' => $this->created_by,
            'creator' => $this->whenLoaded('creator'),
            'comment' => $this->comment,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
