<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ProductionOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $order = $this->route('production_order');
        $uniqueNumber = 'unique:production_orders,number';
        if ($order) {
            $uniqueNumber .= ',' . $order->id;
        }
        return [
            'number' => ['required', 'string', 'max:50', $uniqueNumber],
            'nomenclature_id' => ['required', 'exists:nomenclature,id'],
            'quantity' => ['required', 'numeric', 'min:0.0001'],
            'technology_route_id' => ['required', 'exists:technology_routes,id'],
            'planned_start' => ['nullable', 'date'],
            'planned_end' => ['nullable', 'date', 'after_or_equal:planned_start'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
