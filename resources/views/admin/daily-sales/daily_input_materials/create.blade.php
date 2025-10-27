@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'مواد و مصالح ورودی', 'url' => route('daily-input-materials.index')],
    ['label' => 'ثبت']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">افزودن مواد و مصالح ورودی</h1>
            </div>
            <a href="{{ route('daily-input-materials.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <span>لیست گزارش‌ها</span>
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

        <form action="{{ route('daily-input-materials.store') }}" method="POST">
            @csrf

            <!-- Date Picker -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 sm:p-4 mb-3">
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

            <!-- Materials Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <!-- Card Header -->
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>مواد و مصالح ورودی</span>
                    </h2>
                    <button type="button" id="addMaterialRow" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ردیف جدید</span>
                        <span class="sm:hidden">جدید</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="materialsTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">تامین‌کننده</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">واحد</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">سرویس</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">نخل تقی</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">شیرینو</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">جمع</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-2 sm:px-3 py-2">
                                    <select name="materials[0][supplier_id]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required>
                                        <option value="">انتخاب کنید</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="text" name="materials[0][unit]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required>
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="text" name="materials[0][service_1]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="materials[0][nakhl_taqi_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="materials[0][shirino_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="materials[0][total_1]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly>
                                </td>
                                <td class="px-2 sm:px-3 py-2 text-center">
                                    <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Compressor Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <!-- Card Header -->
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                        <span>کارکرد کمپرسور و تانکر</span>
                    </h2>
                    <button type="button" id="addCompressorRow" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ردیف جدید</span>
                        <span class="sm:hidden">جدید</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="compressorTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">شرح</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">سرویس</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">مقدار</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">نخل تقی</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">شیرینو</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">جمع</th>
                                <th class="px-2 sm:px-3 py-2 text-center text-xs font-bold text-gray-700">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="text" name="compressor[0][compressor_tanker]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="compressor[0][service_2]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="compressor[0][quantity]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="compressor[0][nakhl_taqi_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="compressor[0][shirino_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
                                </td>
                                <td class="px-2 sm:px-3 py-2">
                                    <input type="number" name="compressor[0][total_2]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly>
                                </td>
                                <td class="px-2 sm:px-3 py-2 text-center">
                                    <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row justify-between gap-2 mt-4">
                <button type="submit" 
                        class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>ثبت اطلاعات</span>
                </button>
                <a href="{{ route('daily-input-materials.index') }}" 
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

<script>
let materialIndex = 1;
let compressorIndex = 1;

// Supplier options HTML for dynamic rows
const supplierOptionsHTML = `
    <option value="">انتخاب کنید</option>
    @foreach($suppliers as $supplier)
        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
    @endforeach
`;

// Add material row
document.getElementById('addMaterialRow').addEventListener('click', () => {
    const tbody = document.querySelector('#materialsTable tbody');
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-gray-50 animate-slideIn';
    tr.innerHTML = `
        <td class="px-2 sm:px-3 py-2">
            <select name="materials[${materialIndex}][supplier_id]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required>
                ${supplierOptionsHTML}
            </select>
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="text" name="materials[${materialIndex}][unit]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required>
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="text" name="materials[${materialIndex}][service_1]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="materials[${materialIndex}][nakhl_taqi_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="materials[${materialIndex}][shirino_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="materials[${materialIndex}][total_1]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly>
        </td>
        <td class="px-2 sm:px-3 py-2 text-center">
            <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    materialIndex++;
});

// Add compressor row
document.getElementById('addCompressorRow').addEventListener('click', () => {
    const tbody = document.querySelector('#compressorTable tbody');
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-gray-50 animate-slideIn';
    tr.innerHTML = `
        <td class="px-2 sm:px-3 py-2">
            <input type="text" name="compressor[${compressorIndex}][compressor_tanker]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="compressor[${compressorIndex}][service_2]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="compressor[${compressorIndex}][quantity]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="compressor[${compressorIndex}][nakhl_taqi_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="compressor[${compressorIndex}][shirino_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01">
        </td>
        <td class="px-2 sm:px-3 py-2">
            <input type="number" name="compressor[${compressorIndex}][total_2]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly>
        </td>
        <td class="px-2 sm:px-3 py-2 text-center">
            <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    compressorIndex++;
});

// Remove row
document.addEventListener('click', e => {
    if (e.target.closest('.removeRow')) {
        const row = e.target.closest('tr');
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        setTimeout(() => row.remove(), 200);
    }
});

// Auto-sum materials & compressors
document.addEventListener('input', e => {
    if (e.target.classList.contains('calc-material')) {
        const row = e.target.closest('tr');
        const n = parseFloat(row.querySelector('[name*="nakhl_taqi_1"]').value) || 0;
        const s = parseFloat(row.querySelector('[name*="shirino_1"]').value) || 0;
        row.querySelector('[name*="total_1"]').value = (n + s).toFixed(2);
    }
    if (e.target.classList.contains('calc-compressor')) {
        const row = e.target.closest('tr');
        const n = parseFloat(row.querySelector('[name*="nakhl_taqi_2"]').value) || 0;
        const s = parseFloat(row.querySelector('[name*="shirino_2"]').value) || 0;
        row.querySelector('[name*="total_2"]').value = (n + s).toFixed(2);
    }
});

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
