@component('admin.layouts.content', ['title' => 'گزارش فروش بتن'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش فروش بتن</h1>
                    <p class="text-xs text-gray-500 hidden sm:block">فیلتر و مشاهده گزارش‌ها</p>
                </div>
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
                <form method="GET" action="{{ route('daily-concrete-sales.report') }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <!-- From Date -->
                        <div>
                            <label for="from" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                از تاریخ
                            </label>
                            <input autocomplete="off" 
                                   type="text" 
                                   name="from" 
                                   id="from"
                                   value="{{ request('from') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm" 
                                   data-jdp
                                   placeholder="انتخاب تاریخ">
                        </div>

                        <!-- To Date -->
                        <div>
                            <label for="to" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                تا تاریخ
                            </label>
                            <input autocomplete="off" 
                                   type="text" 
                                   name="to" 
                                   id="to"
                                   value="{{ request('to') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm" 
                                   data-jdp
                                   placeholder="انتخاب تاریخ">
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

                        <!-- Monthly Report Link -->
                        <div class="flex items-end">
                            <a href="{{ route('reports.monthly-user') }}" 
                               class="w-full px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white font-medium rounded-lg transition-colors duration-200 text-xs sm:text-sm text-center">
                                <svg class="w-3.5 h-3.5 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span class="hidden sm:inline">گزارش ماهانه</span>
                                <span class="sm:hidden">ماهانه</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>نتایج گزارش</span>
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                ردیف
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                نام مشتری
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                مقدار
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($dailyConcretes as $index => $concrete)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 rounded font-bold text-gray-700 text-xs">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ $concrete->customer->company_name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded bg-blue-600 text-white font-bold text-sm">
                                        {{ number_format($concrete->total_sale, 2) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="bg-gray-100 rounded-full p-3 mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">هیچ گزارشی یافت نشد</p>
                                        <p class="text-xs text-gray-400 mt-1">لطفاً فیلترهای مختلفی را امتحان کنید</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($dailyConcretes->count() > 0)
                        <tfoot class="bg-gray-50">
                            <tr class="border-t-2 border-gray-300">
                                <td colspan="2" class="px-4 py-3 text-sm font-bold text-gray-900 text-center">
                                    جمع کل فروش
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <span class="inline-flex items-center px-4 py-1.5 rounded bg-green-600 text-white font-bold text-base">
                                        {{ number_format($totalSale, 2) }}
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- Pagination -->
            @if($dailyConcretes->hasPages())
                <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                        <!-- Mobile Pagination -->
                        <div class="flex w-full sm:hidden gap-2">
                            <a href="{{ $dailyConcretes->appends(request()->query())->nextPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$dailyConcretes->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                بعدی
                            </a>
                            <a href="{{ $dailyConcretes->appends(request()->query())->previousPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $dailyConcretes->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                قبلی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        </div>
                        <!-- Desktop Pagination -->
                        <div class="hidden sm:flex items-center justify-between w-full">
                            <div class="flex items-center gap-2">
                                <span class="text-xs sm:text-sm text-gray-600">
                                    صفحه <span class="font-bold text-blue-600">{{ $dailyConcretes->currentPage() }}</span> از <span class="font-bold">{{ $dailyConcretes->lastPage() }}</span>
                                </span>
                                <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                    {{ $dailyConcretes->total() }} مورد
                                </span>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ $dailyConcretes->appends(request()->query())->nextPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ !$dailyConcretes->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $dailyConcretes->appends(request()->query())->previousPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ $dailyConcretes->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Initialize Jalali datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({
        time: false,
        showTodayBtn: true
    });
}

// Optional: format existing dates
document.querySelectorAll('input[data-jdp]').forEach(input => {
    if(input.value && typeof moment !== 'undefined') {
        const m = moment(input.value, 'YYYY-MM-DD');
        if(m.isValid()) {
            input.value = m.format('jYYYY/jMM/jDD');
        }
    }
});
</script>

@endcomponent
