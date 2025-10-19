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
            $permissions = cache()->remember('permissions_all', 3600, function () {
                return Permission::with('children')->whereNull('parent_id')->get();
            });

            foreach ($permissions as $permission) {
                try {
                    $this->registerPermissionAndChildren($permission);
                } catch (\Throwable $e) {
                    Log::error('Gate registration failed', [
                        'permission' => $permission->name,
                        'error' => $e->getMessage(),
                    ]);
                }
            }


            Log::info('Gates registered', ['count' => count(Gate::abilities())]);
            Log::info('Registered gates', ['gates' => array_keys(Gate::abilities())]);

        }
    }

    protected function registerPermissionAndChildren($permission)
    {
        // Define a gate for this permission
        if (!Gate::has($permission->name)) {
            Gate::define($permission->name, function ($user) use ($permission) {
                return $user->hasAnyPermissionInTree($permission);
            });
        }


        // Recursively register children
        foreach ($permission->children as $child) {
            $this->registerPermissionAndChildren($child);
        }
    }

}
