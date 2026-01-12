<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class UserService
{
    public function getAllUsers()
    {
        return User::with('roles')->latest()->get();
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->syncRoles($data['role']);
        });
        return $user;
    }

    public function updateUser(User $user, array $data): User
    {
        if ($user->id === auth()->id() && $data['role'] !== $user->roles->first()->name) {
            throw new \Exception("Anda tidak bisa mengubah role anda sendiri demi keamanan.");
        }
        return DB::transaction(function () use ($user, $data){
            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }

            $user->update($updateData);

            if (isset($data['role'])) {
                $user->syncRoles($data['role']);
            }

            return $user;
        });
    }

    public function deleteUser(User $user): bool
    {
        if ($user->id === auth()->id()) {
            throw new Exception("Anda tidak bisa menghapus akun sendiri.");
        }
        
        if ($user->hasRole('super-admin')) {
             throw new Exception("Super Admin tidak bisa dihapus.");
        }

        return $user->delete();
    }

}