<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Permission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

            Gate::before(function ($user) {
                if ($user->isSuperUser()) {
                    return true;
                }
            });

            if (Schema::hasTable('permissions')) {
                // Get all permissions including children
                $permissions = Permission::with('children')->get();

                // Flatten all permissions into a single list
                $allPermissions = collect();
                $permissions->each(function($permission) use ($allPermissions) {
                    $allPermissions->push($permission);
                    if ($permission->children->isNotEmpty()) {
                        $allPermissions = $allPermissions->merge($permission->children);
                    }
                });

                // Remove duplicates just in case
                $allPermissions = $allPermissions->unique('id');

                foreach ($allPermissions as $permission) {
                    if (!Gate::has($permission->name)) {
                        Gate::define($permission->name, function ($user) use ($permission) {
                            // Only check direct assignment
                            return $user->permissions()->where('permissions.id', $permission->id)->exists();
                        });
                    }
                }

            }
        }

}
