@component('admin.layouts.content', ['title' => 'فروش روزانه', 'breadcrumbs' => [
    ['label' => 'فروش روزانه']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">
        
        <!-- Header with Breadcrumb -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-gradient-to-r from-teal-600 to-cyan-700 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">فروش روزانه</h1>
                </div>
                <a href="{{ route('admin') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            
            {{-- Daily Concrete Sales --}}
            <a href="{{ route('daily-concrete-sales.redirect') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-blue-600">ثبت فروش روزانه</h3>
                        <p class="text-xs sm:text-sm text-gray-500">ثبت و مدیریت فروش روزانه بتن</p>
                    </div>
                </div>
            </a>

            {{-- Daily Input Materials --}}
            <a href="{{ route('daily-input-materials.index') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-orange-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-orange-100 text-orange-600 rounded-lg p-2.5 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-orange-600">ثبت مواد و مصالح ورودی</h3>
                        <p class="text-xs sm:text-sm text-gray-500">ثبت مواد اولیه ورودی</p>
                    </div>
                </div>
            </a>

            {{-- Reports --}}
            <a href="{{ route('daily-sales.reports.index') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-green-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 text-green-600 rounded-lg p-2.5 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-green-600">گزارشات</h3>
                        <p class="text-xs sm:text-sm text-gray-500">گزارشات تفصیلی و تحلیلی</p>
                    </div>
                </div>
            </a>

        </div>
    </div>
</div>

@endcomponent
