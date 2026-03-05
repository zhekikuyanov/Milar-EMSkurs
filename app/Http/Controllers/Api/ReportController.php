<?php

namespace App\Http\Controllers\Api;

use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function productionSummary(Request $request): JsonResponse
    {
        $data = $this->reportService->productionSummary(
            $request->date_from,
            $request->date_to
        );
        return $this->success($data);
    }

    public function oee(Request $request): JsonResponse
    {
        $data = $this->reportService->oee($request->date_from, $request->date_to);
        return $this->success($data);
    }

    public function defectsAnalysis(Request $request): JsonResponse
    {
        $data = $this->reportService->defectsAnalysis($request->date_from, $request->date_to);
        return $this->success($data);
    }

    public function export(Request $request, string $type): JsonResponse
    {
        // Запуск фоновой задачи на экспорт (заглушка — в реальности dispatch job)
        $dateFrom = $request->date_from ?? now()->startOfMonth()->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();
        $accept = $type === 'production' ? $this->reportService->productionSummary($dateFrom, $dateTo)
            : ($type === 'defects' ? $this->reportService->defectsAnalysis($dateFrom, $dateTo)
            : $this->reportService->oee($dateFrom, $dateTo));
        return $this->success([
            'message' => 'Экспорт можно реализовать через очередь (Excel/PDF).',
            'data' => $accept,
        ]);
    }
}
