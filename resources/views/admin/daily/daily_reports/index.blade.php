@component('admin.layouts.content')

<div class="container py-3" dir="rtl">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">گزارش‌های روزانه</h2>
    </div>

    <!-- Reports Table -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th>تاریخ</th>
                        <th>روز هفته</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            @php
                            $dt = \Carbon\Carbon::parse($report->report_date);
                            $jalali = \Morilog\Jalali\Jalalian::fromCarbon($dt);

                            $weekdayMap = [
                                0 => 'یکشنبه', 1 => 'دوشنبه', 2 => 'سه‌شنبه',
                                3 => 'چهارشنبه', 4 => 'پنجشنبه', 5 => 'جمعه', 6 => 'شنبه'
                            ];
                        @endphp

                        <td>{{ $jalali->format('Y/m/d') }}</td>
                        <td>{{ $weekdayMap[$dt->dayOfWeek] }}</td>

                            <td>
                                @can('viewing-daily-report-of-the-concrete-workshop')
                                    <a href="{{ route('daily-reports.show', $report->id) }}" class="btn btn-sm btn-info">نمایش</a>
                                @endcan
                                @can('Editing-daily-workshop-report_of-concrete')                                    
                                    <form action="{{ route('daily-reports.destroy', $report) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted">گزارشی موجود نیست</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $reports->links() }}
    </div>

</div>

@endcomponent