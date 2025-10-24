@component('admin.layouts.content', ['title' => 'گزارش‌های روزانه'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش‌های روزانه</h1>
            </div>
        </div>

        <!-- Table Card -->
        @can('viewing-daily-report-of-the-concrete-workshop')
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <span>لیست گزارش‌ها</span>
                        <span class="mr-auto text-xs bg-blue-700 px-2 py-0.5 rounded">{{ $reports->total() }} مورد</span>
                    </h2>
                </div>

                <!-- Mobile Cards View -->
                <div class="block lg:hidden divide-y divide-gray-200">
                    @forelse($reports as $index => $report)
                        @php
                            $jalali = \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date));
                        @endphp
                        <div data-id="{{ $report->id }}" 
                             class="daily-report-row p-3 hover:bg-blue-50 transition-colors duration-150 cursor-pointer active:bg-blue-100"
                             onclick="window.location.href='/admin/daily-reports/{{ $report->id }}'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <div class="bg-blue-50 text-blue-600 rounded w-8 h-8 flex items-center justify-center font-bold text-xs">
                                        {{ $reports->firstItem() + $index }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $jalali->format('Y/m/d') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">دوبار کلیک برای مشاهده</div>
                                    </div>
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
                                    اقدامات
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $index => $report)
                                @php
                                    $jalali = \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($report->report_date));
                                @endphp
                                <tr data-id="{{ $report->id }}" 
                                    class="daily-report-row hover:bg-blue-50 transition-colors duration-150 cursor-pointer group">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-blue-100 rounded font-bold text-gray-700 group-hover:text-blue-600 text-xs">
                                            {{ $reports->firstItem() + $index }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                        {{ $jalali->format('Y/m/d') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                        <div class="flex justify-center gap-1.5">
                                            <a href="{{ route('daily-reports.show', $report->id) }}" 
                                               class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                مشاهده
                                            </a>

                                            @can('deleting-daily-workshop-report_of-concrete')
                                                <form action="{{ route('daily-reports.destroy', $report) }}" 
                                                      method="POST" 
                                                      class="inline-block"
                                                      onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این گزارش را حذف کنید؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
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
                @if($reports->hasPages())
                    <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                            <!-- Mobile Pagination -->
                            <div class="flex w-full sm:hidden gap-2">
                                <a href="{{ $reports->previousPageUrl() ?? '#' }}" 
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $reports->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    قبلی
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $reports->nextPageUrl() ?? '#' }}" 
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$reports->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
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
                                        صفحه <span class="font-bold text-blue-600">{{ $reports->currentPage() }}</span> از <span class="font-bold">{{ $reports->lastPage() }}</span>
                                    </span>
                                    <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                        {{ $reports->total() }} مورد
                                    </span>
                                </div>
                                <div class="flex gap-1.5">
                                    <a href="{{ $reports->previousPageUrl() ?? '#' }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ $reports->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ $reports->nextPageUrl() ?? '#' }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ !$reports->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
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
                window.location.href = `/admin/daily-reports/${reportId}`;
            }
        });
    });
});
</script>

@endcomponent
