<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\User\StoreUserRequest; 
use App\Http\Requests\User\UpdateUserRequest;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'data' => $this->userService->getAllUsers()
            ]);
        }

        $roles = Role::where('name', '!=', 'super-admin')->pluck('name');
        if(auth()->user()->hasRole('super-admin')) {
             $roles = Role::pluck('name');
        }

        return view('users.index', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $this->userService->createUser($request->validated());
            return response()->json(['message' => 'User berhasil dibuat']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $this->userService->updateUser($user, $request->validated());
            return response()->json(['message' => 'User berhasil diupdate']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function destroy(User $user)
    {
        try {
            $this->userService->deleteUser($user);
            return response()->json(['message' => 'User berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}