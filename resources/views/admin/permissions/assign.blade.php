@component('admin.layouts.content', ['title' => 'اختصاص دسترسی‌ها به کاربر'])
<div class="container" dir="rtl">
    <h3>اختصاص دسترسی‌ها به: {{ $user->name }}</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('users.permissions.update', $user->id) }}" method="POST">
        @csrf

        <!-- Top-level tabs -->
        <ul class="nav nav-tabs flex-row-reverse mb-3" id="permissionTabs" role="tablist">
            @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{ $index === 0 ? 'active' : '' }}"
                        id="tab-{{ $topPermission->id }}"
                        data-bs-toggle="tab"
                        data-bs-target="#permission-{{ $topPermission->id }}"
                        type="button"
                        role="tab"
                        aria-controls="permission-{{ $topPermission->id }}">
                        {{ $topPermission->label ?? $topPermission->name }}
                    </button>
                </li>
            @endforeach
        </ul>

        <!-- Tab content: DO NOT show the top-level permission itself here.
             Start rendering at one level below (topPermission->children). -->
        <div class="tab-content" id="permissionTabsContent">
            @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                <div
                    class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                    id="permission-{{ $topPermission->id }}"
                    role="tabpanel"
                    aria-labelledby="tab-{{ $topPermission->id }}">

                    @if($topPermission->children->count())
                        <div class="permissions-root">
                            @foreach($topPermission->children as $child)
                                @include('admin.permissions.partials.permission-checkbox', [
                                    'permission' => $child,
                                    'level' => 0,
                                    'userPermissions' => $userPermissions
                                ])
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-secondary small">
                            هیچ زیرمجموعه‌ای وجود ندارد.
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success mt-3">ذخیره تغییرات</button>
    </form>
</div>
@endcomponent
