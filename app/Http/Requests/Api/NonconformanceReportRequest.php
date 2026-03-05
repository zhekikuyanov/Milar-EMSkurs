<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class NonconformanceReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'defect_id' => ['required', 'exists:defects,id'],
            'nomenclature_id' => ['nullable', 'exists:nomenclature,id'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'production_order_id' => ['nullable', 'exists:production_orders,id'],
            'operations_execution_id' => ['nullable', 'exists:operations_execution,id'],
            'quantity' => ['required', 'numeric', 'min:0.0001'],
            'decision' => ['nullable', 'in:scrap,rework,use_as_is'],
            'comment' => ['nullable', 'string'],
        ];
    }
}
