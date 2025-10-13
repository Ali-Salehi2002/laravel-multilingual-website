@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="admin-dashboard container my-4" dir="rtl">
    <h4 class="mb-4 text-dark fw-bold">دسترسی‌های من</h4>

    <div class="row g-4 justify-content-center">
        @forelse($userPermissions as $permission)
            <div class="col-4 col-sm-3 dashboard-item">
                <a href="{{ route($permission->url) }}" class="dashboard-link">
                    <div class="app-icon-circle position-relative" style="background-color: {{ $permission->color ?? '#007bff' }};">
                        <i data-feather="{{ $permission->icon ?? 'grid' }}"></i>
      
                        {{-- Badge for tender-comments.create --}}
                        @if($permission->name === 'tenders.index' && $uncommentedTendersCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $uncommentedTendersCount }}
                            </span>
                        @endif
                    </div>

                    <div class="app-icon-label">
                        {{ $permission->label ?? $permission->name }}
                    </div>
                </a>
            </div>
        @empty
            <p class="text-center text-muted">هیچ دسترسی فعالی یافت نشد.</p>
        @endforelse
    </div>
</div>
@endcomponent
