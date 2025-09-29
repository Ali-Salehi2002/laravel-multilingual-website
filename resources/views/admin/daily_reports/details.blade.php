@component('admin.layouts.content')

<div class="container daily-report-show" dir="rtl">
    <h1 class="mb-4">جزئیات گزارش روزانه</h1>

    <style>
        /* سبک‌های کوچک اختصاصی برای صفحه نمایش گزارش (از کلاس‌های سفارشی استفاده شده) */
        .daily-report-show .card { border-radius: 10px; }
        .daily-report-show .card-title { font-size: 1.1rem; font-weight: 600; color: #0d6efd; margin-bottom: 12px; }
        .daily-report-show table th { background: #f8f9fa; font-weight: 600; }
        .daily-report-show .section-card { margin-bottom: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .daily-report-show .small-note { font-size: .9rem; color: #6c757d; }
    </style>

    {{-- اطلاعات اصلی گزارش --}}
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">اطلاعات کلی</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center mb-0">
                    <tbody>
                        <tr>
                            <th>تاریخ</th>
                            <td>{{ $report->report_date }}</td>
                            <th>روز هفته</th>
                            <td>{{ $report->day_of_week }}</td>
                        </tr>
                        <tr>
                            <th>وضعیت کارگاه</th>
                            <td>{{ $report->worksite_status }}</td>
                            <th>ساعات کاری</th>
                            <td>{{ $report->working_hours }}</td>
                        </tr>
                        <tr>
                            <th>شروع ریختن عسلویه</th>
                            <td>{{ $report->start_pouring_asaluyeh }}</td>
                            <th>شروع ریختن نخل تقی</th>
                            <td>{{ $report->start_pouring_nakhl_taqi }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- پرسنل --}}
    @if($report->personnels->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">پرسنل</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>سمت</th>
                            <th>حاضر</th>
                            <th>غایب</th>
                            <th>مرخصی / ماموریت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->personnels as $personnel)
                        <tr>
                            <td class="align-middle">{{ $personnel->position }}</td>
                            <td class="align-middle">{{ $personnel->count_present }}</td>
                            <td class="align-middle">{{ $personnel->count_absent }}</td>
                            <td class="align-middle">{{ $personnel->count_mission_leave }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- غذاها --}}
    @if($report->foods->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">غذاها</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نوع وعده</th>
                            <th>شرح منو</th>
                            <th>تعداد وعده</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->foods as $food)
                        <tr>
                            <td class="align-middle">{{ $food->meal_type }}</td>
                            <td class="align-middle">{{ $food->menu_description }}</td>
                            <td class="align-middle">{{ $food->portions_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- موجودی‌ها --}}
    @if($report->inventories->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">موجودی‌ها</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نام آیتم</th>
                            <th>واحد</th>
                            <th>نخل تقی</th>
                            <th>شیرینو 1</th>
                            <th>شیرینو 1.5</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->inventories as $inventory)
                        <tr>
                            <td class="align-middle">{{ $inventory->item_name }}</td>
                            <td class="align-middle">{{ $inventory->unit }}</td>
                            <td class="align-middle">{{ $inventory->nakhl_taqi_qty }}</td>
                            <td class="align-middle">{{ $inventory->shirino_1_qty }}</td>
                            <td class="align-middle">{{ $inventory->shirino_1_5_qty }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- مواد اولیه --}}
    @if($report->inputIngredients->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">مواد اولیه</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->inputIngredients as $ingredient)
                        <tr>
                            <td class="align-middle">{{ $ingredient->item_name }}</td>
                            <td class="align-middle">{{ $ingredient->unit }}</td>
                            <td class="align-middle">{{ $ingredient->quantity }}</td>
                            <td class="align-middle">{{ $ingredient->nakhl_taqi_qty }}</td>
                            <td class="align-middle">{{ $ingredient->shirino_qty }}</td>
                            <td class="align-middle">{{ $ingredient->tanker_usage }}</td>
                            <td class="align-middle">{{ $ingredient->transport_percent_company }}</td>
                            <td class="align-middle">{{ $ingredient->transport_percent_customer }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- فروش بتن --}}
    @if($report->concreteSales->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">فروش بتن</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نام مشتری</th>
                            <th>برنامه روز قبل</th>
                            <th>فروش روز قبل</th>
                            <th>کسورات</th>
                            <th>برنامه امروز</th>
                            <th>توضیحات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->concreteSales as $sale)
                        <tr>
                            <td class="align-middle">{{ $sale->customer_name }}</td>
                            <td class="align-middle">{{ $sale->prev_day_plan }}</td>
                            <td class="align-middle">{{ $sale->prev_day_sales }}</td>
                            <td class="align-middle">{{ $sale->deduction }}</td>
                            <td class="align-middle">{{ $sale->today_plan }}</td>
                            <td class="align-middle">{{ $sale->description }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- ماشین‌آلات --}}
    @if($report->machineries->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">ماشین‌آلات</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نام ماشین</th>
                            <th>واحد</th>
                            <th>تعداد</th>
                            <th>وضعیت</th>
                            <th>موقعیت</th>
                            <th>مالک</th>
                            <th>یادداشت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->machineries as $machine)
                        <tr>
                            <td class="align-middle">{{ $machine->machine_name }}</td>
                            <td class="align-middle">{{ $machine->unit }}</td>
                            <td class="align-middle">{{ $machine->count }}</td>
                            <td class="align-middle">{{ $machine->status ? 'فعال' : 'غیرفعال' }}</td>
                            <td class="align-middle">{{ $machine->location }}</td>
                            <td class="align-middle">{{ $machine->owner }}</td>
                            <td class="align-middle">{{ $machine->notes }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- خرابی‌های ماشین‌آلات --}}
    @if($report->breakdowns->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">خرابی‌های ماشین‌آلات</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نام ماشین</th>
                            <th>شماره پلاک</th>
                            <th>راننده</th>
                            <th>علت خرابی</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->breakdowns as $breakdown)
                        <tr>
                            <td class="align-middle">{{ $breakdown->machine_name }}</td>
                            <td class="align-middle">{{ $breakdown->plate_number }}</td>
                            <td class="align-middle">{{ $breakdown->driver }}</td>
                            <td class="align-middle">{{ $breakdown->breakdown_reason }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- اگر هیچ بخشی وجود نداشت --}}
    @unless(
        $report->personnels->count() ||
        $report->foods->count() ||
        $report->inventories->count() ||
        $report->inputIngredients->count() ||
        $report->concreteSales->count() ||
        $report->machineries->count() ||
        $report->breakdowns->count()
    )
    <div class="alert alert-secondary small-note">برای این گزارش هیچ داده‌ای ثبت نشده است.</div>
    @endunless

</div>

@endcomponent
