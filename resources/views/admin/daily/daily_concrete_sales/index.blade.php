@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه بتن'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش‌های روزانه بتن</h1>
                    </div>
                </div>
                
                @can('Selling-concrete')
                    <a href="{{ route('daily-concrete-sales.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ایجاد فروش روزانه</span>
                        <span class="sm:hidden">جدید</span>
                    </a>
                @endcan
            </div>
            
            <!-- Import Excel Section -->
            @can('Selling-concrete')
                <div class="mt-2.5 pt-2.5 border-t border-gray-100">
                    <form action="{{ route('daily-concrete-sales.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-2">
                        @csrf
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5 flex items-center gap-1">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                وارد کردن از Excel
                            </label>
                            <input type="file" 
                                   name="file" 
                                   id="file" 
                                   accept=".xlsx,.xls,.csv" 
                                   required
                                   class="block w-full text-xs sm:text-sm text-gray-600 file:mr-0 file:ml-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <button type="submit" 
                                class="flex-shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <span>وارد کردن</span>
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        <!-- Table Card -->
        @can('seein-selling-concrete')
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <span>لیست گزارش‌ها</span>
                        <span class="mr-auto text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $dailyReports->total() }} مورد</span>
                    </h2>
                </div>

                <!-- Mobile Cards View -->
                <div class="block lg:hidden divide-y divide-gray-200">
                    @forelse($dailyReports as $index => $report)
                        <div data-id="{{ $report->id }}" 
                             class="daily-report-row p-3 hover:bg-blue-50 transition-colors duration-150 cursor-pointer active:bg-blue-100"
                             onclick="window.location.href='/admin/daily-concrete-sales/{{ $report->id }}'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <div class="bg-blue-50 text-blue-600 rounded w-8 h-8 flex items-center justify-center font-bold text-xs">
                                        {{ $dailyReports->firstItem() + $index }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date))->format('Y/m/d') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">دوبار کلیک برای مشاهده</div>
                                    </div>
                                </div>
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                        {{ number_format($report->total_volume, 2) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full mb-3">
                                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500">هیچ گزارشی ثبت نشده است</p>
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    ردیف
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        تاریخ
                                    </div>
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                        </svg>
                                        حجم
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($dailyReports as $index => $report)
                                <tr data-id="{{ $report->id }}" 
                                    class="daily-report-row hover:bg-blue-50 transition-colors duration-150 cursor-pointer group">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-blue-100 rounded font-bold text-gray-700 group-hover:text-blue-600 text-xs">
                                            {{ $dailyReports->firstItem() + $index }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                        {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date))->format('Y/m/d') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                            {{ number_format($report->total_volume, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-12 text-center">
                                        <div class="inline-flex flex-col items-center">
                                            <div class="bg-gray-100 rounded-full p-3 mb-3">
                                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500 font-medium">هیچ گزارشی ثبت نشده است</p>
                                            <p class="text-xs text-gray-400 mt-1">برای شروع، یک گزارش جدید ایجاد کنید</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($dailyReports->hasPages())
                    <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                            <!-- Mobile Pagination -->
                            <div class="flex w-full sm:hidden gap-2">
                                <a href="{{ $dailyReports->previousPageUrl() ?? '#' }}" 
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $dailyReports->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    قبلی
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $dailyReports->nextPageUrl() ?? '#' }}" 
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$dailyReports->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                    بعدی
                                </a>
                            </div>
                            
                            <!-- Desktop Pagination -->
                            <div class="hidden sm:flex items-center justify-between w-full">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs sm:text-sm text-gray-600">
                                        صفحه <span class="font-bold text-blue-600">{{ $dailyReports->currentPage() }}</span> از <span class="font-bold">{{ $dailyReports->lastPage() }}</span>
                                    </span>
                                    <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                        {{ $dailyReports->total() }} مورد
                                    </span>
                                </div>
                                <div class="flex gap-1.5">
                                    <a href="{{ $dailyReports->previousPageUrl() ?? '#' }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ $dailyReports->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ $dailyReports->nextPageUrl() ?? '#' }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ !$dailyReports->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endcan
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Desktop table rows
    document.querySelectorAll('.daily-report-row').forEach(row => {
        row.addEventListener('dblclick', function() {
            const reportId = this.dataset.id;
            if (reportId) {
                window.location.href = `/admin/daily-concrete-sales/${reportId}`;
            }
        });
    });
});
</script>

@endcomponent
