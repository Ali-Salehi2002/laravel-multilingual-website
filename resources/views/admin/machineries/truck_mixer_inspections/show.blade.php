@component('admin.layouts.content', ['title' => 'جزئیات بازرسی تراک میکسر', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'بازرسی تراک میکسر', 'url' => route('truck-mixer-inspections.index')],
    ['label' => 'جزئیات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">جزئیات بازرسی تراک میکسر</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">{{ $truckMixerInspection->company_name }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('truck-mixer-inspections.edit', $truckMixerInspection->id) }}" 
                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="hidden sm:inline">ویرایش</span>
                    </a>
                    
                    <a href="{{ route('truck-mixer-inspections.index') }}" 
                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>بازگشت</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 p-4">
            <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                اطلاعات پایه
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1">ماشین آلات</p>
                    @if($truckMixerInspection->machinery)
                        <p class="text-sm font-medium text-gray-900">{{ $truckMixerInspection->machinery->name }}</p>
                        <p class="text-xs text-gray-500">{{ $truckMixerInspection->machinery->plate }}</p>
                    @else
                        <p class="text-sm text-gray-400">نامشخص</p>
                    @endif
                </div>
                
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1">نام شرکت</p>
                    <p class="text-sm font-medium text-gray-900">{{ $truckMixerInspection->company_name }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1">محل بازدید</p>
                    <p class="text-sm font-medium text-gray-900">{{ $truckMixerInspection->inspection_location }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1">تاریخ بازدید</p>
                    <p class="text-sm font-medium text-gray-900" dir="ltr">
                        {{ \Morilog\Jalali\Jalalian::fromCarbon($truckMixerInspection->inspection_date)->format('Y/m/d') }}
                    </p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500 mb-1">ثبت کننده</p>
                    <p class="text-sm font-medium text-gray-900">{{ $truckMixerInspection->user->name ?? 'نامشخص' }}</p>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        @php
            $checkedCount = $truckMixerInspection->inspectionItems->where('is_checked', true)->count();
            $totalCount = $truckMixerInspection->inspectionItems->count();
            $percentage = $totalCount > 0 ? round(($checkedCount / $totalCount) * 100, 1) : 0;
        @endphp
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">کل موارد</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="bg-green-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">تایید شده</p>
                        <p class="text-2xl font-bold text-green-600">{{ $checkedCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="bg-yellow-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">درصد تکمیل</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $percentage }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklist Items -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                موارد بازرسی
            </h2>
            
            <div class="space-y-3">
                @foreach($truckMixerInspection->inspectionItems->sortBy('item_number') as $item)
                    <div class="border rounded-lg p-3 {{ $item->is_checked ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5">
                                @if($item->is_checked)
                                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12z" clip-rule="evenodd"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium {{ $item->is_checked ? 'text-green-900' : 'text-gray-700' }}">
                                    {{ $item->item_number }}. {{ $item->item_title }}
                                </p>
                                @if($item->description)
                                    <div class="mt-2 bg-white rounded-lg p-2 border border-gray-200">
                                        <p class="text-xs text-gray-600 font-medium mb-1">توضیحات:</p>
                                        <p class="text-xs text-gray-700">{{ $item->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Timestamp Info -->
        <div class="mt-3 bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span>ثبت شده: {{ \Morilog\Jalali\Jalalian::fromCarbon($truckMixerInspection->created_at)->format('Y/m/d H:i') }}</span>
                <span>آخرین ویرایش: {{ \Morilog\Jalali\Jalalian::fromCarbon($truckMixerInspection->updated_at)->format('Y/m/d H:i') }}</span>
            </div>
        </div>

       
    </div>
</div>

<style>
@media print {
    .no-print, nav, aside, button {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
    
    .bg-gray-50 {
        background: white !important;
    }
}
</style>

@endcomponent

