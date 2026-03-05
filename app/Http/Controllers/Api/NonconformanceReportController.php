<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\NonconformanceReportRequest;
use App\Http\Resources\Api\NonconformanceReportResource;
use App\Models\NonconformanceReport;
use App\Services\AuditService;
use App\Services\NonconformanceReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NonconformanceReportController extends Controller
{
    public function __construct(
        private AuditService $audit,
        private NonconformanceReportService $ncrService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = NonconformanceReport::with(['defect', 'nomenclature', 'creator'])->orderByDesc('created_at');
        if ($request->filled('defect_id')) {
            $query->where('defect_id', $request->defect_id);
        }
        if ($request->filled('batch_number')) {
            $query->where('batch_number', $request->batch_number);
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(NonconformanceReportResource::collection($items));
    }

    public function store(NonconformanceReportRequest $request): JsonResponse
    {
        $data = array_merge($request->validated(), [
            'number' => $this->ncrService->generateNumber(),
            'created_by' => auth()->id(),
        ]);
        $ncr = NonconformanceReport::create($data);
        $this->audit->log('nonconformance_report.created', $ncr);
        return $this->success(new NonconformanceReportResource($ncr->load(['defect', 'creator'])), 'Акт о браке создан', 201);
    }

    public function show(NonconformanceReport $nonconformanceReport): JsonResponse
    {
        return $this->success(new NonconformanceReportResource($nonconformanceReport->load(['defect', 'nomenclature', 'creator', 'productionOrder'])));
    }

    public function update(NonconformanceReportRequest $request, NonconformanceReport $nonconformanceReport): JsonResponse
    {
        $nonconformanceReport->update($request->validated());
        return $this->success(new NonconformanceReportResource($nonconformanceReport->fresh()->load('defect')));
    }

    public function destroy(NonconformanceReport $nonconformanceReport): JsonResponse
    {
        $this->audit->log('nonconformance_report.deleted', $nonconformanceReport);
        $nonconformanceReport->delete();
        return $this->success(null, 'Акт удалён');
    }
}
