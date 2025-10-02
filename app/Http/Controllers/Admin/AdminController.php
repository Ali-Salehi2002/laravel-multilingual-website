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

        // Filter and preprocess permissions
        $processedPermissions = $this->filterPermissions($topLevelPermissions, $user);

        return view('admin.index', compact('processedPermissions', 'user'));
    }

    /**
     * Recursively filter permissions to prefer .create over .index
     * and remove permissions the user cannot access.
     *
     * @param \Illuminate\Support\Collection|array $permissions
     * @param \App\Models\User $user
     * @return \Illuminate\Support\Collection
     */
   private function filterPermissions($permissions, $user)
    {
        $result = collect();

        foreach ($permissions as $permission) {
            // Skip if user does not have access
            if (!$user->hasAnyPermissionInTree($permission)) continue;

            // Recursively filter children first
            $children = $permission->children && $permission->children->count()
                ? $this->filterPermissions($permission->children, $user)
                : collect();

            // Group children by base route and pick .create over .index
            if ($children->count()) {
                $groupedChildren = [];
                foreach ($children as $child) {
                    $base = explode('.', $child->url)[0] ?? $child->url;
                    if (!isset($groupedChildren[$base])) {
                        $groupedChildren[$base] = [];
                    }
                    $groupedChildren[$base][] = $child;
                }

                $finalChildren = collect();
                foreach ($groupedChildren as $base => $group) {
                    $finalChildren->push(
                        collect($group)->first(fn($p) => str_ends_with($p->url, 'create')) ?? $group[0]
                    );
                }

                $children = $finalChildren;
            }

            // Skip the permission if it has no URL and no visible children
            if (empty($permission->url) && $children->isEmpty()) continue;

            $permission->children = $children;
            $result->push($permission);
        }

        return $result;
    }

}
