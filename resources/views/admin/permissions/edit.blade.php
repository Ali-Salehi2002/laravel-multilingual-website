@component('admin.layouts.content' , ['title' => 'ویرایش دسترسی'])
<div class="container" dir="rtl">
    <h3>ویرایش دسترسی</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">نام دسترسی</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">برچسب (اختیاری)</label>
            <input type="text" name="label" class="form-control" value="{{ old('label', $permission->label) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">والد (اختیاری)</label>
            <select name="parent_id" class="form-control">
                <option value="">ندارد</option>
                @foreach($permissions as $perm)
                    <option value="{{ $perm->id }}" @if(old('parent_id', $permission->parent_id) == $perm->id) selected @endif>
                        {{ $perm->label ?? $perm->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>آدرس (اختیاری)</label>
            <input type="text" name="url" class="form-control" value="{{ old('url', $permission->url) }}">
        </div>


        <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
@endcomponent
