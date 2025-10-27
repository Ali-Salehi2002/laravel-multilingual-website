@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'فروش', 'url' => route('sales.index')],
    ['label' => 'جزئیات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">جزئیات فرصت فروش</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">مشاهده اطلاعات کامل</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('sales.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        بازگشت
                    </a>
                    <a href="{{ route('sales.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        ایجاد فرصت
                    </a>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>اطلاعات اولیه</span>
                </h2>
            </div>

            <div class="p-3 sm:p-4">
                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="space-y-2">
                        <div class="text-sm"><span class="font-semibold text-gray-700">ثبت کننده:</span> <span class="text-gray-600">{{ $sale->user->name ?? 'نامشخص' }}</span></div>
                        <div class="text-sm"><span class="font-semibold text-gray-700">شرکت:</span> <span class="text-gray-600">{{ $sale->company_name ?? '-' }}</span></div>
                        <div class="text-sm"><span class="font-semibold text-gray-700">آدرس:</span> <span class="text-gray-600">{{ $sale->address ?? '-' }}</span></div>
                        <div class="text-sm">
                            <span class="font-semibold text-gray-700">مسئولین مرتبط:</span>
                            @if($sale->responsibles->count())
                                <div class="mt-1 space-y-1">
                                    @foreach($sale->responsibles as $responsible)
                                        <div class="text-gray-600">
                                            {{ $responsible->responsible_name ?? '-' }} - {{ $responsible->phone ?? '-' }}
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-600">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="text-sm"><span class="font-semibold text-gray-700">نحوه شروع مذاکره:</span> <span class="text-gray-600">{{ $sale->negotiation_start ?? '-' }}</span></div>
                        <div class="text-sm"><span class="font-semibold text-gray-700">خلاصه مذاکره:</span> <span class="text-gray-600">{{ $sale->main_negotiation ?? '-' }}</span></div>
                        <div class="text-sm"><span class="font-semibold text-gray-700">تاریخ مذاکره اولیه:</span> 
                            <span class="text-gray-600">
                                {{ $sale->negotiation_date 
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') 
                                    : '-' }}
                            </span>
                        </div>
                        <div class="text-sm"><span class="font-semibold text-gray-700">تاریخ پیگیری بعدی:</span>
                            <span class="text-gray-600">
                                @php
                                    $latestFollowupDate = $sale->followups ? $sale->followups->max('next_followup_date') : null;
                                @endphp
                                {{ $latestFollowupDate 
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($latestFollowupDate)->format('Y/m/d') 
                                    : ($sale->next_negotiation_date 
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') 
                                        : '-') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>محصولات</span>
                </h2>
            </div>
            
            <div class="p-3 sm:p-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">#</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">محصول</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">نوع حجم</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">مقدار</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">قیمت واحد</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">جمع</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($sale->products as $i => $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-700">{{ $i+1 }}</td>
                                <td class="px-3 py-2 text-gray-700 font-medium">{{ $p->product->name }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $p->volume_type == 'estimated_volume' ? 'برآوردی' : 'اعلامی مشتری' }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $p->volume ?? '-' }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $p->unit_price ? number_format($p->unit_price) : '-' }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ number_format(($p->volume ?? 0)*($p->unit_price ?? 0)) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                            <tr>
                                <td colspan="5" class="px-3 py-2 text-right font-bold text-gray-800">جمع کل</td>
                                <td class="px-3 py-2 font-bold text-gray-800">{{ number_format($sale->products->sum(fn($p)=>($p->volume ?? 0)*($p->unit_price ?? 0))) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Follow-ups -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>تاریخچه پیگیری‌ها</span>
                </h2>
            </div>
            
            <div class="p-3 sm:p-4">
                @forelse($sale->followups as $f)
                    <div class="border border-gray-200 rounded-lg p-3 mb-2.5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-semibold text-gray-800">
                                {{ $f->user ? $f->user->name : 'کاربر نامشخص' }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-700 mb-2">{{ $f->followup_text }}</div>
                        @if($f->next_followup_date)
                            <div class="text-xs text-blue-600 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                پیگیری بعدی: {{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">هیچ پیگیری‌ای ثبت نشده است.</p>
                @endforelse
            </div>
        </div>

        <!-- Status -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>وضعیت</span>
                </h2>
            </div>
            
            <div class="p-3 sm:p-4">
                @php
                    $results = [
                        'sold' => ['label' => 'فروش موفق', 'cls' => 'bg-green-100 text-green-700'],
                        'lost' => ['label' => 'از دست رفته', 'cls' => 'bg-red-100 text-red-700']
                    ];
                    $status = $results[$sale->final_result] ?? ['label' => 'در حال پیگیری', 'cls' => 'bg-blue-100 text-blue-700'];
                @endphp
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium {{ $status['cls'] }}">
                    {{ $status['label'] }}
                </span>
            </div>
        </div>

        <!-- Navigation -->
        <div class="flex items-center justify-center">
            <div class="flex items-center gap-2">
                @if($prevId)
                    <a href="{{ route('sales.show', ['sale' => $prevId, 'final_result' => $finalResult]) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-sm transition-colors">
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        قبلی
                    </a>
                @else
                    <button class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-400 text-sm cursor-not-allowed" disabled>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        قبلی
                    </button>
                @endif

                @if($nextId)
                    <a href="{{ route('sales.show', ['sale' => $nextId, 'final_result' => $finalResult]) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-sm transition-colors">
                        بعدی
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                @else
                    <button class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-400 text-sm cursor-not-allowed" disabled>
                        بعدی
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

@endcomponent
