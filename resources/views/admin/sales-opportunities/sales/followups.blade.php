@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'فروش', 'url' => route('sales.index')],
    ['label' => 'پیگیری ها']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">افزودن پیگیری</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">
                            پیگیری #{{ $sale->followUps->count() + 1 }} برای فرصت فروش #{{ $sale->id }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('sales.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        ایجاد فرصت فروش
                    </a>
                    <a href="{{ route('sales.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        لیست فرصت فروش
                    </a>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2.5 rounded-lg mb-3">
                <ul class="mb-0 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div> 
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>فرم پیگیری</span>
                </h2>
            </div>

            <form action="{{ route('followups.store', $sale->id) }}" method="POST">
                @csrf
                <div class="p-3 sm:p-4 space-y-4">

                    <div>
                        <label for="followup_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            تاریخ پیگیری
                        </label>
                        <input data-jdp
                                data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                data-jdp-max-date="today"
                                name="followup_date" id="followup_date" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm" 
                                value="{{ old('followup_date') }}">
                        @error('followup_date') 
                            <small class="text-red-600 text-xs mt-1 block">{{ $message }}</small> 
                        @enderror
                    </div>

                    <div>
                        <label for="next_followup_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            تاریخ پیگیری بعدی
                        </label>
                        <input data-jdp
                               data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                               name="next_followup_date" id="next_followup_date" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm" 
                               value="{{ old('next_followup_date') }}">
                        @error('next_followup_date') 
                            <small class="text-red-600 text-xs mt-1 block">{{ $message }}</small> 
                        @enderror
                    </div>

                    <div>
                        <label for="followup_text" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            یادداشت پیگیری
                        </label>
                        <textarea name="followup_text" id="followup_text" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm" 
                                  rows="5">{{ old('followup_text') }}</textarea>
                        @error('followup_text') 
                            <small class="text-red-600 text-xs mt-1 block">{{ $message }}</small> 
                        @enderror
                    </div>

                </div>

                <div class="px-3 py-3 sm:px-4 sm:py-4 border-t border-gray-200 flex items-center justify-between gap-2">
                    <a href="{{ route('sales.show', $sale->id) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        بازگشت
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ذخیره پیگیری
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    jalaliDatepicker.startWatch({
        minDate: "attr",
        maxDate: "attr",
    });
</script>
@endcomponent
