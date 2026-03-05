<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BomItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'bom_id' => $this->bom_id,
            'nomenclature_id' => $this->nomenclature_id,
            'nomenclature' => $this->whenLoaded('nomenclature', fn () => new NomenclatureResource($this->nomenclature)),
            'quantity' => (float) $this->quantity,
            'unit' => $this->unit,
            'sequence' => $this->sequence,
        ];
    }
}
