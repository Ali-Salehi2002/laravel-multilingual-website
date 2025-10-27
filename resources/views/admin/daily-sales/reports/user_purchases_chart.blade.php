@component('admin.layouts.content', ['title' => 'گزارش خرید کاربران', 'breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'گزارشات', 'url' => route('daily-sales.reports.index')],
    ['label' => 'گزارش خرید کاربران']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش خرید کاربران</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">نمایش فعالیت خرید ماهانه</p>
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
                    <span>انتخاب ماه و سال</span>
                </h2>
            </div>
            <div class="p-3 sm:p-4">
                <form method="GET">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <!-- Month -->
                        <div>
                            <label for="month" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                ماه (جلالی)
                            </label>
                            <input type="number" 
                                   id="month"
                                   name="month" 
                                   value="{{ $jMonth ?? $month }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center" 
                                   min="1" 
                                   max="12">
                        </div>

                        <!-- Year -->
                        <div>
                            <label for="year" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                سال (جلالی)
                            </label>
                            <input type="number" 
                                   id="year"
                                   name="year" 
                                   value="{{ $jYear ?? $year }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center" 
                                   min="1300" 
                                   max="1500">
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

        <!-- Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span>نقشه گرمایی خرید کاربران</span>
                </h2>
            </div>
            <div class="p-3 sm:p-6">
                {{-- CDN های Chart.js و matrix plugin --}}
                <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
                <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@2"></script>

                <!-- Legend -->
                <div class="mb-4 flex flex-wrap items-center gap-3 justify-center sm:justify-start">
                    <span class="text-sm font-semibold text-gray-700">راهنمای رنگ‌ها:</span>
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded" style="background-color: #ef4444;"></div>
                        <span class="text-xs text-gray-600">بدون خرید</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded" style="background-color: #10b981;"></div>
                        <span class="text-xs text-gray-600">1 خرید</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded" style="background-color: #059669;"></div>
                        <span class="text-xs text-gray-600">2-3 خرید</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded" style="background-color: #047857;"></div>
                        <span class="text-xs text-gray-600">4+ خرید</span>
                    </div>
                </div>

                <div class="overflow-auto rounded-lg border border-gray-200 bg-gray-50 p-2" style="direction:rtl;">
                    <canvas id="heatmap" style="width:100%; display:block;"></canvas>
                </div>

                <script>
                    (function () {
                        // داده‌ها از PHP
                        const points = @json($points, JSON_NUMERIC_CHECK);
                        const yLabels = @json($yLabels, JSON_UNESCAPED_UNICODE);
                        const daysInMonth = {{ $daysInMonth }};
                        const rowHeight = 32;

                        const canvas = document.getElementById('heatmap');
                        canvas.height = Math.max(250, yLabels.length * rowHeight);
                        // جهت کانواس (برای تعاملات و tooltip)
                        canvas.style.direction = 'rtl';

                        const ctx = canvas.getContext('2d');

                        function colorForValue(v) {
                            if (!v || v === 0) return '#ef4444'; // red-500
                            if (v === 1) return '#10b981'; // emerald-500
                            if (v > 1 && v <= 3) return '#059669'; // emerald-600
                            return '#047857'; // emerald-700
                        }

                        const data = {
                            datasets: [{
                                label: 'خرید (روز × کاربر)',
                                data: points,
                                backgroundColor: function(ctx) {
                                    const v = ctx.raw.v;
                                    return colorForValue(v);
                                },
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        };

                        new Chart(ctx, {
                            type: 'matrix',
                            data: data,
                            options: {
                                parsing: false,
                                maintainAspectRatio: false,
                                scales: {
                                    // محور X: روزها — معکوس شده تا از راست به چپ نمایش داده شود
                                    x: {
                                        type: 'linear',
                                        position: 'top',
                                        min: 1,
                                        max: daysInMonth,
                                        reverse: true, // <-- این باعث می‌شود روز 1 در سمت راست باشد
                                        ticks: {
                                            stepSize: 1,
                                            callback: function(val) {
                                                return Number(val).toString();
                                            },
                                            color: '#374151',
                                            font: {
                                                family: 'Vazirmatn',
                                                size: 12,
                                                weight: 'bold'
                                            }
                                        },
                                        grid: {
                                            drawBorder: true,
                                            color: '#e5e7eb',
                                            lineWidth: 1
                                        }
                                    },
                                    // محور Y: نام کاربران، قرارگیری در سمت راست برای RTL
                                    y: {
                                        type: 'category',
                                        labels: yLabels,
                                        offset: true,
                                        position: 'right', // <-- لیبل‌ها در سمت راست قرار می‌گیرند
                                        ticks: {
                                            color: '#374151',
                                            font: {
                                                family: 'Vazirmatn',
                                                size: 12
                                            }
                                        },
                                        grid: {
                                            drawBorder: true,
                                            color: '#e5e7eb',
                                            lineWidth: 1
                                        }
                                    }
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: 'rgba(0, 0, 0, 0.85)',
                                        titleFont: {
                                            family: 'Vazirmatn',
                                            size: 13
                                        },
                                        bodyFont: {
                                            family: 'Vazirmatn',
                                            size: 12
                                        },
                                        padding: 12,
                                        cornerRadius: 6,
                                        callbacks: {
                                            title: function() { return ''; },
                                            label: function(ctx) {
                                                const raw = ctx.raw;
                                                const user = yLabels[raw.y] ?? raw.y;
                                                const day = raw.x;
                                                const value = raw.v;
                                                return user + ' — روز ' + day + ' : ' + (value ? value + ' خرید' : 'بدون خرید');
                                            }
                                        }
                                    }
                                },
                                elements: {
                                    rectangle: {}
                                }
                            }
                        });
                    })();
                </script>
            </div>
        </div>
    </div>
</div>

@endcomponent 
