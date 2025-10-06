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

        // Fetch top-level permissions and eager load children recursively
        $topLevelPermissions = Permission::whereNull('parent_id')
            ->with('childrenRecursive') // your existing recursive relation
            ->get();

        // Flatten tree and dedupe by resource base (part before first dot).
        // Preference: if any permission for that base ends with '.create' use it.
        $flat = [];

        $flatten = function ($perms) use (&$flat, &$flatten) {
            foreach ($perms as $p) {
                // resource base = part before first dot
                $base = explode('.', $p->url)[0] ?? $p->url;
                $isCreate = Str::endsWith($p->url, '.create');

                // if not set or this one is a create permission, store/override
                if (!isset($flat[$base]) || $isCreate) {
                    $flat[$base] = $p;
                }

                // recurse children
                if (!empty($p->childrenRecursive) && $p->childrenRecursive->count()) {
                    $flatten($p->childrenRecursive);
                }
            }
        };

        $flatten($topLevelPermissions);

        // permissions to show (preserve insertion order)
        $permissionsToShow = array_values($flat);
        // pass both original top-level (if you need elsewhere) and the deduped flat list
        return view('admin.index', compact('topLevelPermissions', 'permissionsToShow', 'user'));
    }
} 
