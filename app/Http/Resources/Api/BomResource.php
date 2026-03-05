<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'nomenclature_id' => $this->nomenclature_id,
            'nomenclature' => $this->whenLoaded('nomenclature', fn () => new NomenclatureResource($this->nomenclature)),
            'version' => $this->version,
            'is_active' => $this->is_active,
            'items' => BomItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
