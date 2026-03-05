<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QualityControlResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'nomenclature_id' => $this->nomenclature_id,
            'batch_number' => $this->batch_number,
            'production_order_id' => $this->production_order_id,
            'operations_execution_id' => $this->operations_execution_id,
            'inspector_id' => $this->inspector_id,
            'inspected_at' => $this->inspected_at?->toIso8601String(),
            'result' => $this->result,
            'quantity_checked' => (float) $this->quantity_checked,
            'quantity_rejected' => (float) $this->quantity_rejected,
            'comment' => $this->comment,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
