@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'فروش', 'url' => route('sales.index')],
    ['label' => 'نهایی']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">نتیجه نهایی فرصت فروش</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">ثبت نتیجه نهایی</p>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>فرم نتیجه نهایی</span>
                </h2>
            </div>

            <form id="multiStepForm" action="{{ route('sales.final.update', $sale->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="p-3 sm:p-4 space-y-4">
                    <!-- نتیجه نهایی -->
                    <div>
                        <label for="final_result" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            نتیجه نهایی
                        </label>
                        <select name="final_result" id="final_result" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                            <option value="">انتخاب نتیجه...</option>
                            <option value="lost" {{ $sale->final_result === 'lost' ? 'selected' : '' }}>فرصت از دست رفته</option>
                            <option value="sold" {{ $sale->final_result === 'sold' ? 'selected' : '' }}>منجر به فروش</option>
                        </select>
                    </div>

                    <!-- دلیل -->
                    <div id="reason_field" class="{{ $sale->final_result === 'lost' ? '' : 'hidden' }}">
                        <label for="reason" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            دلیل
                        </label>
                        <select name="reason" id="reason" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                            <option value="">انتخاب دلیل...</option>
                            @foreach($reasons as $reason)
                                <option value="{{ $reason }}" {{ $sale->reason === $reason ? 'selected' : '' }}>
                                    {{ $reason }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="px-3 py-3 sm:px-4 sm:py-4 border-t border-gray-200 flex items-center justify-center gap-2">
                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ثبت نتیجه نهایی
                    </button>
                    <a href="{{ route('sales.index') }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        بازگشت
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    // Initialize Select2 with tagging
    $('#reason').select2({
        tags: true,
        placeholder: "انتخاب یا وارد کردن دلیل...",
        allowClear: true,
        width: '100%'
    });

    // Trigger Select2 for preselected value
    const selectedReason = $('#reason').val();
    if (selectedReason) {
        $('#reason').val(selectedReason).trigger('change');
    }

    // Show/hide reason field based on final result
    $('#final_result').on('change', function() {
        if ($(this).val() === 'lost') {
            $('#reason_field').removeClass('hidden');
        } else {
            $('#reason_field').addClass('hidden');
        }
    });
});
</script>

@endcomponent
