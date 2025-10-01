@foreach($permissions as $permission)
    @if($user->hasAnyPermissionInTree($permission))
        @if(!empty($permission->url))
            <div class="col-4 d-flex justify-content-center mb-4">
                <a href="{{ route($permission->url) }}" class="text-decoration-none text-center dashboard-icon-link">

                    <div class="app-icon-circle {{ $permission->color ?? 'bg-primary' }}">
                        <i data-feather="{{ $permission->icon ?? 'grid' }}"></i>
                    </div>

                    <div class="app-icon-label">
                        {{ $permission->label ?? $permission->name }}
                    </div>
                </a>
            </div>
        @endif

        @if($permission->children && $permission->children->count())
            @include('admin.permissions.partials.dashboard-grid', [
                'permissions' => $permission->children,
                'user' => $user
            ])
        @endif
    @endif
@endforeach
