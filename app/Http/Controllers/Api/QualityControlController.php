<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\QualityControlRequest;
use App\Http\Resources\Api\QualityControlResource;
use App\Models\QualityControl;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QualityControlController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = QualityControl::with(['nomenclature', 'inspector'])->orderByDesc('inspected_at');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }
        if ($request->filled('batch_number')) {
            $query->where('batch_number', $request->batch_number);
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(QualityControlResource::collection($items));
    }

    public function store(QualityControlRequest $request): JsonResponse
    {
        $data = array_merge($request->validated(), ['inspector_id' => auth()->id()]);
        $qc = QualityControl::create($data);
        $this->audit->log('quality_control.created', $qc);
        return $this->success(new QualityControlResource($qc), 'Контроль зафиксирован', 201);
    }

    public function show(QualityControl $qualityControl): JsonResponse
    {
        return $this->success(new QualityControlResource($qualityControl->load(['nomenclature', 'inspector', 'productionOrder'])));
    }

    public function update(QualityControlRequest $request, QualityControl $qualityControl): JsonResponse
    {
        $qualityControl->update($request->validated());
        return $this->success(new QualityControlResource($qualityControl->fresh()));
    }

    public function destroy(QualityControl $qualityControl): JsonResponse
    {
        $this->audit->log('quality_control.deleted', $qualityControl);
        $qualityControl->delete();
        return $this->success(null, 'Запись удалена');
    }
}
