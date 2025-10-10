@component('admin.layouts.content')

<div class="container daily-report-show" dir="rtl">
    <h1 class="mb-4">جزئیات گزارش روزانه</h1>

    {{-- اطلاعات اصلی گزارش --}}
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">اطلاعات کلی</h5>
            <div class="table-responsive">
                <table class="table table-bordered text-center mb-0">
                    <tbody>
                        <tr>
                        @php
                            $dt = \Carbon\Carbon::parse($report->report_date);
                            $jalali = \Morilog\Jalali\Jalalian::fromCarbon($dt);

                            $weekdayMap = [
                                0 => 'یکشنبه', 1 => 'دوشنبه', 2 => 'سه‌شنبه',
                                3 => 'چهارشنبه', 4 => 'پنجشنبه', 5 => 'جمعه', 6 => 'شنبه'
                            ];
                        @endphp

                            <th>تاریخ</th>
                            <td>{{ $jalali->format('Y/m/d') }}</td>
                            <th>روز هفته</th>
                            <td>{{ $weekdayMap[$dt->dayOfWeek] }}</td>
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

    {{-- مواد اولیه (Daily Input Materials) --}}
    @if($report->dailyInputMaterials->count())
    <div class="card section-card">
        <div class="card-body">
            <h5 class="card-title">مواد اولیه</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>تأمین‌کننده</th>
                            <th>واحد</th>
                            <th>سرویس</th>
                            <th>نخل تقی</th>
                            <th>شیرینو</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->dailyInputMaterials as $material)
                        <tr>
                            <td class="align-middle">{{ $material->supplier->name ?? '-' }}</td>
                            <td class="align-middle">{{ $material->unit }}</td>
                            <td class="align-middle">{{ $material->service_1 }}</td>
                            <td class="align-middle">{{ $material->nakhl_taqi_1 }}</td>
                            <td class="align-middle">{{ $material->shirino_1 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif


    {{-- عملکرد کمپرسور و تانکر (Compressor & Tanker Performances) --}}
    @if($report->compressorTankerPerformances->count())
    <div class="card section-card mt-4">
        <div class="card-body">
            <h5 class="card-title">عملکرد کمپرسور و تانکر</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th>نام دستگاه</th>
                            <th>سرویس</th>
                            <th>مقدار</th>
                            <th>نخل تقی</th>
                            <th>شیرینو</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->compressorTankerPerformances as $performance)
                        <tr>
                            <td class="align-middle">{{ $performance->compressor_tanker }}</td>
                            <td class="align-middle">{{ $performance->service_2 }}</td>
                            <td class="align-middle">{{ $performance->quantity }}</td>
                            <td class="align-middle">{{ $performance->nakhl_taqi_2 }}</td>
                            <td class="align-middle">{{ $performance->shirino_2 }}</td>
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
                                <th> مشتری</th>
                                <th>محصول</th>
                                <th>مقدار فروش</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report->concreteSales as $sale)
                                <tr>
                                    <td class="align-middle">
                                        {{ $sale->customer->company_name ?? '-' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $sale->product ?? '-' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $sale->sale ?? '-' }}
                                    </td>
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
        $report->dailyInputMaterials->count() ||
        $report->compressorTankerPerformances->count() ||
        $report->concreteSales->count() ||
        $report->machineries->count() ||
        $report->breakdowns->count()
    )
    <div class="alert alert-secondary small-note">برای این گزارش هیچ داده‌ای ثبت نشده است.</div>
    @endunless

</div>

@endcomponent
