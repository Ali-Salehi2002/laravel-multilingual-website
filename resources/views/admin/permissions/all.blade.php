@component('admin.layouts.content', ['title' => 'دسترسی ها'])
<div class="container" dir="rtl">
    <h3>همه دسترسی‌ها</h3>
    <a href="{{ route('permissions.create') }}" class="btn btn-primary mb-3">دسترسی جدید</a>

    <div>
        @foreach($permissions as $permission)
            @include('admin.permissions.partials.permission-item', ['permission' => $permission, 'level' => 0])
        @endforeach
    </div>
</div>
@endcomponent
