@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'فروش بتن', 'url' => route('daily-concrete-sales.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-4xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-orange-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش فروش بتن</h1>
            </div>
            <a href="{{ route('daily-concrete-sales.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <!-- Edit Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-orange-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>فرم ویرایش فروش</span>
                </h2>
            </div>

            <form action="{{ route('daily-concrete-sales.update', $sale->id) }}" method="POST" class="p-3 sm:p-4">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <!-- Date Picker -->
                    <div>
                        <label for="report_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            تاریخ گزارش
                        </label>
                        <input type="text"
                               name="report_date"
                               id="report_date"
                               data-jdp
                               data-jdp-min-date="1404/07/01"
                               value="{{ old('report_date', \Morilog\Jalali\Jalalian::fromCarbon(
                                   $sale->dailyReport && $sale->dailyReport->report_date instanceof \Carbon\Carbon
                                       ? $sale->dailyReport->report_date
                                       : \Carbon\Carbon::parse($sale->dailyReport->report_date ?? now())
                               )->format('Y/m/d')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50 hover:bg-white text-sm"
                               required>
                    </div>

                    <!-- Customer Picker -->
                    <div>
                        <label for="customer_id" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            مشتری
                        </label>
                        <div class="flex gap-1.5">
                            <input type="hidden" name="customer_id" id="customer_id" value="{{ $sale->customer_id }}" required>
                            <button type="button" 
                                    class="flex-shrink-0 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-150" 
                                    onclick="openCustomerPicker()">
                                <svg class="w-3.5 h-3.5 inline-block sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span class="hidden sm:inline">انتخاب مشتری</span>
                                <span class="sm:hidden">انتخاب</span>
                            </button>
                            <input type="text" 
                                   id="customer_name_display" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-xs sm:text-sm" 
                                   value="{{ $sale->customer->company_name ?? '' }}" 
                                   placeholder="نام مشتری" 
                                   readonly>
                        </div>
                    </div>

                    <!-- Product (Hidden) -->
                    <input type="hidden" name="product" value="بتن">

                    <!-- Sale Volume -->
                    <div>
                        <label for="sale" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            حجم
                        </label>
                        <input type="number" 
                               step="0.01" 
                               name="sale" 
                               id="sale"
                               value="{{ old('sale', $sale->sale) }}"
                               class="w-full px-3 py-2 text-center border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors bg-gray-50 hover:bg-white text-sm" 
                               placeholder="مثلاً 12.5"
                               required>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-between gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ذخیره تغییرات</span>
                    </button>
                    <a href="{{ route('daily-concrete-sales.index') }}" 
                       class="order-2 sm:order-2 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>لغو</span>
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
// Initialize Jalali datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr" });
}

// Customer picker popup
function openCustomerPicker() {
    window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
}

// Set customer from picker (called from popup window)
function setCustomer(id, companyName) {
    document.getElementById('customer_id').value = id;
    document.getElementById('customer_name_display').value = companyName;
}
</script>

@endcomponent
