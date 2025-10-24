@component('admin.layouts.content')

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">کنترل مناقصه</h1>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $tender->title }}</p>
                    </div>
                </div>

                @php
                    $statusLabels = [
                        'approved' => 'تایید جهت براورد',
                        'participated' => 'اسناد ارسال شده',
                        'won' => 'برنده شده',
                        'lost' => 'برنده نشده',
                    ];

                    $statusColors = [
                        'approved' => 'bg-gray-100 text-gray-700',
                        'participated' => 'bg-blue-100 text-blue-700',
                        'won' => 'bg-green-100 text-green-700',
                        'lost' => 'bg-red-100 text-red-700',
                    ];

                    $statusText = $statusLabels[$tender->status] ?? 'نامشخص';
                    $statusColor = $statusColors[$tender->status] ?? 'bg-gray-100 text-gray-700';
                @endphp

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium {{ $statusColor }}">
                        {{ $statusText }}
                    </span>
                    <a href="{{ route('tenders.index', ['status' => $tender->status]) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        بازگشت
                    </a>
                </div>
            </div>
        </div>

        @can('tenders.controle')
            <!-- Control Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>فرم کنترل</span>
                    </h2>
                </div>

                <form action="{{ $controle && $controle->exists 
                                ? route('tender_controles.update', $controle->id) 
                                : route('tender_controles.store') }}" 
                      method="POST" 
                      novalidate 
                      class="p-3 sm:p-4">
                    @csrf
                    @if($controle && $controle->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">آیا اسناد ارسال شد؟</th>
                                    <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">توضیح</th>
                                    <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">آیا برنده شدیم؟</th>
                                    <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">توضیح</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- Documents sent -->
                                    <td class="px-3 py-4 text-center border border-gray-300">
                                        <div class="flex justify-center items-center gap-4">
                                            <label class="flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="documents_sent" value="1"
                                                    class="w-4 h-4 text-green-600 focus:ring-2 focus:ring-green-500"
                                                    @checked(old('documents_sent', $controle?->documents_sent) === 1)>
                                                <span class="text-2xl text-green-600 group-hover:scale-110 transition-transform">✔</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="documents_sent" value="0"
                                                    class="w-4 h-4 text-red-600 focus:ring-2 focus:ring-red-500"
                                                    @checked(old('documents_sent', $controle?->documents_sent) === 0)>
                                                <span class="text-2xl text-red-600 group-hover:scale-110 transition-transform">✖</span>
                                            </label>
                                        </div>
                                        @error('documents_sent')
                                            <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <!-- Documents explanation -->
                                    <td class="px-3 py-4 border border-gray-300">
                                        <textarea name="documents_explanation" rows="3"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm resize-none"
                                            placeholder="توضیح ارسال اسناد">{{ old('documents_explanation', $controle?->documents_explanation) }}</textarea>
                                    </td>

                                    <!-- Won -->
                                    <td class="px-3 py-4 text-center border border-gray-300">
                                        <div class="flex justify-center items-center gap-4">
                                            <label class="flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="won" value="1"
                                                    class="w-4 h-4 text-green-600 focus:ring-2 focus:ring-green-500"
                                                    @checked(old('won', $controle?->won) === 1)>
                                                <span class="text-2xl text-green-600 group-hover:scale-110 transition-transform">✔</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="won" value="0"
                                                    class="w-4 h-4 text-red-600 focus:ring-2 focus:ring-red-500"
                                                    @checked(old('won', $controle?->won) === 0)>
                                                <span class="text-2xl text-red-600 group-hover:scale-110 transition-transform">✖</span>
                                            </label>
                                        </div>
                                        @error('won')
                                            <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <!-- Won explanation -->
                                    <td class="px-3 py-4 border border-gray-300">
                                        <textarea name="won_explanation" rows="3"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm resize-none"
                                            placeholder="توضیح برنده شدن">{{ old('won_explanation', $controle?->won_explanation) }}</textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-3 border-t border-gray-200">
                        <a href="{{ route('tenders.show', $tender->id) }}" 
                           class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <span>انصراف</span>
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{ $controle && $controle->exists ? 'بروزرسانی' : 'ثبت' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        @endcan

    </div>
</div>

@endcomponent
