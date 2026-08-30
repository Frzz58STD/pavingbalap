<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::role('admin')
            ->with('roles', 'permissions')
            ->latest()
            ->get();

        return view(
            'backend.admin.index',
            compact('admins')
        );
    }

    public function edit(User $user)
    {
        abort_unless(
            $user->hasRole('admin'),
            404
        );

        $permissions = Permission::orderBy('name')->get();

        $userPermissions = $user
            ->permissions
            ->pluck('name')
            ->toArray();

        return view(
            'backend.admin.edit',
            compact(
                'user',
                'permissions',
                'userPermissions'
            )
        );
    }

    public function update(
        Request $request,
        User $user
    ) {
        abort_unless(
            $user->hasRole('admin'),
            404
        );

        $request->validate([
            'permissions' => [
                'nullable',
                'array'
            ],

            'permissions.*' => [
                'exists:permissions,name'
            ],
        ]);

        $user->syncPermissions(
            $request->permissions ?? []
        );

        return redirect()
            ->route('admin.admins.index')
            ->with(
                'success',
                'Permission admin berhasil diperbarui.'
            );
    }
}