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

        // 3. Normalize: always prefer ".create" over ".index"
        $grouped = [];

        foreach ($userPermissions as $perm) {
            $parts = explode('.', $perm->url);
            $base = $parts[0] ?? $perm->url;
            $action = $parts[1] ?? null;

            // Initialize group if needed
            if (!isset($grouped[$base])) {
                $grouped[$base] = [
                    'index' => null,
                    'create' => null,
                ];
            }

            // Store by type
            if ($action === 'create') {
                $grouped[$base]['create'] = $perm;
            } elseif ($action === 'index') {
                $grouped[$base]['index'] = $perm;
            } else {
                // other actions (optional)
                $grouped[$base][$action ?? 'other'] = $perm;
            }
        }

        // 4. Pick .create if available, else .index
        $final = collect();

        foreach ($grouped as $base => $actions) {
            if ($actions['create']) {
                $final->push($actions['create']);
            } elseif ($actions['index']) {
                $final->push($actions['index']);
            }
        }

        return view('admin.index', [
            'userPermissions' => $final,
            'user' => $user,
        ]);
    }


} 
