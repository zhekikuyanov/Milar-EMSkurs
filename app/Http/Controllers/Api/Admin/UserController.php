<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use App\Http\Resources\Api\UserResource;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $query = User::with('role')->orderBy('name');
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        $items = $query->paginate($request->integer('per_page', 15));
        return $this->success(UserResource::collection($items));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => 'required|exists:roles,id',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);
        $this->audit->log('admin.user.created', $user);
        return $this->success(new UserResource($user->load('role')), 'Пользователь создан', 201);
    }

    public function show(User $user): JsonResponse
    {
        return $this->success(new UserResource($user->load('role')));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role_id' => 'sometimes|exists:roles,id',
            'is_active' => 'sometimes|boolean',
        ]);
        $old = $user->toArray();
        $user->update($request->only(['name', 'email', 'role_id', 'is_active']));
        $this->audit->log('admin.user.updated', $user, $old, $user->toArray());
        return $this->success(new UserResource($user->load('role')));
    }

    public function destroy(User $user): JsonResponse
    {
        $this->audit->log('admin.user.deleted', $user);
        $user->delete();
        return $this->success(null, 'Пользователь удалён');
    }

    public function register(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $user->update(['password' => Hash::make($request->password)]);
        $this->audit->log('admin.user.password_changed', $user);
        return $this->success(new UserResource($user->load('role')));
    }

    public function block(User $user): JsonResponse
    {
        $user->update(['is_active' => false]);
        $user->tokens()->delete();
        $this->audit->log('admin.user.blocked', $user);
        return $this->success(new UserResource($user->load('role')));
    }

    public function setRole(Request $request, User $user): JsonResponse
    {
        $request->validate(['role_id' => 'required|exists:roles,id']);
        $user->update(['role_id' => $request->role_id]);
        $this->audit->log('admin.user.role_changed', $user);
        return $this->success(new UserResource($user->load('role')));
    }
}
