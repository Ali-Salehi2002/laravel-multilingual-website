<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    
    public function editUserPermissions(User $user)
    {
        $permissions = Permission::with('children')->whereNull('parent_id')->get();

        // Get user's existing permissions
        $userPermissions = $user->permissions()->pluck('id')->toArray();

        return view('admin.helpers-data.permissions.assign', compact('user', 'permissions', 'userPermissions'));
    }

    public function updateUserPermissions(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        // Sync permissions to user
        $user->permissions()->sync($request->permissions ?? []);

        return redirect()->back()->with('success', 'دسترسی‌های کاربر بروزرسانی شد.');
    }
}
