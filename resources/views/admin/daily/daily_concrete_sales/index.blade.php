@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])

<div class="container my-4" dir="rtl">
    <!-- Header Card -->
    <div class="modern-card">
        <div class="modern-card__header">
            <div class="d-flex flex-column align-items-center gap-3">
                <h3 class="modern-card__title">گزارش‌های روزانه بتن</h3>
                <p class="text-muted small mb-0">لیست گزارش‌ها و ثبت فروش‌های روزانه</p>

                <!-- Action Buttons -->
                <div class="modern-card__actions">
                    @can('concrete-workshop.marketing-sales.daily-sales.create')
                        <a href="{{ route('daily-concrete-sales.create') }}" 
                           class="btn btn-primary btn-lg px-4 btn-modern">
                            <i class="bi bi-plus-circle me-1"></i> ایجاد فروش روزانه
                        </a>
                    @endcan
                </div>

                <!-- Import Excel Form -->
                @can('concrete-workshop.marketing-sales.daily-sales.create')
                    <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data" 
                          class="w-100 mt-3" style="max-width:560px;">
                        @csrf
                        <div class="mb-3 text-center">
                            <label for="file" class="form-label small fw-semibold text-muted mb-2 d-block">انتخاب فایل Excel</label>
                            <input type="file" name="file" id="file" 
                                   class="form-control rounded-pill shadow-sm" 
                                   accept=".xlsx,.xls,.csv" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-4 btn-modern">
                                <i class="bi bi-upload me-1"></i> وارد کردن داده‌ها
                            </button>
                        </div>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    <!-- Table Card -->
    @can('concrete-workshop.marketing-sales.daily-sales.view')
        <div class="modern-card">
            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">#</th>
                            <th>تاریخ</th>
                            <th>حجم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyReports as $index => $report)
                            <tr data-id="{{ $report->id }}" class="modern-table__row daily-report-row">
                                <td>{{ $dailyReports->firstItem() + $index }}</td>
                                <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date))->format('Y/m/d') }}</td>
                                <td>{{ number_format($report->total_volume, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted py-4">
                                    هیچ گزارشی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a href="{{ $dailyReports->previousPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary {{ $dailyReports->onFirstPage() ? 'disabled' : '' }}">
                        <i class="bi bi-chevron-right"></i> قبلی
                    </a>
                    <a href="{{ $dailyReports->nextPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary {{ !$dailyReports->hasMorePages() ? 'disabled' : '' }}">
                        بعدی <i class="bi bi-chevron-left"></i>
                    </a>
                </div>
                <div class="modern-pagination__info">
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