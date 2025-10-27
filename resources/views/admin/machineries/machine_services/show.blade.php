@component('admin.layouts.content', ['title' => 'نمایش سرویس', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'سرویس‌ها', 'url' => route('machine-services.index')],
    ['label' => 'جزئیات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">جزئیات سرویس</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('machine-services.edit', $machineService->id) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>ویرایش</span>
                </a>
                <a href="{{ route('machine-services.index') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>بازگشت</span>
                </a>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>اطلاعات سرویس</span>
                </h2>
            </div>

            <div class="p-3 sm:p-4 space-y-4">
                <!-- اطلاعات اولیه -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                    <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        اطلاعات اولیه
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">نام دستگاه</div>
                            <div class="text-sm font-semibold text-gray-900">{{ $machineService->machinery?->name ?? '-' }}</div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">تاریخ قبلی</div>
                            <div class="text-sm font-semibold text-gray-900">{{ $machineService->previous_date ? \Morilog\Jalali\Jalalian::fromDateTime($machineService->previous_date)->format('Y/m/d') : '-' }}</div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">تاریخ بعدی</div>
                            <div class="text-sm font-semibold text-gray-900">{{ \Morilog\Jalali\Jalalian::fromDateTime($machineService->next_date)->format('Y/m/d') }}</div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">کیلومتر قبلی</div>
                            <div class="text-sm font-semibold text-gray-900">{{ $machineService->previous_km ?? '-' }}</div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                            <div class="text-xs text-gray-500 mb-1">کیلومتر بعدی</div>
                            <div class="text-sm font-semibold text-gray-900">{{ $machineService->next_km }}</div>
                        </div>
                    </div>
                </div>

                <!-- چک‌لیست بازدید و تعویض‌ها -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                    <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        بازدید و تعویض‌ها
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($checkboxes as $key => $label)
                            <div class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-lg {{ $machineService->$key ? 'bg-green-50 border-green-300' : 'bg-white' }}">
                                @if($machineService->$key)
                                    <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                                <span class="text-xs sm:text-sm {{ $machineService->$key ? 'text-green-700 font-medium' : 'text-gray-500' }}">
                                    {{ $label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
