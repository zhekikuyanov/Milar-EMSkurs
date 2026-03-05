<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\NomenclatureRequest;
use App\Http\Resources\Api\NomenclatureResource;
use App\Models\Nomenclature;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NomenclatureController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = Nomenclature::query()->orderBy('code');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('code', 'like', "%{$s}%")->orWhere('name', 'like', "%{$s}%"));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(NomenclatureResource::collection($items));
    }

    public function store(NomenclatureRequest $request): JsonResponse
    {
        $nomenclature = Nomenclature::create($request->validated());
        $this->audit->log('nomenclature.created', $nomenclature, null, $nomenclature->toArray());
        return $this->success(new NomenclatureResource($nomenclature), 'Номенклатура создана', 201);
    }

    public function show(Nomenclature $nomenclature): JsonResponse
    {
        return $this->success(new NomenclatureResource($nomenclature));
    }

    public function update(NomenclatureRequest $request, Nomenclature $nomenclature): JsonResponse
    {
        $old = $nomenclature->toArray();
        $nomenclature->update($request->validated());
        $this->audit->log('nomenclature.updated', $nomenclature, $old, $nomenclature->toArray());
        return $this->success(new NomenclatureResource($nomenclature));
    }

    public function destroy(Nomenclature $nomenclature): JsonResponse
    {
        $this->audit->log('nomenclature.deleted', $nomenclature, $nomenclature->toArray(), null);
        $nomenclature->delete();
        return $this->success(null, 'Номенклатура удалена');
    }
}
