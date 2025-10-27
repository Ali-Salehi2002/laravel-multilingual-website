@component('admin.layouts.content', ['title' => 'گزارشات', 'breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'گزارشات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">
        
        <!-- Header with Breadcrumb -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-gradient-to-r from-green-600 to-emerald-700 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارشات</h1>
                </div>
                <a href="{{ route('daily-sales.section') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            
            {{-- Customer Detailed Report --}}
            <a href="{{ route('daily-concrete-sales.report') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-blue-600">گزارش به تفضیل مشتری</h3>
                        <p class="text-xs sm:text-sm text-gray-500">گزارش تفصیلی خریدهای مشتریان</p>
                    </div>
                </div>
            </a>

            {{-- Monthly Sales Report --}}
            <a href="{{ route('daily-concrete-sales.yearly-report') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-purple-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-purple-100 text-purple-600 rounded-lg p-2.5 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-purple-600">گزارش فروش ماهیانه</h3>
                        <p class="text-xs sm:text-sm text-gray-500">گزارش فروش به تفکیک ماه</p>
                    </div>
                </div>
            </a>

            {{-- Weekly Sales Report --}}
            <a href="{{ route('weekly-concrete-sales.report') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-green-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 text-green-600 rounded-lg p-2.5 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-green-600">گزارش فروش هفتگی</h3>
                        <p class="text-xs sm:text-sm text-gray-500">گزارش فروش هفته به هفته</p>
                    </div>
                </div>
            </a>

        </div>
    </div>
</div>

@endcomponent

