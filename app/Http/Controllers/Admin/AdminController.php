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

         $topLevelPermission = Permission::whereNull('parent_id')->with('children')->first();

        return view('admin.index', compact('topLevelPermission', 'user'));
    }
}
