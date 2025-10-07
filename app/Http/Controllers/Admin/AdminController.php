<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user(); 

        // 1. Get all permissions with valid URLs
        $permissions = Permission::whereNotNull('url')
            ->where('url', '!=', '')
            ->get();

        // 2. Keep only those user can access
        $userPermissions = $permissions->filter(fn($p) => $user->hasAnyPermissionInTree($p));

        // 3. Only replace ".index" with ".create" of same base
        $unique = [];

        foreach ($userPermissions as $perm) {
            $baseParts = explode('.', $perm->url);
            $base = $baseParts[0] ?? $perm->url;
            $action = $baseParts[1] ?? null;

            if (!isset($unique[$perm->url])) {
                // if ".create" and we already stored ".index" of same base → replace it
                if ($action === 'create' && isset($unique[$base . '.index'])) {
                    unset($unique[$base . '.index']);
                }
                $unique[$perm->url] = $perm;
            }
        }

        // 4. Return the final set (preserve insertion order)
        $userPermissions = collect(array_values($unique));

        return view('admin.index', compact('userPermissions', 'user'));
    }

} 
