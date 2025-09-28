@component('admin.layouts.content')

<div class="container" dir="rtl">
    <h1 class="mb-4">گزارش‌های روزانه</h1>
    <a href="{{ route('daily-reports.create') }}" class="btn btn-primary mb-3">گزارش جدید</a>

    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>تاریخ</th>
                <th>روز هفته</th>
                <th>وضعیت کارگاه</th>
                <th>ساعات کاری</th>
                <th>شروع ریختن عسلویه</th>
                <th>شروع ریختن نخل تقی</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td>{{ $report->report_date }}</td>
                <td>{{ $report->day_of_week }}</td>
                <td>{{ $report->worksite_status }}</td>
                <td>{{ $report->working_hours }}</td>
                <td>{{ $report->start_pouring_asaluyeh }}</td>
                <td>{{ $report->start_pouring_nakhl_taqi }}</td>
                <td>
                    <a href="{{ route('daily-reports.edit', $report) }}" class="btn btn-sm btn-warning">ویرایش</a>
                    <form action="{{ route('daily-reports.destroy', $report) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                    <a href="{{ route('daily-personnels.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-info mt-1">افزودن پرسنل</a>
                    <a href="{{ route('daily-foods.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-success mt-1">افزودن غذا</a>
                </td>
            </tr>
            @if($report->personnels->count())
            <tr>
                <td colspan="7" class="bg-light">
                    <strong>پرسنل:</strong>
                    <table class="table table-sm table-bordered mt-2 mb-0">
                        <thead>
                            <tr>
                                <th>سمت</th>
                                <th>حاضر</th>
                                <th>غایب</th>
                                <th>مرخصی ماموریت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->personnels as $personnel)
                            <tr>
                                <td>{{ $personnel->position }}</td>
                                <td>{{ $personnel->count_present }}</td>
                                <td>{{ $personnel->count_absent }}</td>
                                <td>{{ $personnel->count_mission_leave }}</td>
                                <td>
                                    <a href="{{ route('daily-personnels.edit', $personnel) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                    <form action="{{ route('daily-personnels.destroy', $personnel) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif
            @if($report->foods->count())
            <tr>
                <td colspan="7" class="bg-light">
                    <strong>غذاها:</strong>
                    <table class="table table-sm table-bordered mt-2 mb-0">
                        <thead>
                            <tr>
                                <th>نوع وعده</th>
                                <th>شرح منو</th>
                                <th>تعداد وعده</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->foods as $food)
                            <tr>
                                <td>{{ $food->meal_type }}</td>
                                <td>{{ $food->menu_description }}</td>
                                <td>{{ $food->portions_count }}</td>
                                <td>
                                    <a href="{{ route('daily-foods.edit', $food) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                    <form action="{{ route('daily-foods.destroy', $food) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            @endforeach
        </tbody>
    </table>

    {{ $reports->links() }}
</div>

@endcomponent
