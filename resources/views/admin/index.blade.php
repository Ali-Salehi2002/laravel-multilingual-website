@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="admin-dashboard container my-4" dir="rtl">
    <h4 class="mb-4">دسترسی‌های من</h4>

    @foreach($topLevelPermissions as $topPermission)
        {{-- Only show if user has any access inside --}}
        @if($user->hasAnyPermissionInTree($topPermission))
            <div class="mb-4">
                <h5 class="fw-bold border-bottom pb-2">{{ $topPermission->label ?? $topPermission->name }}</h5>

                <div class="permission-tree">
                    @foreach($topPermission->children as $child)
                        @include('admin.permissions.partials.dashboard-item', [
                            'permission' => $child,
                            'user' => $user
                        ])
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>
@endcomponent
