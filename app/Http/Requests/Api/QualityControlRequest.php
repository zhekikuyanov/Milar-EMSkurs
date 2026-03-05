<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class QualityControlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:input,process,acceptance'],
            'nomenclature_id' => ['nullable', 'exists:nomenclature,id'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'production_order_id' => ['nullable', 'exists:production_orders,id'],
            'operations_execution_id' => ['nullable', 'exists:operations_execution,id'],
            'inspected_at' => ['required', 'date'],
            'result' => ['required', 'in:passed,failed'],
            'quantity_checked' => ['nullable', 'numeric', 'min:0'],
            'quantity_rejected' => ['nullable', 'numeric', 'min:0'],
            'comment' => ['nullable', 'string'],
        ];
    }
}
