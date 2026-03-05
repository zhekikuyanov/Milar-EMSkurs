<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\BomItemRequest;
use App\Http\Requests\Api\BomRequest;
use App\Http\Resources\Api\BomResource;
use App\Models\Bom;
use App\Models\BomItem;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BomController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = Bom::with('nomenclature')->orderBy('code');
        if ($request->filled('nomenclature_id')) {
            $query->where('nomenclature_id', $request->nomenclature_id);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(BomResource::collection($items));
    }

    public function store(BomRequest $request): JsonResponse
    {
        $bom = Bom::create($request->validated());
        $this->audit->log('bom.created', $bom, null, $bom->toArray());
        return $this->success(new BomResource($bom->load('nomenclature')), 'Спецификация создана', 201);
    }

    public function show(Bom $bom): JsonResponse
    {
        return $this->success(new BomResource($bom->load(['nomenclature', 'items.nomenclature'])));
    }

    public function update(BomRequest $request, Bom $bom): JsonResponse
    {
        $old = $bom->toArray();
        $bom->update($request->validated());
        $this->audit->log('bom.updated', $bom, $old, $bom->toArray());
        return $this->success(new BomResource($bom->load('nomenclature')));
    }

    public function destroy(Bom $bom): JsonResponse
    {
        $this->audit->log('bom.deleted', $bom, $bom->toArray(), null);
        $bom->delete();
        return $this->success(null, 'Спецификация удалена');
    }

    public function addItem(BomItemRequest $request, Bom $bom): JsonResponse
    {
        $maxSeq = $bom->items()->max('sequence') ?? 0;
        $item = $bom->items()->create(array_merge($request->validated(), ['sequence' => $maxSeq + 1]));
        $this->audit->log('bom.item_added', $item);
        return $this->success($item->load('nomenclature'), 'Позиция добавлена', 201);
    }

    public function removeItem(Bom $bom, BomItem $item): JsonResponse
    {
        if ($item->bom_id !== $bom->id) {
            return $this->error('Позиция не принадлежит данной спецификации.', [], 404);
        }
        $this->audit->log('bom.item_removed', $item);
        $item->delete();
        return $this->success(null, 'Позиция удалена');
    }
}
