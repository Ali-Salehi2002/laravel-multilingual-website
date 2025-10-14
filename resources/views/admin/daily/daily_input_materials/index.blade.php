@component('admin.layouts.content', ['title' => 'مواد و مصالح ورودی'])

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="modern-card">
            <!-- Header -->
            <div class="modern-card__header">
                <div class="d-flex flex-column align-items-center gap-3">
                    <h3 class="modern-card__title">مواد و مصالح ورودی</h3>
                    <p class="text-muted small mb-0">
                        لیست گزارش‌های مربوط به مواد اولیه و عملکرد کمپرسور و تانکر
                    </p>

                    <!-- Create Button -->
                    @can('Create-daily-input-materials')
                        <div class="modern-card__actions">
                            <a href="{{ route('daily-input-materials.create') }}" 
                               class="btn btn-primary btn-lg px-4 btn-modern">
                                <i data-feather="plus-circle"></i> ایجاد گزارش جدید
                            </a>
                        </div>
                    @endcan
                </div>
            </div>

            <!-- Table -->
            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>تاریخ گزارش</th>
                            <th>وضعیت</th>
                            <th style="width:220px;">اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            <tr>
                                <td>
                                    {{ \Morilog\Jalali\Jalalian::fromDateTime($report->report_date)->format('Y/m/d') }}
                                </td>
                                <td>
                                    <small class="text-muted">
                                        مواد و مصالح ورودی: {{ $report->daily_input_materials_count ?? 0 }} —
                                        ماشین آلات: {{ $report->compressor_tanker_performances_count ?? 0 }}
                                    </small>
                                </td>
                                <td class="text-nowrap">
                                    <div class="action-buttons">
                                        @can('seeing-of-incoming-materials-and-supplies')
                                            <a href="{{ route('daily-input-materials.show', $report->id) }}" 
                                               class="btn btn-secondary btn-sm btn-modern">
                                                <i data-feather="eye"></i> مشاهده
                                            </a>
                                        @endcan

                                        @can('edit-of-incoming-materials-and-supplies')
                                            <a href="{{ route('daily-input-materials.edit', $report->id) }}" 
                                               class="btn btn-primary btn-sm btn-modern">
                                                <i data-feather="edit-2"></i> ویرایش
                                            </a>
                                        @endcan

                                        @can('removing-of-incoming-materials-and-supplies')
                                            <form action="{{ route('daily-input-materials.destroy', $report->id) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('آیا از حذف این گزارش مطمئن هستید؟ این کار قابل بازگشت نیست.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-modern">
                                                    <i data-feather="trash-2"></i> حذف
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted py-4 text-center">
                                    هیچ گزارشی برای نمایش وجود ندارد.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a 
                        href="{{ $reports->previousPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ $reports->onFirstPage() ? 'disabled' : '' }}">
                        قبلی
                    </a>
                    <a 
                        href="{{ $reports->nextPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ !$reports->hasMorePages() ? 'disabled' : '' }}">
                        بعدی
                    </a>
                </div>
                <div class="modern-pagination__info">
                    صفحه {{ $reports->currentPage() }} از {{ $reports->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>

@endcomponent
