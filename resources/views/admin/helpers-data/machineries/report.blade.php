@component('admin.layouts.content', ['title' => 'گزارش ماشین‌آلات', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'ماشین آلات', 'url' => route('machineries.index')],
    ['label' => 'گزارش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center gap-2">
                <div class="bg-green-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">گزارش ماشین‌آلات</h1>
            </div>
        </div>

        @if($machineries->count())
            <!-- Table Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="bg-green-600 px-2 py-1.5 sm:px-4 sm:py-2.5">
                    <h2 class="text-xs sm:text-base font-semibold text-white flex items-center gap-1 sm:gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <span>وضعیت بیمه و معاینه</span>
                        <span class="mr-auto text-xs bg-green-700 px-1.5 py-0.5 sm:px-2 rounded">{{ $machineries->total() }}</span>
                    </h2>
                </div>

                <!-- Table View (All Devices) -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-2 sm:px-4 py-2 sm:py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    #
                                </th>
                                <th scope="col" class="px-2 sm:px-4 py-2 sm:py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-green-600 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                        </svg>
                                        خودرو
                                    </div>
                                </th>
                                <th scope="col" class="px-2 sm:px-4 py-2 sm:py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-blue-600 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        تاریخ اعتبار بیمه 
                                    </div>
                                </th>
                                <th scope="col" class="px-2 sm:px-4 py-2 sm:py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                    <div class="flex items-center justify-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-purple-600 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                        </svg>
                                        تاریخ اعتبار معاینه فنی
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-400">
                            @foreach($machineries as $machinery)
                                @php
                                    // Insurance expiration check
                                    $endDate = optional($machinery->latestInsurance)->end_date;
                                    $cellClass = '';
                                    $textClass = 'text-gray-900';

                                    if ($endDate) {
                                        $today = \Carbon\Carbon::today();
                                        $end = \Carbon\Carbon::parse($endDate);

                                        if ($end->isPast()) {
                                            $cellClass = 'bg-red-100 border-r-4 border-red-600';
                                            $textClass = 'text-red-900 font-bold';
                                        } elseif ($today->diffInDays($end) <= 10) {
                                            $cellClass = 'bg-yellow-100 border-r-4 border-yellow-600';
                                            $textClass = 'text-yellow-900 font-bold';
                                        }
                                    }

                                    // Inspection expiration check
                                    $inspectionDate = optional($machinery->latestInspection)->valid_until;
                                    $inspectionCellClass = '';
                                    $inspectionTextClass = 'text-gray-900';

                                    if ($inspectionDate) {
                                        $today = \Carbon\Carbon::today();
                                        $inspectionEnd = \Carbon\Carbon::parse($inspectionDate);

                                        if ($inspectionEnd->isPast()) {
                                            $inspectionCellClass = 'bg-red-100 border-r-4 border-red-600';
                                            $inspectionTextClass = 'text-red-900 font-bold';
                                        } elseif ($today->diffInDays($inspectionEnd) <= 10) {
                                            $inspectionCellClass = 'bg-yellow-100 border-r-4 border-yellow-600';
                                            $inspectionTextClass = 'text-yellow-900 font-bold';
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-green-50 transition-colors duration-150 group">
                                    <td class="px-1 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 sm:w-7 sm:h-7 bg-gray-100 group-hover:bg-green-100 rounded font-bold text-gray-700 group-hover:text-green-600 text-xs">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>
                                    <td class="px-2 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm text-center">
                                        <div class="font-semibold text-gray-900">{{ $machinery->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $machinery->plate ?? '-' }}</div>
                                    </td>
                                    <td class="px-2 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm text-center {{ $cellClass }}">
                                        <span class="{{ $textClass }}">
                                            {{ $endDate ? \Morilog\Jalali\Jalalian::fromDateTime($endDate)->format('Y/m/d') : '-' }}
                                        </span>
                                    </td>
                                    <td class="px-2 sm:px-4 py-2 sm:py-3 whitespace-nowrap text-xs sm:text-sm text-center {{ $inspectionCellClass }}">
                                        <span class="{{ $inspectionTextClass }}">
                                            {{ $inspectionDate ? \Morilog\Jalali\Jalalian::fromDateTime($inspectionDate)->format('Y/m/d') : '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($machineries->hasPages())
                    <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <!-- Navigation Buttons -->
                            <div class="flex items-center gap-2">
                                <a href="{{ $machineries->previousPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $machineries->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                    قبلی
                                </a>
                                <a href="{{ $machineries->nextPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$machineries->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    بعدی
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                            </div>
                            
                            <!-- Page Info -->
                            <div class="text-xs sm:text-sm text-gray-600">
                                صفحه {{ $machineries->currentPage() }} از {{ $machineries->lastPage() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500">هیچ ماشینی یافت نشد.</p>
                </div>
            </div>
        @endif
    </div>
</div>

@endcomponent
