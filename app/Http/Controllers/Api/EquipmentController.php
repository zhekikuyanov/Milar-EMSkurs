<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\EquipmentRequest;
use App\Http\Resources\Api\EquipmentResource;
use App\Models\Equipment;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = Equipment::with('warehouse')->orderBy('code');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(EquipmentResource::collection($items));
    }

    public function store(EquipmentRequest $request): JsonResponse
    {
        $equipment = Equipment::create($request->validated());
        $this->audit->log('equipment.created', $equipment, null, $equipment->toArray());
        return $this->success(new EquipmentResource($equipment->load('warehouse')), 'Оборудование создано', 201);
    }

    public function show(Equipment $equipment): JsonResponse
    {
        return $this->success(new EquipmentResource($equipment->load('warehouse')));
    }

    public function update(EquipmentRequest $request, Equipment $equipment): JsonResponse
    {
        $old = $equipment->toArray();
        $equipment->update($request->validated());
        $this->audit->log('equipment.updated', $equipment, $old, $equipment->toArray());
        return $this->success(new EquipmentResource($equipment->load('warehouse')));
    }

    public function destroy(Equipment $equipment): JsonResponse
    {
        $this->audit->log('equipment.deleted', $equipment, $equipment->toArray(), null);
        $equipment->delete();
        return $this->success(null, 'Оборудование удалено');
    }
}
