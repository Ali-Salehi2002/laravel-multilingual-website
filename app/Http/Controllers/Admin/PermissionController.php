<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('children')->whereNull('parent_id')->get();
        return view('admin.helpers-data.permissions.all', compact('permissions'));
    }

    public function create()
    {
        $permissions = Permission::all();
        return view('admin.helpers-data.permissions.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
            'label' => 'nullable|string',
            'parent_id' => 'nullable|exists:permissions,id',
            'url' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/']
        ]);

        Permission::create($request->only('name', 'label', 'parent_id','url','icon','color'));

        return redirect()->route('permissions.index')->with('success', 'دسترسی جدید اضافه شد.');
    }


    public function edit(Permission $permission)
    {
        $permissions = Permission::where('id', '!=', $permission->id)->get();
        return view('admin.helpers-data.permissions.edit', compact('permission', 'permissions'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $permission->id,
            'label' => 'nullable|string',
            'parent_id' => 'nullable|exists:permissions,id',
            'url' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/']
        ]);

        $permission->update($request->only('name', 'label', 'parent_id','url','icon','color'));

        return redirect()->route('permissions.index')->with('success', 'دسترسی بروزرسانی شد.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'دسترسی حذف شد.');
    }
}
