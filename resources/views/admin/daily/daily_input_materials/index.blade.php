@component('admin.layouts.content', ['title' => 'مواد و مصالح ورودی'])
<div class="container my-4" dir="rtl">

    <!-- Header Card -->
    <div class="daily-report-card card border-0 shadow-sm rounded-4 mb-4 text-center p-4">
        <div class="card-body d-flex flex-column align-items-center gap-3">
            <h3 class="fw-bold text-primary mb-1">مواد و مصالح ورودی</h3>
            <p class="text-muted small mb-0">لیست گزارش‌های مربوط به مواد اولیه و عملکرد کمپرسور و تانکر</p>

            <!-- Create Button -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                <a href="{{ route('daily-input-materials.create') }}" 
                   class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm fw-semibold daily-report-btn">
                    <i class="bi bi-plus-circle me-1"></i> ایجاد گزارش جدید
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>تاریخ گزارش</th>
                        <th>وضعیت</th> {{-- optional: counts --}}
                        <th style="width:220px">اقدامات</th>
                    </tr>
                </thead> 
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td class="fw-semibold">
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($report->report_date)->format('Y/m/d') }}
                            </td>

                            <td>
                                {{-- optional: show counts if you used withCount --}}
                                <small class="text-muted">
                                    مواد: {{ $report->daily_input_materials_count ?? 0 }}
                                    —
                                    کمپرسور: {{ $report->compressor_tanker_performances_count ?? 0 }}
                                </small>
                            </td>

                            <td>
                                @can('seeing-of-incoming-materials-and-supplies')
                                    <a href="{{ route('daily-input-materials.show', $report->id) }}" class="btn btn-sm btn-outline-secondary px-3">مشاهده</a>   
                                @endcan

                                @can('edit-of-incoming-materials-and-supplies')
                                    <a href="{{ route('daily-input-materials.edit', $report->id) }}" class="btn btn-sm btn-primary px-3 mx-1">ویرایش</a>                                   
                                @endcan
                                @can('removing-of-incoming-materials-and-supplies')
                                    <form action="{{ route('daily-input-materials.destroy', $report->id) }}" method="POST" class="d-inline-block mt-2" onsubmit="return confirm('آیا از حذف این گزارش مطمئن هستید؟ این کار قابل بازگشت نیست.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-3">حذف</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">هیچ گزارشی برای نمایش وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</div>
@endcomponent
