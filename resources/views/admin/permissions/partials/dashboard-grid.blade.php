@foreach($permissions as $permission)
    @if($user->hasAnyPermissionInTree($permission))
        @if(!empty($permission->url))
            <div class="col-4 col-sm-3 dashboard-item">
                <a href="{{ route($permission->url) }}" class="dashboard-link">
                     
                    <div class="app-icon-circle" style="background-color: {{ $permission->color ?? '#007bff' }};">
                        <i data-feather="{{ $permission->icon ?? 'grid' }}"></i>
                    </div>

                    <div class="app-icon-label">
                        {{ $permission->label ?? $permission->name }}
                    </div>
                </a>
            </div> 
        @endif

        {{-- Recurse children --}}
        @if($permission->children && $permission->children->count())
            @include('admin.permissions.partials.dashboard-grid', [
                'permissions' => $permission->children,
                'user' => $user
            ])
        @endif
    @endif
@endforeach
