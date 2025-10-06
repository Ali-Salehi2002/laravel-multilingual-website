@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])

<div class="container mt-4" dir="rtl">

    <h3 class="mb-3">مدیریت تأمین‌کنندگان</h3>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Create form (inline on index) --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('suppliers.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="نام تأمین‌کننده" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">افزودن</button>
                </div>
            </form>
        </div>
    </div>

    {{-- List of suppliers --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>نام تأمین‌کننده</th>
                        <th style="width:150px;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>
                                @can('edit-suppliers')
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                @endcan
                                @can('delete-suppliers')
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('حذف این تأمین‌کننده مطمئن هستید؟')">حذف</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">هیچ تأمین‌کننده‌ای وجود ندارد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endcomponent
