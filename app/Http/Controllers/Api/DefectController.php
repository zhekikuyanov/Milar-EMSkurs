<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\DefectRequest;
use App\Http\Resources\Api\DefectResource;
use App\Models\Defect;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DefectController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = Defect::query()->orderBy('code');
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(DefectResource::collection($items));
    }

    public function store(DefectRequest $request): JsonResponse
    {
        $defect = Defect::create($request->validated());
        $this->audit->log('defect.created', $defect, null, $defect->toArray());
        return $this->success(new DefectResource($defect), 'Дефект создан', 201);
    }

    public function show(Defect $defect): JsonResponse
    {
        return $this->success(new DefectResource($defect));
    }

    public function update(DefectRequest $request, Defect $defect): JsonResponse
    {
        $old = $defect->toArray();
        $defect->update($request->validated());
        $this->audit->log('defect.updated', $defect, $old, $defect->toArray());
        return $this->success(new DefectResource($defect));
    }

    public function destroy(Defect $defect): JsonResponse
    {
        $this->audit->log('defect.deleted', $defect, $defect->toArray(), null);
        $defect->delete();
        return $this->success(null, 'Дефект удалён');
    }
}
