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

    // 3. Group by "resource base" (everything except the last dot segment)
    $grouped = [];

    foreach ($userPermissions as $perm) {
        $parts = explode('.', $perm->url);

        if (count($parts) > 1) {
            $action = array_pop($parts);            // last segment = action
            $base = implode('.', $parts);          // everything else = base
        } else {
            $action = null;                        // no action present
            $base = $perm->url;
        }

        // ensure group exists
        if (!isset($grouped[$base])) {
            $grouped[$base] = []; // map action => Permission
        }

        // store permission keyed by action (use action or unique key for null)
        $key = $action ?? '__no_action__';
        $grouped[$base][$key] = $perm;
    }

    // 4. Build final collection:
    //    Prefer .create, else .index, but keep other actions too (so nothing is lost)
    $final = collect();

    foreach ($grouped as $base => $actions) {
        // pick primary: create > index > first available
        if (isset($actions['create'])) {
            $final->push($actions['create']);
        } elseif (isset($actions['index'])) {
            $final->push($actions['index']);
        } else {
            // pick first action as primary (so each base shows at least one item)
            $first = reset($actions);
            if ($first) $final->push($first);
        }

        // then push remaining actions (so user sees all permissions)
        foreach ($actions as $key => $perm) {
            // skip the already pushed primary
            if (
                (isset($actions['create']) && $perm === $actions['create']) ||
                (isset($actions['index'])  && $perm === $actions['index'] && !isset($actions['create']))
            ) {
                continue;
            }

            // avoid pushing duplicate object references
            if (!$final->contains(fn($x) => $x->id === $perm->id)) {
                $final->push($perm);
            }
        }
    }

    // optional: keep deterministic order (by url)
    $final = $final->sortBy('url')->values();

    return view('admin.index', [
        'userPermissions' => $final,
        'user' => $user,
    ]);
}



} 
