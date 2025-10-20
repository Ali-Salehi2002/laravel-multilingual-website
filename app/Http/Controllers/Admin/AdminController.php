<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tender;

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

        // 3. First pass: identify which bases have .create permissions
        $basesWithCreate = [];
        foreach ($userPermissions as $perm) {
            $baseParts = explode('.', $perm->url);
            $base = $baseParts[0] ?? $perm->url;
            $action = $baseParts[1] ?? null;
            
            if ($action === 'create') {
                $basesWithCreate[$base] = true;
            }
        }

        // 4. Second pass: build the final list
        $unique = [];
        foreach ($userPermissions as $perm) {
            $baseParts = explode('.', $perm->url);
            $base = $baseParts[0] ?? $perm->url;
            $action = $baseParts[1] ?? null;
            
            // Skip .index if .create exists for this base
            if ($action === 'index' && isset($basesWithCreate[$base])) {
                continue;
            }
            
            $unique[$perm->url] = $perm;
        }

        // 5. Return the final set
        $userPermissions = collect(array_values($unique));

        $uncommentedTendersCount = 0;

        if ($user->can('tender-comments.create')) {
            $uncommentedTendersCount = Tender::where('status', 'in_progress')
                ->whereDoesntHave('tenderComments', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->count();
        }

        
        return view('admin.index', compact('userPermissions', 'user' , 'uncommentedTendersCount'));
    }

} 
