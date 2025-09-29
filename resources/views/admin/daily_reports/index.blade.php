@component('admin.layouts.content')

<div class="container py-3" dir="rtl">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">گزارش‌های روزانه</h2>
         @if(!$todayReport)
            <a href="{{ route('daily-reports.create') }}" class="btn btn-primary">گزارش جدید</a>
        @else
            <a href="{{ route('daily-reports.hub', ['daily_report_id' => $todayReport->id]) }}" class="btn btn-primary">افزودن جزئیات گزارش</a>
        @endif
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
                            <td>{{ $report->report_date }}</td>
                            <td>{{ $report->day_of_week }}</td>
                            <td>
                                <a href="{{ route('daily-reports.show', $report->id) }}" class="btn btn-sm btn-info">نمایش</a>
                                <form action="{{ route('daily-reports.destroy', $report) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">حذف</button>
                                </form>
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


<!-- @component('admin.layouts.content')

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
                    <a href="{{ route('daily-inventories.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-primary mt-1">افزودن موجودی</a>
                    <a href="{{ route('daily-input-ingredients.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-dark mt-1">افزودن مواد اولیه</a>
                    <a href="{{ route('daily-concrete-sales.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-info mt-1">افزودن فروش بتن</a>
                    <a href="{{ route('daily-machineries.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-info mt-1">افزودن ماشین‌آلات</a>
                    <a href="{{ route('daily-machinery-breakdowns.create') }}?daily_report_id={{ $report->id }}" class="btn btn-sm btn-secondary mt-1">افزودن خرابی </a>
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
            @if($report->inventories->count())
            <tr>
                <td colspan="7" class="bg-light">
                    <strong>موجودی‌ها:</strong>
                    <table class="table table-sm table-bordered mt-2 mb-0">
                        <thead>
                            <tr>
                                <th>نام آیتم</th>
                                <th>واحد</th>
                                <th>نخل تقی</th>
                                <th>شیرینو 1</th>
                                <th>شیرینو 1.5</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->inventories as $inventory)
                            <tr>
                                <td>{{ $inventory->item_name }}</td>
                                <td>{{ $inventory->unit }}</td>
                                <td>{{ $inventory->nakhl_taqi_qty }}</td>
                                <td>{{ $inventory->shirino_1_qty }}</td>
                                <td>{{ $inventory->shirino_1_5_qty }}</td>
                                <td>
                                    <a href="{{ route('daily-inventories.edit', $inventory) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                    <form action="{{ route('daily-inventories.destroy', $inventory) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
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
            @if($report->inputIngredients->count())
            <tr>
                <td colspan="7" class="bg-light">
                    <strong>مواد اولیه:</strong>
                    <table class="table table-sm table-bordered mt-2 mb-0">
                        <thead>
                            <tr>
                                <th>نام آیتم</th>
                                <th>واحد</th>
                                <th>مقدار</th>
                                <th>نخل تقی</th>
                                <th>شیرینو</th>
                                <th>استفاده تانکر</th>
                                <th>درصد حمل شرکت</th>
                                <th>درصد حمل مشتری</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->inputIngredients as $ingredient)
                            <tr>
                                <td>{{ $ingredient->item_name }}</td>
                                <td>{{ $ingredient->unit }}</td>
                                <td>{{ $ingredient->quantity }}</td>
                                <td>{{ $ingredient->nakhl_taqi_qty }}</td>
                                <td>{{ $ingredient->shirino_qty }}</td>
                                <td>{{ $ingredient->tanker_usage }}</td>
                                <td>{{ $ingredient->transport_percent_company }}</td>
                                <td>{{ $ingredient->transport_percent_customer }}</td>
                                <td>
                                    <a href="{{ route('daily-input-ingredients.edit', $ingredient) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                    <form action="{{ route('daily-input-ingredients.destroy', $ingredient) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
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
            @if($report->concreteSales->count())
            <tr>
                <td colspan="7" class="bg-light">
                    <strong>فروش بتن:</strong>
                    <table class="table table-sm table-bordered mt-2 mb-0">
                        <thead>
                            <tr>
                                <th>نام مشتری</th>
                                <th>برنامه روز قبل</th>
                                <th>فروش روز قبل</th>
                                <th>کسورات</th>
                                <th>برنامه امروز</th>
                                <th>توضیحات</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->concreteSales as $dailyConcreteSale)
                            <tr>
                                <td>{{ $dailyConcreteSale->customer_name }}</td>
                                <td>{{ $dailyConcreteSale->prev_day_plan }}</td>
                                <td>{{ $dailyConcreteSale->prev_day_sales }}</td>
                                <td>{{ $dailyConcreteSale->deduction }}</td>
                                <td>{{ $dailyConcreteSale->today_plan }}</td>
                                <td>{{ $dailyConcreteSale->description }}</td>
                                <td>
                                    <a href="{{ route('daily-concrete-sales.edit', $dailyConcreteSale) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                    <form action="{{ route('daily-concrete-sales.destroy', $dailyConcreteSale) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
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
            @if($report->machineries->count())
                <tr>
                    <td colspan="7" class="bg-light">
                        <strong>ماشین‌آلات:</strong>
                        <table class="table table-sm table-bordered mt-2 mb-0">
                            <thead>
                                <tr>
                                    <th>نام ماشین</th>
                                    <th>واحد</th>
                                    <th>تعداد</th>
                                    <th>وضعیت</th>
                                    <th>موقعیت</th>
                                    <th>مالک</th>
                                    <th>یادداشت</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report->machineries as $dailyMachinery)
                                <tr>
                                    <td>{{ $dailyMachinery->machine_name }}</td>
                                    <td>{{ $dailyMachinery->unit }}</td>
                                    <td>{{ $dailyMachinery->count }}</td>
                                    <td>{{ $dailyMachinery->status ? 'فعال' : 'غیرفعال' }}</td>
                                    <td>{{ $dailyMachinery->location }}</td>
                                    <td>{{ $dailyMachinery->owner }}</td>
                                    <td>{{ $dailyMachinery->notes }}</td>
                                    <td>
                                        <a href="{{ route('daily-machineries.edit', $dailyMachinery) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                        <form action="{{ route('daily-machineries.destroy', $dailyMachinery) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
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
                @if($report->breakdowns->count())
                <tr>
                    <td colspan="8" class="bg-light">
                        <strong>خرابی‌های ماشین‌آلات:</strong>
                        <table class="table table-sm table-bordered mt-2 mb-0">
                            <thead>
                                <tr>
                                    <th>نام ماشین</th>
                                    <th>شماره پلاک</th>
                                    <th>راننده</th>
                                    <th>علت خرابی</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report->breakdowns as $breakdown)
                                <tr>
                                    <td>{{ $breakdown->machine_name }}</td>
                                    <td>{{ $breakdown->plate_number }}</td>
                                    <td>{{ $breakdown->driver }}</td>
                                    <td>{{ $breakdown->breakdown_reason }}</td>
                                    <td>
                                        <a href="{{ route('daily-machinery-breakdowns.edit', $breakdown) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                        <form action="{{ route('daily-machinery-breakdowns.destroy', $breakdown) }}" method="POST" class="d-inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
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

@endcomponent -->
