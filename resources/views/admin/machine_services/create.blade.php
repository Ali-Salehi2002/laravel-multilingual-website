@component('admin.layouts.content', ['title' => 'ثبت سرویس جدید'])

<div class="container py-4" dir="rtl">

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            {{-- Errors --}}
            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('machine-services.store') }}" method="POST">
                @csrf

                {{-- --- Section 1: دستگاه و تاریخ‌ها --- --}}
                <div class="mb-3 border rounded-3 p-3 bg-light">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">نام دستگاه</label>
                            <select name="machinery_id" id="machinery_id" class="form-select text-center rounded-pill shadow-sm" required>
                                <option value="">انتخاب دستگاه</option>
                                @foreach($machineries as $machinery)
                                    <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                        {{ $machinery->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">تاریخ قبلی</label>
                            <input type="text" name="previous_date" id="previous_date" data-jdp
                                value="{{ old('previous_date') }}"
                                class="form-control text-center rounded-pill shadow-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">تاریخ بعدی</label>
                            <input type="text" name="next_date" id="next_date" data-jdp
                                value="{{ old('next_date') }}"
                                class="form-control text-center rounded-pill shadow-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">کیلومتر قبلی</label>
                            <input type="number" name="previous_km" id="previous_km"
                                value="{{ old('previous_km') }}"
                                class="form-control text-center rounded-pill shadow-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">کیلومتر بعدی</label>
                            <input type="number" name="next_km" id="next_km"
                                value="{{ old('next_km') }}"
                                class="form-control text-center rounded-pill shadow-sm" required>
                        </div>
                    </div>
                </div>




                {{-- --- Section 2: چک‌لیست سرویس (جدولی و فشرده) --- --}}
                <div class="border rounded-3 p-3 bg-light">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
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

                                <tr>
                                    <td colspan="3" class="p-0">
                                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2 px-2 py-2">
                                            @foreach($items as $key => $label)
                                                <div class="col">
                                                    <label for="{{ $key }}" class="d-flex justify-content-between align-items-center border rounded-3 p-2 bg-light">
                                                        <span>{{ $label }}</span>
                                                        <input class="form-check-input m-0" type="checkbox" name="{{ $key }}" id="{{ $key }}" value="1"
                                                            {{ old($key) ? 'checked' : '' }}>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                        ثبت سرویس
                    </button>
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
