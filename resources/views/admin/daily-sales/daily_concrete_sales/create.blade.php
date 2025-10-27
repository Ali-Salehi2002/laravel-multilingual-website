@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'فروش بتن', 'url' => route('daily-concrete-sales.index')],
    ['label' => 'ثبت فروش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">افزودن فروش بتن</h1>
            </div>
            <a href="{{ route('daily-concrete-sales.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <span>لیست فروش‌ها</span>
            </a>
        </div>

        <!-- Error Alerts -->
        @if ($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-xl shadow-sm mb-4 animate-pulse">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <ul class="text-sm list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Main Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 flex flex-col sm:flex-row justify-between items-center gap-2">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>فرم ثبت فروش</span>
                </h2>
                <button type="button" id="addRowBtn" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="hidden sm:inline">ردیف جدید</span>
                    <span class="sm:hidden">جدید</span>
                </button>
            </div>

            <form action="{{ route('daily-concrete-sales.store') }}" method="POST" class="p-3 sm:p-4">
                @csrf

                <!-- Date Picker -->
                <div class="mb-4">
                    <label for="report_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        تاریخ گزارش
                    </label>
                    <input type="text" 
                           class="w-full sm:w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50 hover:bg-white text-sm"
                           data-jdp data-jdp-min-date="1404/07/01"
                           name="report_date" required id="report_date"
                           value="{{ old('report_date', \Morilog\Jalali\Jalalian::now()->format('Y/m/d')) }}">
                </div>

                <!-- Sales Cards/Table -->
                <div class="space-y-2.5" id="salesContainer">
                    <!-- Initial Row -->
                    <div class="sales-row bg-gray-50 border border-gray-200 rounded-lg p-2.5 sm:p-3 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-150">
                        <input type="hidden" name="sales[0][customer_id]" id="customer_id_0" required>
                        <input type="hidden" name="sales[0][product]" value="بتن">
                        
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
                            <!-- Customer Selection -->
                            <div class="lg:col-span-6">
                                <label class="block text-xs font-semibold text-gray-600 mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    مشتری
                                </label>
                                <div class="flex gap-1.5">
                                    <button type="button" 
                                            class="flex-shrink-0 px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors duration-150 text-xs font-medium"
                                            onclick="openCustomerPicker(0)">
                                        <svg class="w-3.5 h-3.5 inline-block sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                        <span class="hidden sm:inline">انتخاب</span>
                                    </button>
                                    <input type="text" id="customer_name_display_0" 
                                           class="flex-1 px-2.5 py-1.5 border border-gray-300 rounded text-xs sm:text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                           placeholder="نام مشتری" readonly>
                                </div>
                            </div>

                            <!-- Volume Input -->
                            <div class="lg:col-span-4">
                                <label class="block text-xs font-semibold text-gray-600 mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                    </svg>
                                    حجم
                                </label>
                                <input type="number" step="0.01" 
                                       name="sales[0][sale]" 
                                       class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-center focus:ring-2 focus:ring-green-500 focus:border-transparent text-xs sm:text-sm" 
                                       placeholder="12.5" required>
                            </div>

                            <!-- Delete Button -->
                            <div class="lg:col-span-2">
                                <button type="button" 
                                        class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded transition-colors duration-150 text-xs font-medium border border-red-200 hover:border-red-300"
                                        onclick="removeRow(this)">
                                    <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <span class="hidden sm:inline mr-1">حذف</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-between gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ثبت اطلاعات</span>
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

{{-- JS for dynamic rows --}}
<script>
    let rowIndex = 1;
    let currentRowIndex = null;

    // Add new row
    document.getElementById('addRowBtn').addEventListener('click', () => {
        const container = document.getElementById('salesContainer');
        const div = document.createElement('div');
        div.className = 'sales-row bg-gray-50 border border-gray-200 rounded-lg p-2.5 sm:p-3 hover:bg-blue-50 hover:border-blue-300 transition-colors duration-150 animate-slideIn';
        div.innerHTML = `
            <input type="hidden" name="sales[${rowIndex}][customer_id]" id="customer_id_${rowIndex}" required>
            <input type="hidden" name="sales[${rowIndex}][product]" value="بتن">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
                <!-- Customer Selection -->
                <div class="lg:col-span-6">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 flex items-center gap-1">
                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        مشتری
                    </label>
                    <div class="flex gap-1.5">
                        <button type="button" 
                                class="flex-shrink-0 px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors duration-150 text-xs font-medium"
                                onclick="openCustomerPicker(${rowIndex})">
                            <svg class="w-3.5 h-3.5 inline-block sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span class="hidden sm:inline">انتخاب</span>
                        </button>
                        <input type="text" id="customer_name_display_${rowIndex}" 
                               class="flex-1 px-2.5 py-1.5 border border-gray-300 rounded text-xs sm:text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               placeholder="نام مشتری" readonly>
                    </div>
                </div>

                <!-- Volume Input -->
                <div class="lg:col-span-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 flex items-center gap-1">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                        </svg>
                        حجم
                    </label>
                    <input type="number" step="0.01" 
                           name="sales[${rowIndex}][sale]" 
                           class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-center focus:ring-2 focus:ring-green-500 focus:border-transparent text-xs sm:text-sm" 
                           placeholder="12.5" required>
                </div>

                <!-- Delete Button -->
                <div class="lg:col-span-2">
                    <button type="button" 
                            class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded transition-colors duration-150 text-xs font-medium border border-red-200 hover:border-red-300"
                            onclick="removeRow(this)">
                        <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span class="hidden sm:inline mr-1">حذف</span>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(div);
        rowIndex++;
        
        // Scroll to new row
        setTimeout(() => {
            div.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
    });

    // Remove row
    function removeRow(button) {
        const row = button.closest('.sales-row');
        if (row) {
            // Add fade out animation
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                row.remove();
            }, 200);
        }
    }

    // Open customer picker
    function openCustomerPicker(index) {
        currentRowIndex = index;
        window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    // Set customer from picker (called from popup window)
    function setCustomer(id, companyName) {
        if (currentRowIndex !== null) {
            document.getElementById('customer_id_' + currentRowIndex).value = id;
            document.getElementById('customer_name_display_' + currentRowIndex).value = companyName;
        }
    }

    // Initialize Jalali datepicker
    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "today" });
    }
</script>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slideIn {
        animation: slideIn 0.3s ease-out;
    }
</style>

@endcomponent
