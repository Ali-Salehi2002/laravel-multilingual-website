@component('admin.layouts.content', ['title' => 'جزئیات فروش روزانه بتن'])

<div class="container my-4" dir="rtl">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-light">
            <h3 class="card-title">جزئیات فروش روزانه بتن - 
                {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($dailyReport->report_date))->format('Y/m/d') }}
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center mb-0">
                    <thead class="table-light fw-semibold">
                        <tr>
                            <th>#</th>
                            <th>مشتری</th>
                            <th>کاربر</th>
                            <th>محصول</th>
                            <th>حجم فروش</th>
                            <th>اقدامات</th> {{-- New column for buttons --}}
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
                                <td>
                                    @can('Edit-Daily-Sales')
                                        <a href="{{ route('daily-concrete-sales.edit', $sale->id) }}" 
                                           class="btn btn-sm btn-warning">
                                           <i class="bi bi-pencil"></i> ویرایش
                                        </a>
                                    @endcan

                                    @can('Delete-daily-sales')
                                        <form action="{{ route('daily-concrete-sales.destroy', $sale->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('آیا مطمئن هستید که می‌خواهید این فروش را حذف کنید؟');">
                                                <i class="bi bi-trash"></i> حذف
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4">
                                    هیچ فروش ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('daily-concrete-sales.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>
</div>

@endcomponent
