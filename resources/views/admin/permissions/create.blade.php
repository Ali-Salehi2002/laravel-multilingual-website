@component('admin.layouts.content' , ['title' => 'دسترسی ها'])

<div class="container" dir="rtl">
    <h3>افزودن دسترسی جدید</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>نام دسترسی</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>برچسب (اختیاری)</label>
            <input type="text" name="label" class="form-control">
        </div>
 
        <div class="mb-3">
            <label>والد (اختیاری)</label>
            <select name="parent_id" class="form-control">
                <option value="">ندارد</option>
                @foreach($permissions as $perm)
                    <option value="{{ $perm->id }}">{{ $perm->label ?? $perm->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>آدرس (اختیاری)</label>
            <input type="text" name="url" class="form-control" placeholder="/users or full URL">
        </div>

        <button type="submit" class="btn btn-success">ثبت</button>
    </form>
</div>
@endcomponent
