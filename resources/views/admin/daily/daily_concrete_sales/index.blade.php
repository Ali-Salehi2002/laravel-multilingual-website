@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])

<div class="container my-4" dir="rtl">

    <!-- Header Card -->
    <div class="daily-report-card card border-0 shadow-sm rounded-4 mb-4 text-center p-4">
        <div class="card-body d-flex flex-column align-items-center gap-3">
            <h3 class="fw-bold text-primary mb-1">گزارش‌های روزانه بتن</h3>
            <p class="text-muted small mb-0">لیست گزارش‌ها و ثبت فروش‌های روزانه</p>

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                @can('Selling-concrete')
                    <a href="{{ route('daily-concrete-sales.create') }}" 
                       class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm fw-semibold daily-report-btn">
                        <i class="bi bi-plus-circle me-1"></i> ایجاد فروش روزانه
                    </a>
                @endcan
            </div>

            <!-- Import Excel Form -->
            @can('Selling-concrete')
                <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data" 
                      class="w-100 mt-4" style="max-width:560px;">
                    @csrf
                    <div class="mb-3 text-start">
                        <label for="file" class="form-label small fw-semibold text-muted">انتخاب فایل Excel</label>
                        <input type="file" name="file" id="file" 
                               class="form-control rounded-pill shadow-sm daily-report-input" 
                               accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-semibold daily-report-btn">
                            <i class="bi bi-upload me-1"></i> وارد کردن داده‌ها
                        </button>
                    </div>
                </form>
            @endcan
        </div>
    </div>

    <!-- Table Card -->
    @can('seein-selling-concrete')
        <div class="daily-report-table card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle text-center table-hover mb-0" id="dailyReportTable">
                        <thead class="table-light fw-semibold">
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>تاریخ</th>
                                <th>حجم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyReports as $index => $report)
                                <tr data-id="{{ $report->id }}" class="daily-report-row">
                                    <td>{{ $dailyReports->firstItem() + $index }}</td>
                                    <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date))->format('Y/m/d') }}</td>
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

            <!-- Pagination -->
            <div class="card-footer bg-white border-0 py-3 d-flex flex-column align-items-center gap-2">
                <div>
                    <a href="{{ $dailyReports->previousPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary px-3 {{ $dailyReports->onFirstPage() ? 'disabled' : '' }}">
                        <i class="bi bi-chevron-right"></i> قبلی
                    </a>
                    <a href="{{ $dailyReports->nextPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary px-3 {{ !$dailyReports->hasMorePages() ? 'disabled' : '' }}">
                        بعدی <i class="bi bi-chevron-left"></i>
                    </a>
                </div>
                <div class="text-muted small">
                    صفحه {{ $dailyReports->currentPage() }} از {{ $dailyReports->lastPage() }}
                </div>
            </div>
        </div>
    @endcan

</div>

<!-- Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.daily-report-row').forEach(row => {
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
