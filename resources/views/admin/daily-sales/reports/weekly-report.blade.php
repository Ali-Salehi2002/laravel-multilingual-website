@component('admin.layouts.content', ['title' => 'گزارش هفتگی فروش', 'breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'گزارشات', 'url' => route('daily-sales.reports.index')],
    ['label' => 'گزارش هفتگی']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش هفتگی فروش</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">خلاصه‌ای از فروش در هر هفته ماه انتخاب‌شده</p>
                    </div>
                </div>
                <a href="{{ route('daily-concrete-sales.index') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="hidden sm:inline">بازگشت</span>
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>فیلترها</span>
                </h2>
            </div>
            <div class="p-3 sm:p-4">
                @php
                    $defaultYear = 1404; // fixed year
                    $nowJalali = \Morilog\Jalali\Jalalian::fromCarbon(now());
                    $defaultMonth = request('month', $nowJalali->getMonth());
                @endphp

                <form id="weeklyReportForm" action="{{ route('weekly-concrete-sales.report') }}" method="GET">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <!-- Year -->
                        <div>
                            <label for="year" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                سال
                            </label>
                            <input type="number" 
                                   id="year" 
                                   name="year"
                                   value="{{ $defaultYear }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center bg-gray-50" 
                                   min="1300" 
                                   max="1500" 
                                   readonly>
                        </div>

                        <!-- Month -->
                        <div>
                            <label for="month" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                ماه
                            </label>
                            <select id="month" 
                                    name="month" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center" 
                                    required>
                                @php
                                    $jalaliMonths = [
                                        1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد',
                                        4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور',
                                        7 => 'مهر', 8 => 'آبان', 9 => 'آذر',
                                        10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
                                    ];
                                @endphp
                                @foreach ($jalaliMonths as $num => $name)
                                    <option value="{{ $num }}" {{ $num == $defaultMonth ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-end">
                            <button type="submit" 
                                    class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 text-xs sm:text-sm">
                                <svg class="w-3.5 h-3.5 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="hidden sm:inline">نمایش گزارش</span>
                                <span class="sm:hidden">جستجو</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Weekly Report Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>نتایج هفتگی</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                @if(count($weeklyData) > 0)
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    هفته
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    تعداد روز
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    حجم فروش
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    میانگین روزانه
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($weeklyData as $week)
                                <tr class="hover:bg-blue-50 transition-colors duration-150">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                        هفته {{ $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded bg-gray-100 text-gray-800 font-semibold text-xs">
                                            {{ $week['days'] }} روز
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                            {{ number_format($week['total_sales'], 2) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded bg-green-600 text-white font-bold text-sm">
                                            {{ number_format($week['average_sales'], 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-8 text-center">
                        <div class="inline-flex flex-col items-center">
                            <div class="bg-gray-100 rounded-full p-3 mb-3">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">داده‌ای برای نمایش وجود ندارد</p>
                            <p class="text-xs text-gray-400 mt-1">ماه دیگری را انتخاب کنید</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Chart -->
        @if(!empty($chartWeeks))
            <div class="bg-gray-900 rounded-lg shadow-sm border border-gray-800">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>نمودار فروش هفتگی</span>
                    </h2>
                </div>
                <div class="p-3 sm:p-6 bg-gray-900">
                    <div class="relative" style="height: 350px;">
                        <canvas id="weeklySalesChart"></canvas>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Chart Script --}}
@if(!empty($chartWeeks))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('weeklySalesChart').getContext('2d');

        // Highly distinct colors for better visual separation
        const backgroundColors = [
            'rgba(59, 130, 246, 0.8)',    // هفته 1 - Bright Blue
            'rgba(16, 185, 129, 0.8)',    // هفته 2 - Emerald Green
            'rgba(251, 146, 60, 0.8)',    // هفته 3 - Orange
            'rgba(168, 85, 247, 0.8)',    // هفته 4 - Purple
            'rgba(236, 72, 153, 0.8)',    // هفته 5 - Pink
            'rgba(250, 204, 21, 0.8)',    // هفته 6 - Yellow
            'rgba(239, 68, 68, 0.8)',     // هفته 7 - Red
            'rgba(6, 182, 212, 0.8)',     // هفته 8 - Cyan
            'rgba(217, 70, 239, 0.8)',    // هفته 9 - Magenta
            'rgba(132, 204, 22, 0.8)',    // هفته 10 - Lime
            'rgba(249, 115, 22, 0.8)',    // هفته 11 - Deep Orange
            'rgba(99, 102, 241, 0.8)'     // هفته 12 - Indigo
        ];

        const borderColors = [
            '#3b82f6',  // Blue
            '#10b981',  // Green
            '#fb923c',  // Orange
            '#a855f7',  // Purple
            '#ec4899',  // Pink
            '#facc15',  // Yellow
            '#ef4444',  // Red
            '#06b6d4',  // Cyan
            '#d946ef',  // Magenta
            '#84cc16',  // Lime
            '#f97316',  // Deep Orange
            '#6366f1'   // Indigo
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartWeeks),
                datasets: [{
                    label: 'حجم فروش (متر مکعب)',
                    data: @json($chartSales),
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 2,
                    borderRadius: 6,
                    hoverBackgroundColor: backgroundColors.map(c => c.replace('0.8', '1')),
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                family: 'Vazirmatn',
                                size: 14
                            },
                            padding: 15,
                            color: '#e5e7eb'
                        }
                    },
                    tooltip: { 
                        mode: 'index', 
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.95)',
                        titleColor: '#f3f4f6',
                        bodyColor: '#d1d5db',
                        borderColor: '#374151',
                        borderWidth: 1,
                        titleFont: {
                            family: 'Vazirmatn',
                            size: 14
                        },
                        bodyFont: {
                            family: 'Vazirmatn',
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 6
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { 
                            display: true, 
                            text: 'حجم فروش (متر مکعب)',
                            font: {
                                family: 'Vazirmatn',
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#d1d5db'
                        },
                        grid: { 
                            color: 'rgba(55, 65, 81, 0.5)',
                            drawBorder: false
                        },
                        ticks: { 
                            color: '#9ca3af',
                            font: {
                                family: 'Vazirmatn',
                                size: 12
                            }
                        }
                    },
                    x: {
                        title: { 
                            display: true, 
                            text: 'هفته',
                            font: {
                                family: 'Vazirmatn',
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#d1d5db'
                        },
                        grid: { 
                            display: false,
                            drawBorder: false,
                            color: 'rgba(55, 65, 81, 0.3)'
                        },
                        ticks: { 
                            color: '#9ca3af',
                            font: {
                                family: 'Vazirmatn',
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    });
    </script>
@endif

<script>
    document.getElementById('month').addEventListener('change', function () {
        document.getElementById('weeklyReportForm').submit();
    });
</script>



@endcomponent
