@component('admin.layouts.content', ['title' => 'جزئیات فروش روزانه بتن'])

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="modern-card">
            <!-- Header -->
            <div class="modern-card__header">
                <div class="d-flex flex-column align-items-center gap-3">
                    <h3 class="modern-card__title">
                        جزئیات فروش روزانه بتن -
                        {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($dailyReport->report_date))->format('Y/m/d') }}
                    </h3>
                </div>
            </div>

            <!-- Table -->
            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>مشتری</th>
                            <th>کاربر</th>
                            <th>محصول</th>
                            <th>حجم فروش</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($concreteSales as $index => $sale)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $sale->customer->company_name ?? '-' }}</td>
                                <td>{{ $sale->user->name ?? '-' }}</td>
                                <td>{{ $sale->product }}</td>
                                <td>{{ number_format($sale->sale, 2) }}</td>
                                <td class="text-nowrap">
                                    <div class="action-buttons">
                                        @can('concrete-workshop.marketing-sales.daily-sales.edit')
                                            <a href="{{ route('daily-concrete-sales.edit', $sale->id) }}" 
                                               class="btn btn-primary btn-sm btn-modern">
                                                <i data-feather="edit-2"></i> ویرایش
                                            </a>
                                        @endcan

                                        @can('concrete-workshop.marketing-sales.daily-sales.delete')
                                            <form action="{{ route('daily-concrete-sales.destroy', $sale->id) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این فروش را حذف کنید؟');">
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
                                <td colspan="6" class="text-muted py-4 text-center">
                                    هیچ فروش ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer / Pagination -->
            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a href="{{ route('daily-concrete-sales.index') }}" 
                       class="btn btn-secondary btn-modern">
                        بازگشت
                    </a>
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
