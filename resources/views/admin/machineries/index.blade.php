@component('admin.layouts.content', ['title' => 'ماشین آلات و تجهیزات', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">
        
        <!-- Header with Breadcrumb -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-gradient-to-r from-slate-700 to-slate-800 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">ماشین آلات و تجهیزات</h1>
                </div>
                <a href="{{ route('admin') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            
            @can('machine-services.edit')
                <a href="{{ route('machineries.data-entry') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-blue-600">ورود اطلاعات</h3>
                            <p class="text-xs sm:text-sm text-gray-500">ثبت و بروزرسانی اطلاعات ماشین‌آلات</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('view-machineries')
                <a href="{{ route('machineries.report') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-green-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-green-100 text-green-600 rounded-lg p-2.5 group-hover:bg-green-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-green-600">گزارش وضعیت بیمه نامه و معاینه فنی</h3>
                            <p class="text-xs sm:text-sm text-gray-500">مشاهده گزارش‌ها و تحلیل داده‌های ماشین‌آلات</p>
                        </div>
                    </div>
                </a>
            @endcan

            <!-- @can('view-machineries')
                <a href="{{ route('machineries.documents.all') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-indigo-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-indigo-100 text-indigo-600 rounded-lg p-2.5 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-indigo-600">مدیریت مدارک</h3>
                            <p class="text-xs sm:text-sm text-gray-500">مدیریت مدارک ماشین‌آلات و لیست امانتی</p>
                        </div>
                    </div>
                </a>
            @endcan -->

        </div>
    </div>
</div>

@endcomponent
