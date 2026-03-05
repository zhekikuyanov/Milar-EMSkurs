<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteOperationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'technology_route_id' => $this->technology_route_id,
            'sequence' => $this->sequence,
            'name' => $this->name,
            'equipment_id' => $this->equipment_id,
            'equipment' => $this->whenLoaded('equipment', fn () => new EquipmentResource($this->equipment)),
            'norm_time_minutes' => $this->norm_time_minutes ? (float) $this->norm_time_minutes : null,
            'description' => $this->description,
        ];
    }
}
