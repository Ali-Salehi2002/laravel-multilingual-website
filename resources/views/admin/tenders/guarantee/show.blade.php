@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index')],
    ['label' => 'ضمانت نامه']
]])

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-slate-100 py-4 px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-4 overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-slate-700 to-slate-800">
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-white">کنترل ضمانت نامه</h1>
                        <p class="text-xs text-slate-300 mt-0.5">{{ Str::limit($tender->title, 50) }}</p>
                    </div>
                </div>

                @php
                    $statusLabels = [
                        'approved' => 'تایید شده',
                        'participated' => 'شرکت کرده',
                        'won' => 'برنده',
                        'lost' => 'ناموفق',
                        'didnt_participate' => 'شرکت نکرده',
                    ];

                    $statusColors = [
                        'approved' => 'bg-amber-500',
                        'participated' => 'bg-blue-500',
                        'won' => 'bg-emerald-500',
                        'lost' => 'bg-rose-500',
                        'didnt_participate' => 'bg-gray-500',
                    ];

                    $statusText = $statusLabels[$tender->status] ?? 'نامشخص';
                    $statusColor = $statusColors[$tender->status] ?? 'bg-gray-500';
                @endphp

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-white {{ $statusColor }}">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                        {{ $statusText }}
                    </span>
                    <a href="{{ route('tenders.index', ['status' => $tender->status]) }}" 
                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all text-xs font-medium backdrop-blur-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        بازگشت
                    </a>
                </div>
            </div>
        </div>

        @can('Management-of-guarantees')
            <!-- Main Guarantee Control Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50 px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-6 bg-slate-700 rounded-full"></div>
                        <h2 class="text-sm font-bold text-slate-800">اطلاعات ضمانت نامه</h2>
                        <span class="text-xs text-slate-500 font-normal">/ تکمیل فرم ضمانت نامه</span>
                    </div>
                </div>

                <form action="{{ route('tender-guarantees.update', $tender->id) }}" 
                      method="POST" 
                      novalidate 
                      class="p-4">
                    @csrf
                    @method('PUT')

                    <!-- Professional Compact Design -->
                    <div class="bg-white rounded-lg border border-gray-300 overflow-hidden shadow-sm mb-4">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-l from-slate-700 to-slate-800">
                                    <th class="px-5 py-3.5 text-sm font-semibold text-white text-center w-2/5">وضعیت ضمانت نامه</th>
                                    <th class="px-5 py-3.5 text-sm font-semibold text-white text-right w-3/5">توضیحات تکمیلی</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <!-- Guarantee Status Row -->
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-6">
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="guarantee_letter" value="1" 
                                                    class="w-4 h-4 text-green-600 border-gray-300 focus:ring-2 focus:ring-green-500"
                                                    {{ (string)old('guarantee_letter', $tender->guarantee_letter) === '1' ? 'checked' : '' }}
                                                    required>
                                                <span class="text-sm text-gray-700 group-hover:text-green-700 font-medium">گرفته شد</span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="guarantee_letter" value="0" 
                                                    class="w-4 h-4 text-red-600 border-gray-300 focus:ring-2 focus:ring-red-500"
                                                    {{ (string)old('guarantee_letter', $tender->guarantee_letter) === '0' || old('guarantee_letter', $tender->guarantee_letter) === null ? 'checked' : '' }}
                                                    required>
                                                <span class="text-sm text-gray-700 group-hover:text-red-700 font-medium">گرفته نشد</span>
                                            </label>
                                        </div>
                                        @error('guarantee_letter')
                                            <p class="text-red-600 text-xs mt-1.5 text-center">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="px-5 py-4">
                                        <textarea name="guarantee_letter_comment" rows="2"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none transition-shadow"
                                            placeholder="توضیحات مربوط به ضمانت نامه، مبلغ، تاریخ انقضا و سایر جزئیات...">{{ old('guarantee_letter_comment', $tender->guarantee_letter_comment) }}</textarea>
                                        @error('guarantee_letter_comment')
                                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="text-xs text-slate-500 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            آخرین بروزرسانی: {{ $tender->updated_at ? $tender->updated_at->diffForHumans() : 'جدید' }}
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('tenders.show', $tender->id) }}" 
                               class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all font-medium text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                انصراف
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center gap-1.5 px-6 py-2.5 bg-gradient-to-r from-slate-700 to-slate-800 hover:from-slate-800 hover:to-slate-900 text-white rounded-lg transition-all font-semibold text-sm shadow-lg shadow-slate-500/30 hover:shadow-xl">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ $tender->guarantee_letter !== null ? 'بروزرسانی' : 'ثبت اطلاعات' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endcan

    </div>
</div>

@endcomponent

