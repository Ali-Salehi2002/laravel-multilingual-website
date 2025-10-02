@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="admin-dashboard container my-4" dir="rtl">
    <h4 class="mb-4 text-dark fw-bold">دسترسی‌های من</h4>

    <div class="row g-4 justify-content-center">
        @foreach($processedPermissions as $permission)
            @if(!empty($permission->url))
                <div class="col-4 col-sm-3 dashboard-item">
                    <a href="{{ route($permission->url) }}" class="dashboard-link">
                        @php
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

            {{-- Recursively render children --}}
            @if($permission->children && $permission->children->count())
                @include('admin.permissions.partials.dashboard-grid', [
                    'permissions' => $permission->children,
                    'user' => $user
                ])
            @endif
        @endforeach
    </div>
</div> 

@endcomponent
