@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])

@push('styles')
<link rel="stylesheet" href="{{ asset('css/daily-sales.css') }}">
@endpush

<div id="daily-sales-ui" class="ds-container container my-4" dir="rtl">

    <!-- Header Card -->
    <div class="card ds-card ds-card-hero mb-4 border-0">
        <div class="card-body text-center d-flex flex-column align-items-center gap-3">

            <h3 class="ds-title mb-0">گزارش‌های روزانه بتن</h3>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('daily-concrete-sales.create') }}" class="ds-btn ds-btn-primary ds-btn-lg ds-btn-pill">ایجاد فروش روزانه</a>
            </div>

            <!-- Import Form (compact) -->
            <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data" class="w-100 mt-3" style="max-width:560px;">
                @csrf
                <div class="mb-3 text-start">
                    <label for="file" class="form-label small ds-file-label">انتخاب فایل Excel</label>
                    <input type="file" name="file" id="file" class="form-control ds-file-input" accept=".xlsx,.xls,.csv" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="ds-btn ds-btn-success ds-btn-pill">وارد کردن داده‌ها</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card ds-card ds-table-card border-0 shadow-sm rounded-4">
        <div class="card-body ds-table-body p-0">
            <div class="table-responsive ds-table-wrapper">
                <table class="table ds-table table-striped align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>تاریخ</th>
                            <th>مشتری</th>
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
                                <td class="text-truncate">{{ $concrete->customer->company_name }}</td>
                                <td>{{ $concrete->sale }}</td>
                                <td class="d-flex flex-wrap justify-content-center gap-2">
                                    @can('Edit-Daily-Sales')
                                        <a href="{{ route('daily-concrete-sales.edit', $concrete->id) }}" class="ds-btn ds-btn-outline ds-btn-sm ds-btn-pill">ویرایش</a>
                                    @endcan

                                    @can('Delete-daily-sales')
                                        <form action="{{ route('daily-concrete-sales.destroy', $concrete->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ds-btn ds-btn-outline-danger ds-btn-sm ds-btn-pill" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">هیچ گزارشی ثبت نشده است.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-center ds-pagination-wrap">
        {{ $dailyConcretes->links() }}
    </div>
</div>

@endcomponent
