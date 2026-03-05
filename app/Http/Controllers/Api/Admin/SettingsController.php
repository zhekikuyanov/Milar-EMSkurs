<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = [
            'email_notifications' => Cache::get('settings.email_notifications', true),
            'downtime_reasons' => Cache::get('settings.downtime_reasons', ['Ремонт', 'Настройка', 'Отсутствие материала', 'Другое']),
            'defect_categories' => Cache::get('settings.defect_categories', ['input', 'process', 'output']),
        ];
        return $this->success($settings);
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'downtime_reasons' => 'nullable|array',
            'downtime_reasons.*' => 'string|max:255',
            'defect_categories' => 'nullable|array',
        ]);
        if ($request->has('email_notifications')) {
            Cache::put('settings.email_notifications', $request->boolean('email_notifications'));
        }
        if ($request->has('downtime_reasons')) {
            Cache::put('settings.downtime_reasons', $request->downtime_reasons);
        }
        if ($request->has('defect_categories')) {
            Cache::put('settings.defect_categories', $request->defect_categories);
        }
        $settings = [
            'email_notifications' => Cache::get('settings.email_notifications', true),
            'downtime_reasons' => Cache::get('settings.downtime_reasons', []),
            'defect_categories' => Cache::get('settings.defect_categories', []),
        ];
        return $this->success($settings);
    }
}
