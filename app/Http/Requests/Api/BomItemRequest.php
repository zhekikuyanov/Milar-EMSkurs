<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class BomItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomenclature_id' => ['required', 'exists:nomenclature,id'],
            'quantity' => ['required', 'numeric', 'min:0.0001'],
            'unit' => ['nullable', 'string', 'max:20'],
            'sequence' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
