<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Permission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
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

        // Superuser bypass
        Gate::before(function ($user) {
            if ($user->isSuperUser()) {
                return true;
            }
        });

        // Make sure the table exists before querying
        if (\Schema::hasTable('permissions')) {

            // Cache permissions to avoid querying every request
            $permissions = cache()->remember('permissions_all', 3600, function () {
                return \App\Models\Permission::all();
            });

            // Define a gate for each permission
            $permissions->each(function ($permission) {
                Gate::define($permission->name, function ($user) use ($permission) {
                    // Use hierarchical check
                    return $user->hasAnyPermissionInTree($permission);
                });
            });
        }
    }
}
