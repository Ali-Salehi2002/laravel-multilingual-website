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
                            <th>حجم</th>
                        </tr>
                    </thead>
                   <tbody>
                        @forelse($dailyReports as $index => $report)
                            <tr  data-id="{{ $report->id }}">
                                <td>{{ $dailyReports->firstItem() + $index }}</td>

                                <td>
                                    {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date))->format('Y/m/d') }}
                                </td>


                                <td>{{ number_format($report->total_volume, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4">
                                    هیچ گزارشی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <div class="card-footer d-flex flex-column align-items-start mt-4">
        <div class="mb-1">
            <a 
                href="{{ $dailyReports->previousPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ $dailyReports->onFirstPage() ? 'disabled' : '' }}"
                aria-disabled="{{ $dailyReports->onFirstPage() ? 'true' : 'false' }}"
            >
                قبلی
            </a>

            <a 
                href="{{ $dailyReports->nextPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ !$dailyReports->hasMorePages() ? 'disabled' : '' }}"
                aria-disabled="{{ !$dailyReports->hasMorePages() ? 'true' : 'false' }}"
            >
                بعدی
            </a>
        </div>

        <div class="text-muted small">
            صفحه {{ $dailyReports->currentPage() }} از {{ $dailyReports->lastPage() }}
        </div>
    </div>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('table tbody tr').forEach(row => {
            row.addEventListener('dblclick', function() {
                const reportId = this.dataset.id;
                if (reportId) {
                    window.location.href = `/admin/daily-concrete-sales/${reportId}`;
                }
            });
        });
    });
</script> 

@endcomponent
