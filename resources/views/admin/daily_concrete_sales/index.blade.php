@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])
<div class="container my-4" dir="rtl">

    {{-- Top card: Title + Buttons --}}
    <div class="card shadow-sm border-0 rounded-3 sale-card mb-4">
        <div class="card-header bg-white border-0 text-center">
            <div class="d-flex flex-column align-items-center gap-3">

                <!-- Title -->
                <h3 class="card-title fw-bold text-dark mb-0">گزارش‌های روزانه بتن</h3>

                <!-- Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-2">
                     <a href="{{ route('daily-concrete-sales.create') }}" 
                       class="btn btn-primary btn-lg px-4 rounded-pill">
                        ایجاد فروش روزانه
                    </a>
                </div>
                <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="file" class="form-label">انتخاب فایل Excel</label>
                        <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <button type="submit" class="btn btn-success">وارد کردن داده‌ها</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>تاریخ</th>
                        <th> مشتری </th>
                        <th>حجم</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyConcretes as $index => $concrete)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $concrete->dailyReport && $concrete->dailyReport->report_date
                                    ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($concrete->dailyReport->report_date))->format('Y/m/d')
                                    : '-' }}
                            </td>
                            <td>{{ $concrete->customer->company_name }}</td> 
                            <td>{{ $concrete->sale }}</td>
                            <td>
                                @can('Edit-Daily-Sales')
                                    <a href="{{ route('daily-concrete-sales.edit', $concrete->id) }}" class="btn btn-sm btn-outline-warning">ویرایش</a>
                                @endcan
                               
                                @can('Delete-daily-sales') 
                                    <form action="{{ route('daily-concrete-sales.destroy', $concrete->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('آیا مطمئن هستید؟')">
                                            حذف
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted">هیچ گزارشی ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $dailyConcretes->links() }}
    </div>
</div>
@endcomponent
