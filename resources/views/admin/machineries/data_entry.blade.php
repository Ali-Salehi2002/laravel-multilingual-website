@component('admin.layouts.content', ['title' => 'ورود اطلاعات ماشین‌آلات', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'ورود اطلاعات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header with Breadcrumb -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">ورود اطلاعات ماشین‌آلات</h1>
                        <p class="text-xs text-gray-500 mt-0.5">ثبت و بروزرسانی اطلاعات</p>
                    </div>
                </div>
                <a href="{{ route('machineries.section') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            
            @can('machine-services.edit')
                <a href="{{ route('vehicle-insurances.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-blue-600">ثبت بیمه نامه و معاینه فنی</h3>
                            <p class="text-xs sm:text-sm text-gray-500">ثبت و بروزرسانی بیمه ماشین‌آلات</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('machine-services.edit')
                <a href="{{ route('truck-mixer-inspections.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-indigo-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-indigo-100 text-indigo-600 rounded-lg p-2.5 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-indigo-600">ثبت چکلیست بازرسی</h3>
                            <p class="text-xs sm:text-sm text-gray-500">ثبت و مدیریت چکلیست‌های بازرسی</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('machine-services.edit')
                <a href="{{ route('machine-services.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-orange-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-orange-100 text-orange-600 rounded-lg p-2.5 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-orange-600">ثبت سرویس و نگهداری دوره‌ای</h3>
                            <p class="text-xs sm:text-sm text-gray-500">ثبت و مدیریت سرویس‌ها و نگهداری ماشین‌آلات</p>
                        </div>
                    </div>
                </a>
            @endcan

        </div>
    </div>
</div>

@endcomponent

