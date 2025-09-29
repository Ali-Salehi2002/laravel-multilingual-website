@component('admin.layouts.content', ['title' => 'اختصاص دسترسی‌ها به کاربر'])
<div class="container" dir="rtl">
    <h3>اختصاص دسترسی‌ها به: {{ $user->name }}</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('users.permissions.update', $user->id) }}" method="POST">
        @csrf

        @foreach($permissions as $permission)
            @include('admin.permissions.partials.permission-checkbox', ['permission' => $permission, 'level' => 0])
        @endforeach

        <button type="submit" class="btn btn-success mt-3">ذخیره تغییرات</button>
    </form>
</div>
@endcomponent
