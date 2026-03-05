<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\RouteOperationRequest;
use App\Http\Requests\Api\TechnologyRouteRequest;
use App\Http\Resources\Api\TechnologyRouteResource;
use App\Models\RouteOperation;
use App\Models\TechnologyRoute;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TechnologyRouteController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = TechnologyRoute::with('nomenclature')->orderBy('code');
        if ($request->filled('nomenclature_id')) {
            $query->where('nomenclature_id', $request->nomenclature_id);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(TechnologyRouteResource::collection($items));
    }

    public function store(TechnologyRouteRequest $request): JsonResponse
    {
        $route = TechnologyRoute::create($request->validated());
        $this->audit->log('technology_route.created', $route, null, $route->toArray());
        return $this->success(new TechnologyRouteResource($route->load('nomenclature')), 'Маршрут создан', 201);
    }

    public function show(TechnologyRoute $technology_route): JsonResponse
    {
        return $this->success(new TechnologyRouteResource($technology_route->load(['nomenclature', 'routeOperations.equipment'])));
    }

    public function update(TechnologyRouteRequest $request, TechnologyRoute $technology_route): JsonResponse
    {
        $old = $technology_route->toArray();
        $technology_route->update($request->validated());
        $this->audit->log('technology_route.updated', $technology_route, $old, $technology_route->toArray());
        return $this->success(new TechnologyRouteResource($technology_route->load('nomenclature')));
    }

    public function destroy(TechnologyRoute $technology_route): JsonResponse
    {
        $this->audit->log('technology_route.deleted', $technology_route, $technology_route->toArray(), null);
        $technology_route->delete();
        return $this->success(null, 'Маршрут удалён');
    }

    public function addOperation(RouteOperationRequest $request, TechnologyRoute $technology_route): JsonResponse
    {
        $op = $technology_route->routeOperations()->create($request->validated());
        $this->audit->log('route_operation.added', $op);
        return $this->success($op->load('equipment'), 'Операция добавлена', 201);
    }

    public function removeOperation(TechnologyRoute $technology_route, RouteOperation $operation): JsonResponse
    {
        if ($operation->technology_route_id !== $technology_route->id) {
            return $this->error('Операция не принадлежит данному маршруту.', [], 404);
        }
        $this->audit->log('route_operation.removed', $operation);
        $operation->delete();
        return $this->success(null, 'Операция удалена');
    }
}
