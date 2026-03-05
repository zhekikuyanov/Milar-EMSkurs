<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use App\Http\Resources\Api\RoleResource;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $roles = Role::with('permissions')->orderBy('name')->paginate($request->integer('per_page', 15));
        return $this->success(RoleResource::collection($roles));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
            'display_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'permission_ids' => 'nullable|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);
        $role = Role::create($request->only(['name', 'display_name', 'description']));
        if ($request->filled('permission_ids')) {
            $role->permissions()->sync($request->permission_ids);
        }
        return $this->success(new RoleResource($role->load('permissions')), 'Роль создана', 201);
    }

    public function show(Role $role): JsonResponse
    {
        return $this->success(new RoleResource($role->load('permissions')));
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:50|unique:roles,name,' . $role->id,
            'display_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'permission_ids' => 'nullable|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);
        $role->update($request->only(['name', 'display_name', 'description']));
        if ($request->has('permission_ids')) {
            $role->permissions()->sync($request->permission_ids ?? []);
        }
        return $this->success(new RoleResource($role->load('permissions')));
    }

    public function destroy(Role $role): JsonResponse
    {
        $role->delete();
        return $this->success(null, 'Роль удалена');
    }
}
