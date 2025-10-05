@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])

<div class="container my-4" dir="rtl">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-center p-4">
        <div class="card-body d-flex flex-column align-items-center gap-3">
            <h3 class="fw-bold text-primary mb-0">گزارش‌های روزانه بتن</h3>

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('daily-concrete-sales.create') }}" 
                   class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
                    ایجاد فروش روزانه
                </a>
            </div>

            <!-- Import Excel Form -->
            <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data" 
                  class="w-100 mt-3" style="max-width:560px;">
                @csrf
                <div class="mb-3 text-start">
                    <label for="file" class="form-label small fw-semibold text-muted">انتخاب فایل Excel</label>
                    <input type="file" name="file" id="file" 
                           class="form-control rounded-pill shadow-sm" 
                           accept=".xlsx,.xls,.csv" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        وارد کردن داده‌ها
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle text-center table-hover table-striped mb-0">
                    <thead class="table-light fw-semibold">
                        <tr>
                            <th>#</th>
                            <th>تاریخ</th>
                            <th>مشتری</th>
                            <th>حجم (متر مکعب)</th>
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
                                <td class="text-truncate" style="max-width:150px;">
                                    {{ $concrete->customer->company_name }}
                                </td>
                                <td>{{ $concrete->sale }}</td>
                                <td>
                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                        @can('Edit-Daily-Sales')
                                            <a href="{{ route('daily-concrete-sales.edit', $concrete->id) }}" 
                                               class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                ویرایش
                                            </a>
                                        @endcan

                                        @can('Delete-daily-sales')
                                            <form action="{{ route('daily-concrete-sales.destroy', $concrete->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                                        onclick="return confirm('آیا مطمئن هستید؟')">
                                                    حذف
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">
                                    هیچ گزارشی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-center">
        {{ $dailyConcretes->links() }}
    </div>
</div>

@endcomponent
