@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="min-h-screen bg-gray-50" dir="rtl">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-4 md:mb-8">
        <div class="px-3 py-3 md:px-6 md:py-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">دسترسی‌های من</h1>
        </div>
    </div>

    <!-- Permissions Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3 md:gap-6 px-3 md:px-6">
        
        {{-- ماشین آلات و تجهیزات --}}
        @can('machineries.view')
        <div class="group h-full">
            <a href="{{ route('machineries.section') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-slate-700 to-slate-800 shadow-md">
                        <i data-feather="truck" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-slate-700 transition-colors">
                        ماشین آلات و تجهیزات
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- فرصت های فروش --}}
        @can('sales.view')
        <div class="group h-full">
            <a href="{{ route('sales-opportunities.index') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-emerald-600 to-green-700 shadow-md">
                        <i data-feather="trending-up" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">
                        فرصت های فروش
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- اطلاعات اولیه --}}
        @can('helpers.view')
        <div class="group h-full">
            <a href="{{ route('helpers-data.index') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-purple-600 to-violet-700 shadow-md">
                        <i data-feather="database" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-purple-700 transition-colors">
                        اطلاعات اولیه
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- مناقصه --}}
        @can('tenders.view')
        <div class="group h-full">
            <a href="{{ route('tenders.redirect') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-blue-700 to-indigo-800 shadow-md">
                        <i data-feather="file-text" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                        
                        {{-- Badge for tender-comments.create --}}
                        @if(auth()->user()->can('tender-comments.create') && isset($uncommentedTendersCount) && $uncommentedTendersCount > 0)
                            <span class="absolute -top-1 -right-1 md:-top-2 md:-right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 md:h-6 md:w-6 flex items-center justify-center font-bold shadow-lg">
                                {{ $uncommentedTendersCount }}
                            </span>
                        @endif
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-blue-700 transition-colors">
                        مناقصه
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- فروش روزانه --}}
        @can('seein-selling-concrete')
        <div class="group h-full">
            <a href="{{ route('daily-sales.section') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-teal-600 to-cyan-700 shadow-md">
                        <i data-feather="calendar" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-teal-700 transition-colors">
                        فروش روزانه
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- گزارش روزانه کارگاه بتن --}}
        @can('daily-reports.view')
        <div class="group h-full">
            <a href="{{ route('daily-reports.index') }}" class="block h-full">
                <div class="bg-white rounded-lg md:rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-3 md:p-6 text-center group-hover:scale-105 transform h-full flex flex-col justify-center border border-gray-100">
                    <!-- Icon Container -->
                    <div class="relative inline-flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full mb-2 md:mb-4 mx-auto bg-gradient-to-r from-orange-500 to-amber-600 shadow-md">
                        <i data-feather="clipboard" class="w-6 h-6 md:w-8 md:h-8 text-white"></i>
                    </div>

                    <!-- Label -->
                    <h3 class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-orange-600 transition-colors">
                        گزارش روزانه کارگاه بتن
                    </h3>
                </div>
            </a>
        </div>
        @endcan

        {{-- Empty state if no permissions --}}
        @if(!auth()->user()->can('machineries.view') && 
            !auth()->user()->can('sales.view') && 
            !auth()->user()->can('helpers.view') && 
            !auth()->user()->can('tenders.view') && 
            !auth()->user()->can('daily-sales.view'))
        <div class="col-span-full">
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-feather="lock" class="w-8 h-8 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">هیچ دسترسی فعالی یافت نشد</h3>
                <p class="text-gray-500">لطفاً با مدیر سیستم تماس بگیرید</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endcomponent
