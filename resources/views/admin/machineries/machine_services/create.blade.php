@component('admin.layouts.content', ['title' => 'ثبت سرویس جدید', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'سرویس‌ها', 'url' => route('machine-services.index')],
    ['label' => 'ثبت سرویس']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-teal-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ثبت سرویس جدید</h1>
            </div>
            <a href="{{ route('machine-services.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>لیست سرویس‌ها</span>
            </a>
        </div>

        <!-- Errors -->
        @if($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-xl shadow-sm mb-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="text-sm">
                        <ul class="list-disc mr-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-teal-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>فرم ثبت سرویس</span>
                </h2>
            </div>

            <form action="{{ route('machine-services.store') }}" method="POST" class="p-3 sm:p-4">
                @csrf

                {{-- --- Section 1: دستگاه و تاریخ‌ها --- --}}
                <div class="space-y-4">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            اطلاعات اولیه
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                            <div class="lg:col-span-2">
                                <label for="machinery_id" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    نام دستگاه <span class="text-red-500">*</span>
                                </label>
                                <select name="machinery_id" id="machinery_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors text-sm text-center" 
                                        required>
                                    <option value="">انتخاب دستگاه</option>
                                    @foreach($machineries as $machinery)
                                        <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                            {{ $machinery->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="previous_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    تاریخ قبلی
                                </label>
                                <input type="text" name="previous_date" id="previous_date" data-jdp
                                    value="{{ old('previous_date') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors text-sm text-center"
                                    placeholder="۱۴۰۰/۰۱/۰۱">
                            </div>

                            <div>
                                <label for="next_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    تاریخ بعدی <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="next_date" id="next_date" data-jdp
                                    value="{{ old('next_date') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors text-sm text-center"
                                    placeholder="۱۴۰۰/۰۱/۰۱">
                            </div>

                            <div>
                                <label for="previous_km" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    کیلومتر قبلی
                                </label>
                                <input type="number" name="previous_km" id="previous_km"
                                    value="{{ old('previous_km') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors text-sm text-center"
                                    placeholder="۰">
                            </div>

                            <div>
                                <label for="next_km" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    کیلومتر بعدی <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="next_km" id="next_km"
                                    value="{{ old('next_km') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-colors text-sm text-center"
                                    placeholder="۰" required>
                            </div>
                        </div>
                    </div>




                    {{-- --- Section 2: چک‌لیست سرویس --- --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            چک‌لیست سرویس و تعمیرات
                        </h3>
                        
                        @php
                            $items = [
                                'oil_filter_change' => 'تعویض فیلتر روغن',
                                'oil_change' => 'تعویض روغن',
                                'fuel_filter_inspect' => 'بازدید صافی سوخت',
                                'fuel_filter_change' => 'تعویض صافی سوخت',
                                'gearbox_oil_check' => 'بازدید سطح روغن گیربکس',
                                'gearbox_oil_change' => 'تعویض روغن گیربکس',
                                'diff_oil_check' => 'بازدید سطح روغن دیفرانسیل',
                                'diff_oil_change' => 'تعویض روغن دیفرانسیل',
                                'belt_check' => 'بازدید تسمه',
                                'belt_change' => 'تعویض تسمه',
                                'brake_oil_check' => 'بازدید سطح روغن ترمز',
                                'steering_oil_check' => 'بازدید سطح روغن فرمان',
                                'steering_oil_change' => 'تعویض روغن فرمان',
                                'water_level' => 'بررسی سطح آب',
                                'antifreeze' => 'ضد یخ',
                                'air_filter_change' => 'تعویض اتاق هواکش',
                                'engine_filter_change' => 'تعویض موتور هواکش',
                                'air_filter_inspect' => 'بازدید هواکش',
                                'grease' => 'گریس کاری',
                                'tire_pressure' => 'تنظیم باد تایرها',
                            ];
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                            @foreach($items as $key => $label)
                                <label for="{{ $key }}" class="flex items-center justify-between gap-2 p-2.5 border border-gray-200 rounded-lg hover:bg-white hover:border-teal-400 transition-colors cursor-pointer">
                                    <span class="text-xs sm:text-sm text-gray-700">{{ $label }}</span>
                                    <input class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500" 
                                           type="checkbox" 
                                           name="{{ $key }}" 
                                           id="{{ $key }}" 
                                           value="1"
                                           {{ old($key) ? 'checked' : '' }}>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ثبت سرویس</span>
                    </button>
                    <a href="{{ route('machine-services.index') }}" 
                       class="order-2 sm:order-2 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>انصراف</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}
</script>
{{-- ✅ Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const machinerySelect = document.getElementById('machinery_id');
    const prevDateInput = document.getElementById('previous_date');
    const prevKmInput = document.getElementById('previous_km');

    // Save original state so we can fully restore it later
    const original = {
        prevDateValue: prevDateInput.value || '',
        prevKmValue: prevKmInput.value || '',
        prevDateDataJdp: prevDateInput.hasAttribute('data-jdp') ? prevDateInput.getAttribute('data-jdp') : null,
        prevDateReadonly: prevDateInput.hasAttribute('readonly'),
        prevKmReadonly: prevKmInput.hasAttribute('readonly'),
        prevDateClasses: prevDateInput.className || '',
        prevKmClasses: prevKmInput.className || ''
    };

    async function fetchLastService(machineryId) {
        try {
            const res = await fetch(`/admin/machineries/${machineryId}/last-service`);
            if (!res.ok) return null;
            const json = await res.json();
            return json || null;
        } catch (err) {
            console.error('fetch last-service error', err);
            return null;
        }
    }

    function lockFieldsWithGregorian(dateValue, kmValue) {
        // remove data-jdp so Jalali datepicker won't reformat or override
        if (prevDateInput.hasAttribute('data-jdp')) {
            prevDateInput.removeAttribute('data-jdp');
        }

        // set values (dateValue expected in YYYY-MM-DD or similar)
        prevDateInput.value = dateValue ?? '';
        prevKmInput.value = (typeof kmValue !== 'undefined' && kmValue !== null) ? kmValue : '';

        // set readonly and style
        prevDateInput.setAttribute('readonly', 'readonly');
        prevKmInput.setAttribute('readonly', 'readonly');
        prevDateInput.classList.add('bg-light', 'text-muted');
        prevKmInput.classList.add('bg-light', 'text-muted');
    }

    function unlockAndRestoreOriginal() {
        // restore original attributes & values
        prevDateInput.value = original.prevDateValue;
        prevKmInput.value = original.prevKmValue;

        // restore data-jdp if originally present
        if (original.prevDateDataJdp !== null) {
            prevDateInput.setAttribute('data-jdp', original.prevDateDataJdp);
        } else {
            prevDateInput.removeAttribute('data-jdp');
        }

        // restore readonly state
        if (original.prevDateReadonly) {
            prevDateInput.setAttribute('readonly', 'readonly');
        } else {
            prevDateInput.removeAttribute('readonly');
        }
        if (original.prevKmReadonly) {
            prevKmInput.setAttribute('readonly', 'readonly');
        } else {
            prevKmInput.removeAttribute('readonly');
        }

        // restore classes (remove our added bg/text-muted)
        prevDateInput.className = original.prevDateClasses;
        prevKmInput.className = original.prevKmClasses;
    }

    machinerySelect.addEventListener('change', async function () {
        const machineryId = this.value;

        // If no machine selected - revert to original editable/values
        if (!machineryId) {
            unlockAndRestoreOriginal();
            return;
        }

        // fetch last service
        const last = await fetchLastService(machineryId);

        if (!last) {
            // no previous service found -> keep fields editable, clear values
            prevDateInput.value = '';
            prevKmInput.value = '';
            prevDateInput.removeAttribute('readonly');
            prevKmInput.removeAttribute('readonly');

            // restore data-jdp if originally had it (so user can pick Jalali)
            if (original.prevDateDataJdp !== null) {
                prevDateInput.setAttribute('data-jdp', original.prevDateDataJdp);
            }

            prevDateInput.className = original.prevDateClasses;
            prevKmInput.className = original.prevKmClasses;
            return;
        }

        // last.next_date should be Gregorian (e.g. "2025-10-19") — we write it as-is so it's readonly
        // ensure we set both fields. If next_km missing, set empty.
        const gDate = last.next_date_jalali ?? last.next_date ?? last.next_date_gregorian ?? null;
        const km = last.next_km ?? null;

        lockFieldsWithGregorian(gDate, km);
    });
});
</script>

@endcomponent
