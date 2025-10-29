@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header with Breadcrumb -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-gradient-to-r from-purple-600 to-violet-700 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">اطلاعات اولیه</h1>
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
            
            @can('Add-sales-opportunity-products')
                <a href="{{ route('sale.products.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-blue-600">محصولات فرصت فروش</h3>
                            <p class="text-xs sm:text-sm text-gray-500">لیست و مدیریت محصولات</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('Adding-customers-daily')
                <a href="{{ route('daily-customers.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-green-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-green-100 text-green-600 rounded-lg p-2.5 group-hover:bg-green-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-green-600">مشتریان</h3>
                            <p class="text-xs sm:text-sm text-gray-500">اطلاعات مشتریان و تماس‌ها</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('Add-Suppliers')
                <a href="{{ route('suppliers.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-indigo-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-indigo-100 text-indigo-600 rounded-lg p-2.5 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-indigo-600">تأمین‌کنندگان</h3>
                            <p class="text-xs sm:text-sm text-gray-500">مدیریت اطلاعات تأمین‌کنندگان</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('show-users')
                <a href="{{ route('users.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-purple-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-purple-100 text-purple-600 rounded-lg p-2.5 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-purple-600">کاربران</h3>
                            <p class="text-xs sm:text-sm text-gray-500">مدیریت کاربران سیستم</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('permission-controll')
                <a href="{{ route('permissions.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-orange-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-orange-100 text-orange-600 rounded-lg p-2.5 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-orange-600">همه دسترسی‌ها</h3>
                            <p class="text-xs sm:text-sm text-gray-500">مدیریت مجوزها و نقش‌ها</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('view-machineries')
                <a href="{{ route('machineries.index') }}" 
                   class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-teal-300 transition-all duration-200 group">
                    <div class="flex items-start gap-3">
                        <div class="bg-teal-100 text-teal-600 rounded-lg p-2.5 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-teal-600">ماشین آلات و تجهیزات</h3>
                            <p class="text-xs sm:text-sm text-gray-500">لیست و مدیریت وسایل و تجهیزات</p>
                        </div>
                    </div>
                </a>
            @endcan

            @can('inspection-checklist-items-view')
            <a href="{{ route('inspection-checklist-items.index') }}" 
               class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md hover:border-cyan-300 transition-all duration-200 group">
                <div class="flex items-start gap-3">
                    <div class="bg-cyan-100 text-cyan-600 rounded-lg p-2.5 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 mb-1 group-hover:text-cyan-600">موارد چک لیست بازرسی</h3>
                        <p class="text-xs sm:text-sm text-gray-500">مدیریت موارد قابل بررسی در چک لیست</p>
                    </div>
                </div>
            </a>
            @endcan

        </div>
    </div>
</div>

@endcomponent
