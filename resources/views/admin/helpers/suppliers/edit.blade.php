@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])

<div class="container mt-4" dir="rtl">
    <h3 class="mb-3">ویرایش تأمین‌کننده</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="name" class="form-label">نام تأمین‌کننده</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endcomponent
