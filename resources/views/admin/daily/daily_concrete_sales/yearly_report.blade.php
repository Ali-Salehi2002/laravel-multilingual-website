@component('admin.layouts.content', ['title' => 'گزارش سالانه بتن'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش سالانه</h1>
                        <p class="text-xs text-gray-500">خلاصه فروش سال 1404</p>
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

        <!-- Monthly Summary Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>خلاصه ماهانه</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                ماه
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                حجم کل
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                میانگین روزانه
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($monthlyData as $data)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::createFromDate(null, $data->month, 1))->format('F') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                        {{ number_format($data->total_sale, 2) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded bg-green-600 text-white font-bold text-sm">
                                        {{ number_format($data->avg_daily_sale, 2) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bar Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>نمودار فروش ماهانه</span>
                </h2>
            </div>
            <div class="p-3 sm:p-6">
                <div class="relative" style="height: 350px;">
                    <canvas id="yearlySalesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxBar = document.getElementById('yearlySalesChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: @json($chartMonths),
            datasets: [{
                label: 'حجم فروش (متر مکعب)',
                data: @json($chartSales),
                backgroundColor: '#3b82f6',
                borderColor: '#2563eb',
                borderWidth: 1,
                borderRadius: 6,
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
                        color: '#374151'
                    }
                }, 
                tooltip: { 
                    mode: 'index', 
                    intersect: false,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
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
                        color: '#374151'
                    },
                    grid: { 
                        color: '#e5e7eb',
                        drawBorder: false
                    }, 
                    ticks: { 
                        color: '#6b7280',
                        font: {
                            family: 'Vazirmatn',
                            size: 12
                        }
                    }
                },
                x: { 
                    title: { 
                        display: true, 
                        text: 'ماه',
                        font: {
                            family: 'Vazirmatn',
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    grid: { 
                        display: false,
                        drawBorder: false
                    }, 
                    ticks: { 
                        color: '#6b7280',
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

@endcomponent
