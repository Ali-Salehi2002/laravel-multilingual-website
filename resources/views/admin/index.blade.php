@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="admin-dashboard container my-4" dir="rtl">
    <h4 class="mb-4 text-dark fw-bold">دسترسی‌های من</h4>

    <div class="row g-4 justify-content-center">
        @include('admin.permissions.partials.dashboard-grid', [
            'permissions' => $topLevelPermissions,
            'user' => $user
        ])
    </div> 
</div> 

@endcomponent