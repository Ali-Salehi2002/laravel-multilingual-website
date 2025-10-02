<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
      public function index()
    {
        $user = auth()->user();

        // Fetch top-level permissions and eager load children recursively
        $topLevelPermissions = Permission::whereNull('parent_id')
            ->with('childrenRecursive') // custom relation for unlimited depth
            ->get();

        return view('admin.index', compact('topLevelPermissions', 'user'));
    }
} 
