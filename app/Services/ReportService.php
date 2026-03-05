<?php

namespace App\Services;

use App\Models\NonconformanceReport;
use App\Models\OperationsExecution;
use App\Models\ProductionOrder;
use App\Models\QualityControl;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function productionSummary(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = ProductionOrder::query();
        if ($dateFrom) {
            $query->whereDate('planned_start', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('planned_end', '<=', $dateTo);
        }
        $orders = $query->with('nomenclature')->get();
        $byStatus = $orders->groupBy('status');
        $totalPlanned = $orders->sum('quantity');
        $completed = $orders->where('status', 'completed');
        $totalCompleted = $completed->sum('quantity');
        return [
            'period' => ['from' => $dateFrom, 'to' => $dateTo],
            'total_orders' => $orders->count(),
            'by_status' => $byStatus->map(fn ($g) => $g->count())->toArray(),
            'planned_quantity' => $totalPlanned,
            'completed_quantity' => $totalCompleted,
            'plan_fulfillment_percent' => $totalPlanned > 0 ? round($totalCompleted / $totalPlanned * 100, 2) : 0,
        ];
    }

    public function oee(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $dateFrom = $dateFrom ? Carbon::parse($dateFrom) : now()->startOfMonth();
        $dateTo = $dateTo ? Carbon::parse($dateTo) : now();
        $executions = OperationsExecution::whereBetween('started_at', [$dateFrom, $dateTo])
            ->where('status', 'completed')
            ->get();
        $totalGood = $executions->sum('quantity_good');
        $totalDefect = $executions->sum('quantity_defect');
        $total = $totalGood + $totalDefect;
        $availability = 1; // упрощённо
        $performance = $total > 0 ? $totalGood / $total : 0;
        $quality = $total > 0 ? $totalGood / $total : 0;
        $oee = $availability * $performance * $quality;
        return [
            'period' => ['from' => $dateFrom->toDateString(), 'to' => $dateTo->toDateString()],
            'total_quantity' => $total,
            'quantity_good' => $totalGood,
            'quantity_defect' => $totalDefect,
            'availability' => round($availability, 4),
            'performance' => round($performance, 4),
            'quality' => round($quality, 4),
            'oee' => round($oee * 100, 2),
        ];
    }

    public function defectsAnalysis(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = NonconformanceReport::with('defect')->select('defect_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('COUNT(*) as count'));
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        $items = $query->groupBy('defect_id')->get();
        $byDefect = $items->map(fn ($r) => [
            'defect_id' => $r->defect_id,
            'defect' => $r->defect?->name,
            'count' => $r->count,
            'total_quantity' => (float) $r->total_quantity,
        ])->toArray();
        return [
            'period' => ['from' => $dateFrom, 'to' => $dateTo],
            'by_defect' => array_values($byDefect),
        ];
    }
}
