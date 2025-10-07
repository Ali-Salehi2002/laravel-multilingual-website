@component('admin.layouts.content')

<div class="container py-4" dir="rtl">

    <!-- Page Header -->
    <div class="daily-reports-header d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">گزارش‌های روزانه</h2>
        @can('creating-daily-reports')
            <a href="{{ route('daily-reports.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> گزارش جدید
            </a>
        @endcan
    </div>

    <!-- Reports Card -->
    <div class="daily-reports-card card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="daily-reports-table table align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50%">تاریخ</th>
                        <th style="width:50%">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        @php
                            $jalali = \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date));
                        @endphp
                        <tr class="daily-report-row">
                            <td class="fw-semibold text-secondary">
                                {{ $jalali->format('Y/m/d') }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    @can('viewing-daily-report-of-the-concrete-workshop')
                                        <a href="{{ route('daily-reports.show', $report->id) }}" 
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> نمایش
                                        </a>
                                    @endcan
                                    @can('deleting-daily-workshop-report_of-concrete')
                                        <form action="{{ route('daily-reports.destroy', $report) }}" 
                                              method="POST" 
                                              class="d-inline-block"
                                              onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این گزارش را حذف کنید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                <i class="bi bi-trash me-1"></i> حذف
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted py-4">گزارشی موجود نیست</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Custom Pagination Footer -->
        <div class="card-footer bg-white border-0 py-3 d-flex flex-column align-items-center gap-2">
            <div>
                <a href="{{ $reports->previousPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary px-3 {{ $reports->onFirstPage() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-right"></i> قبلی
                </a>
                <a href="{{ $reports->nextPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary px-3 {{ !$reports->hasMorePages() ? 'disabled' : '' }}">
                    بعدی <i class="bi bi-chevron-left"></i>
                </a>
            </div>
            <div class="text-muted small">
                صفحه {{ $reports->currentPage() }} از {{ $reports->lastPage() }}
            </div>
        </div>
    </div>
</div>

<!-- Scoped Styles -->
<style>
    /* === Daily Reports Page Styles === */
    .daily-reports-header h2 {
        color: #0d6efd;
    }

    .daily-reports-card {
        border-radius: 1rem !important;
    }

    .daily-reports-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
    }

    .daily-reports-table td {
        vertical-align: middle;
        padding: 1rem 0.5rem !important;
    }

    .daily-report-row {
        transition: background-color 0.2s ease;
    }
    .daily-report-row:hover {
        background-color: #f3f8ff !important;
    }

    .daily-reports-table .btn {
        font-size: 0.85rem;
        transition: all 0.15s ease;
    }
    .daily-reports-table .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    }

    .card-footer .btn {
        font-size: 0.85rem;
    }
</style>

@endcomponent
