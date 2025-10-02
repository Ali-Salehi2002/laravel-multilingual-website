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
       $user = Auth::user();

        // load ALL top-level permissions with full recursive children
        $topLevelPermissions = Permission::with('childrenRecursive')
            ->whereNull('parent_id')
            ->orderBy('id')
            ->get();

        return view('admin.index', compact('topLevelPermissions', 'user'));
    }
} 
