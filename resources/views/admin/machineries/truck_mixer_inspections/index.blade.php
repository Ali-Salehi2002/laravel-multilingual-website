@component('admin.layouts.content', ['title' => 'چک لیست بازرسی تراک میکسر', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'بازرسی تراک میکسر']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">چک لیست بازرسی تراک میکسر</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">مدیریت بازرسی‌های تراک میکسر</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('truck-mixer-inspections.create') }}" 
                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">افزودن بازرسی</span>
                        <span class="sm:hidden">افزودن</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <form method="GET" action="{{ route('truck-mixer-inspections.index') }}" class="px-2 py-2 sm:px-4 sm:py-3">
                <div class="flex gap-1.5 sm:gap-2">
                    <input type="text" 
                           name="search" 
                           class="flex-1 px-2 py-1.5 sm:px-4 sm:py-2 border border-gray-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="جستجو..."
                           value="{{ $search ?? '' }}">
                    <button type="submit" class="inline-flex items-center justify-center px-2 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium">
                        <svg class="w-4 h-4 sm:w-4 sm:h-4 sm:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="hidden sm:inline text-xs sm:text-sm">جستجو</span>
                    </button>
                    @if($search)
                        <a href="{{ route('truck-mixer-inspections.index') }}" 
                           class="inline-flex items-center justify-center px-2 py-1.5 sm:px-4 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors"
                           title="پاک کردن جستجو">
                            <svg class="w-4 h-4 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 rounded-t-lg">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست بازرسی‌ها</span>
                </h2>
            </div>
            
            @if($inspections->isEmpty())
                <div class="px-4 py-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <p class="mt-3 text-gray-500 text-sm">هیچ بازرسی‌ای یافت نشد</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ردیف</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ماشین آلات</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نام شرکت</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محل بازدید</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ بازدید</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موارد تایید شده</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ثبت کننده</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($inspections as $index => $inspection)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-3 py-4 text-sm text-gray-900">{{ $inspections->firstItem() + $index }}</td>
                                    <td class="px-3 py-4 text-sm text-gray-900">
                                        @if($inspection->machinery)
                                            <div class="font-medium">{{ $inspection->machinery->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $inspection->machinery->plate }}</div>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-4 text-sm font-medium text-gray-900">{{ $inspection->company_name }}</td>
                                    <td class="px-3 py-4 text-sm text-gray-700">{{ $inspection->inspection_location }}</td>
                                    <td class="px-3 py-4 text-sm text-gray-700" dir="ltr">
                                        {{ \Morilog\Jalali\Jalalian::fromCarbon($inspection->inspection_date)->format('Y/m/d') }}
                                    </td>
                                    <td class="px-3 py-4 text-sm">
                                        @php
                                            $checkedCount = $inspection->inspectionItems->where('is_checked', true)->count();
                                            $totalCount = $inspection->inspectionItems->count();
                                            $percentage = $totalCount > 0 ? ($checkedCount / $totalCount) * 100 : 0;
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            <span class="text-gray-900 font-medium">{{ $checkedCount }}/{{ $totalCount }}</span>
                                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-700">{{ $inspection->user->name ?? 'نامشخص' }}</td>
                                    <td class="px-3 py-4 text-sm">
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('truck-mixer-inspections.show', $inspection->id) }}" 
                                               class="inline-flex items-center px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors text-xs"
                                               title="مشاهده">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('truck-mixer-inspections.edit', $inspection->id) }}" 
                                               class="inline-flex items-center px-2 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded transition-colors text-xs"
                                               title="ویرایش">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('truck-mixer-inspections.destroy', $inspection->id) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('آیا از حذف این بازرسی اطمینان دارید؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition-colors text-xs"
                                                        title="حذف">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($inspections->hasPages())
                    <div class="px-3 py-3 sm:px-4 sm:py-4 border-t border-gray-200">
                        {{ $inspections->appends(['search' => $search])->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@endcomponent

