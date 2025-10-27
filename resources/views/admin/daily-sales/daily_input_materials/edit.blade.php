@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فروش روزانه', 'url' => route('daily-sales.section')],
    ['label' => 'مواد و مصالح ورودی', 'url' => route('daily-input-materials.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-orange-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش مواد و مصالح ورودی</h1>
            </div>
            <a href="{{ route('daily-input-materials.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span>بازگشت به لیست</span>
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

        <form action="{{ route('daily-input-materials.update', $dailyReport->id) }}" method="POST">
            @csrf
            @method('PUT')

            @php
                // prepare old-vs-existing arrays & counts for JS
                $oldMaterials = old('materials', null);
                $oldCompressor = old('compressor', null);

                if ($oldMaterials !== null) {
                    $materialsList = $oldMaterials;
                    $materialsCount = count($oldMaterials);
                } else {
                    $materialsList = $materials ?? collect([]);
                    $materialsCount = is_countable($materialsList) ? count($materialsList) : $materialsList->count();
                }

                if ($oldCompressor !== null) {
                    $compressorList = $oldCompressor;
                    $compressorCount = count($oldCompressor);
                } else {
                    $compressorList = $compressors ?? collect([]);
                    $compressorCount = is_countable($compressorList) ? count($compressorList) : $compressorList->count();
                }
            @endphp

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
                       value="{{ old('report_date', \Morilog\Jalali\Jalalian::fromDateTime($dailyReport->report_date)->format('Y/m/d')) }}">
            </div>

            {{-- container for deleted ids --}}
            <div id="deletedInputsContainer"></div>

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
                            {{-- Render rows: prefer old() values, otherwise DB models --}}
                            @if(is_array($materialsList) || $materialsList instanceof \Illuminate\Support\Collection)
                                @foreach($materialsList as $i => $mat)
                                    @php
                                        // When from DB model, fields are properties; when from old input, it's array
                                        $isOld = $oldMaterials !== null;
                                        $id = $isOld ? ($mat['id'] ?? null) : ($mat->id ?? null);
                                        $supplier_id = $isOld ? ($mat['supplier_id'] ?? '') : ($mat->supplier_id ?? '');
                                        $unit = $isOld ? ($mat['unit'] ?? '') : ($mat->unit ?? '');
                                        $service_1 = $isOld ? ($mat['service_1'] ?? '') : ($mat->service_1 ?? '');
                                        $nakhl_taqi_1 = $isOld ? ($mat['nakhl_taqi_1'] ?? '') : ($mat->nakhl_taqi_1 ?? '');
                                        $shirino_1 = $isOld ? ($mat['shirino_1'] ?? '') : ($mat->shirino_1 ?? '');
                                        $total_1 = (float)($nakhl_taqi_1 ?? 0) + (float)($shirino_1 ?? 0);
                                    @endphp
                                    <tr data-existing-id="{{ $id ?? '' }}" class="hover:bg-gray-50">
                                        @if($id)
                                            <input type="hidden" name="materials[{{ $i }}][id]" value="{{ $id }}">
                                        @endif
                                        <td class="px-2 sm:px-3 py-2">
                                            <select name="materials[{{ $i }}][supplier_id]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required>
                                                <option value="">انتخاب کنید</option>
                                                @foreach($suppliers as $supplier)
                                                    <option value="{{ $supplier->id }}"
                                                        {{ (string)old("materials.$i.supplier_id", $supplier_id) === (string)$supplier->id ? 'selected' : '' }}>
                                                        {{ $supplier->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="text" name="materials[{{ $i }}][unit]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" required value="{{ old("materials.$i.unit", $unit) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="text" name="materials[{{ $i }}][service_1]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" value="{{ old("materials.$i.service_1", $service_1) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="materials[{{ $i }}][nakhl_taqi_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("materials.$i.nakhl_taqi_1", $nakhl_taqi_1) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="materials[{{ $i }}][shirino_1]" class="calc-material w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("materials.$i.shirino_1", $shirino_1) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="materials[{{ $i }}][total_1]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly value="{{ number_format($total_1, 2, '.', '') }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2 text-center">
                                            <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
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
                            @if(is_array($compressorList) || $compressorList instanceof \Illuminate\Support\Collection)
                                @foreach($compressorList as $i => $cmp)
                                    @php
                                        $isOldCmp = $oldCompressor !== null;
                                        $cid = $isOldCmp ? ($cmp['id'] ?? null) : ($cmp->id ?? null);
                                        $compressor_tanker = $isOldCmp ? ($cmp['compressor_tanker'] ?? '') : ($cmp->compressor_tanker ?? '');
                                        $service_2 = $isOldCmp ? ($cmp['service_2'] ?? '') : ($cmp->service_2 ?? '');
                                        $quantity = $isOldCmp ? ($cmp['quantity'] ?? '') : ($cmp->quantity ?? '');
                                        $nakhl_taqi_2 = $isOldCmp ? ($cmp['nakhl_taqi_2'] ?? '') : ($cmp->nakhl_taqi_2 ?? '');
                                        $shirino_2 = $isOldCmp ? ($cmp['shirino_2'] ?? '') : ($cmp->shirino_2 ?? '');
                                        $total_2 = (float)($nakhl_taqi_2 ?? 0) + (float)($shirino_2 ?? 0);
                                    @endphp
                                    <tr data-existing-id="{{ $cid ?? '' }}" class="hover:bg-gray-50">
                                        @if($cid)
                                            <input type="hidden" name="compressor[{{ $i }}][id]" value="{{ $cid }}">
                                        @endif
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="text" name="compressor[{{ $i }}][compressor_tanker]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" value="{{ old("compressor.$i.compressor_tanker", $compressor_tanker) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="compressor[{{ $i }}][service_2]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("compressor.$i.service_2", $service_2) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="compressor[{{ $i }}][quantity]" class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("compressor.$i.quantity", $quantity) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="compressor[{{ $i }}][nakhl_taqi_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("compressor.$i.nakhl_taqi_2", $nakhl_taqi_2) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="compressor[{{ $i }}][shirino_2]" class="calc-compressor w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm focus:ring-2 focus:ring-blue-500" step="0.01" value="{{ old("compressor.$i.shirino_2", $shirino_2) }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2">
                                            <input type="number" name="compressor[{{ $i }}][total_2]" class="total-field w-full px-2 py-1.5 border border-gray-300 rounded text-center text-xs sm:text-sm bg-gray-100" readonly value="{{ number_format($total_2, 2, '.', '') }}">
                                        </td>
                                        <td class="px-2 sm:px-3 py-2 text-center">
                                            <button type="button" class="removeRow px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded text-xs font-medium border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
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
                    <span>ذخیره تغییرات</span>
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
    // initialize indices based on server-side counts
    let materialIndex = {{ $materialsCount }};
    let compressorIndex = {{ $compressorCount }};

    // utility to build supplier options (server-rendered)
    const supplierOptionsHTML = `
        <option value="">انتخاب کنید</option>
        @foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach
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

    // Remove row (and if existing, record deleted id)
    document.addEventListener('click', e => {
        if (e.target.closest('.removeRow')) {
            const tr = e.target.closest('tr');
            const existingId = tr.dataset.existingId;
            if (existingId && existingId !== '') {
                // Determine whether it's a material or compressor by searching for input names
                if (tr.querySelector('[name^="materials"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'materials_deleted[]';
                    input.value = existingId;
                    document.getElementById('deletedInputsContainer').appendChild(input);
                } else if (tr.querySelector('[name^="compressor"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'compressor_deleted[]';
                    input.value = existingId;
                    document.getElementById('deletedInputsContainer').appendChild(input);
                }
            }
            tr.style.opacity = '0';
            tr.style.transform = 'translateX(-20px)';
            setTimeout(() => tr.remove(), 200);
        }
    });

    // Auto-sum materials & compressors
    document.addEventListener('input', e => {
        if (e.target.classList.contains('calc-material')) {
            const row = e.target.closest('tr');
            const nEl = row.querySelector('[name*="nakhl_taqi_1"]');
            const sEl = row.querySelector('[name*="shirino_1"]');
            const n = parseFloat(nEl?.value) || 0;
            const s = parseFloat(sEl?.value) || 0;
            const totalEl = row.querySelector('[name*="total_1"]');
            if (totalEl) totalEl.value = (n + s).toFixed(2);
        }
        if (e.target.classList.contains('calc-compressor')) {
            const row = e.target.closest('tr');
            const nEl = row.querySelector('[name*="nakhl_taqi_2"]');
            const sEl = row.querySelector('[name*="shirino_2"]');
            const n = parseFloat(nEl?.value) || 0;
            const s = parseFloat(sEl?.value) || 0;
            const totalEl = row.querySelector('[name*="total_2"]');
            if (totalEl) totalEl.value = (n + s).toFixed(2);
        }
    });

    // datepicker init (preserve the same behavior as create)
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
