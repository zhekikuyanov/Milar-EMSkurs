<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class EquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unique = 'unique:equipment,code';
        if ($this->route('equipment')) {
            $unique .= ',' . $this->route('equipment')->id;
        }
        return [
            'code' => ['required', 'string', 'max:50', $unique],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,repair,inactive'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'description' => ['nullable', 'string'],
        ];
    }
}
