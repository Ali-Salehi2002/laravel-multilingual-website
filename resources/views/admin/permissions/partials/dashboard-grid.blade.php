@foreach($permissions as $permission)
    @if($user->hasAnyPermissionInTree($permission))
        @if(!empty($permission->url))
            <div class="col-4 col-sm-3 dashboard-item">
                <a href="{{ route($permission->url) }}" class="dashboard-link">
                    @php
                        // Generate consistent color based on permission name
                        $colorClasses = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-purple', 'bg-orange', 'bg-teal'];
                        $colorIndex = crc32($permission->name) % count($colorClasses);
                        $colorClass = $colorClasses[$colorIndex];
                    @endphp
                    
                    <div class="app-icon-circle {{ $colorClass }}">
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