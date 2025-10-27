@component('admin.layouts.content', ['title' => 'جزئیات گزارش روزانه', 'breadcrumbs' => [
    ['label' => 'گزارش روزانه کارگاه بتن', 'url' => route('daily-reports.index')],
    ['label' => 'جزئیات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">جزئیات گزارش روزانه</h1>
                        @php
                            $dt = \Carbon\Carbon::parse($report->report_date);
                            $jalali = \Morilog\Jalali\Jalalian::fromCarbon($dt);
                        @endphp
                        <p class="text-xs text-gray-500">
                            {{ $jalali->format('Y/m/d') }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('daily-reports.index') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="hidden sm:inline">بازگشت</span>
                </a>
            </div>
        </div>

        <!-- Report Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>اطلاعات کلی</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="bg-white">
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            @php
                                $weekdayMap = [
                                    0 => 'یکشنبه', 1 => 'دوشنبه', 2 => 'سه‌شنبه',
                                    3 => 'چهارشنبه', 4 => 'پنجشنبه', 5 => 'جمعه', 6 => 'شنبه'
                                ];
                            @endphp
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 bg-gray-50 text-center w-1/4">تاریخ</th>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center w-1/4">{{ $jalali->format('Y/m/d') }}</td>
                            <th class="px-4 py-3 text-xs font-bold text-gray-700 bg-gray-50 text-center w-1/4">روز هفته</th>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center w-1/4">{{ $weekdayMap[$dt->dayOfWeek] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Personnel Section -->
        @if($report->personnels->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>پرسنل</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->personnels->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">سمت</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">حاضر</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">غایب</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">مرخصی / ماموریت</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->personnels as $personnel)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $personnel->position }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-green-100 text-green-800 font-semibold text-xs">
                                    {{ $personnel->count_present }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-red-100 text-red-800 font-semibold text-xs">
                                    {{ $personnel->count_absent }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-yellow-100 text-yellow-800 font-semibold text-xs">
                                    {{ $personnel->count_mission_leave }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Foods Section -->
        @if($report->foods->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>غذاها</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->foods->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نوع وعده</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شرح منو</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">تعداد وعده</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->foods as $food)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $food->meal_type }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $food->menu_description }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $food->portions_count }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Inventories Section -->
        @if($report->inventories->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>موجودی‌ها</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->inventories->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نام آیتم</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">واحد</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نخل تقی</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شیرینو 1</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شیرینو 1.5</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->inventories as $inventory)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $inventory->item_name }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $inventory->unit }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $inventory->nakhl_taqi_qty }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $inventory->shirino_1_qty }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $inventory->shirino_1_5_qty }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Daily Input Materials Section -->
        @if($report->dailyInputMaterials->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>مواد اولیه</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->dailyInputMaterials->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">تأمین‌کننده</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">واحد</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">سرویس</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نخل تقی</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شیرینو</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->dailyInputMaterials as $material)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $material->supplier->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $material->unit }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $material->service_1 }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $material->nakhl_taqi_1 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $material->shirino_1 }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Compressor & Tanker Performance Section -->
        @if($report->compressorTankerPerformances->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                        <span>عملکرد کمپرسور و تانکر</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->compressorTankerPerformances->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نام دستگاه</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">سرویس</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">مقدار</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نخل تقی</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شیرینو</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->compressorTankerPerformances as $performance)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $performance->compressor_tanker }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $performance->service_2 }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $performance->quantity }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $performance->nakhl_taqi_2 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-100 text-blue-800 font-semibold text-xs">
                                    {{ $performance->shirino_2 }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Concrete Sales Section -->
        @if($report->concreteSales->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>فروش بتن</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->concreteSales->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">مشتری</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">محصول</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">مقدار فروش</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->concreteSales as $sale)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $sale->customer->company_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $sale->product ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                    {{ $sale->sale ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Machineries Section -->
        @if($report->machineries->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        <span>ماشین‌آلات</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->machineries->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نام ماشین</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">واحد</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">تعداد</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">وضعیت</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">موقعیت</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">مالک</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">یادداشت</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->machineries as $machine)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $machine->machine_name }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $machine->unit }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">{{ $machine->count }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">
                                @if($machine->status)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded bg-green-100 text-green-800 font-semibold text-xs">فعال</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 text-gray-800 font-semibold text-xs">غیرفعال</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $machine->location }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $machine->owner }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $machine->notes }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Machine Breakdowns Section -->
        @if($report->breakdowns->count())
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <span>خرابی‌های ماشین‌آلات</span>
                    </span>
                    <span class="text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $report->breakdowns->count() }} مورد</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">نام ماشین</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">شماره پلاک</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">راننده</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">علت خرابی</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($report->breakdowns as $breakdown)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-4 py-3 text-sm text-gray-900 text-center font-semibold">{{ $breakdown->machine_name }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $breakdown->plate_number }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600 text-center">{{ $breakdown->driver }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-center">{{ $breakdown->breakdown_reason }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Empty State -->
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
        <div class="bg-yellow-50 border-r-4 border-yellow-500 text-yellow-700 px-4 py-3 rounded-xl shadow-sm">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-sm">برای این گزارش هیچ داده‌ای ثبت نشده است.</p>
            </div>
        </div>
        @endunless

    </div>
</div>

@endcomponent
