@foreach($permissions as $permission)
    @if($user->hasAnyPermissionInTree($permission))

        {{-- If this permission has a URL, render it --}}
        @if(!empty($permission->url))
            <div class="col-4 d-flex justify-content-center mb-4">
               <a href="{{ route($permission->url) }}" class="text-decoration-none text-center">

                    <div class="app-icon-circle mb-2">
                        <i class="{{ $permission->icon ?? 'bi bi-grid' }}"></i>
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
