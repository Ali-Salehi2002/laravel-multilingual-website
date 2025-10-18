@component('admin.layouts.content', ['title' => 'ثبت سرویس جدید'])

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('machine-services.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">کد دستگاه</label>
                    <select name="machinery_id" class="form-select rounded-pill text-center">
                        <option value="">انتخاب دستگاه</option>
                        @foreach($machineries as $machinery)
                            <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                {{ $machinery->plate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="previous_date" class="form-label fw-semibold">تاریخ قبلی</label>
                    <input type="text" name="previous_date" id="previous_date" data-jdp
                        value="{{ old('previous_date', $machineService->previous_date ?? '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>

                <div class="col-md-6">
                    <label for="next_date" class="form-label fw-semibold">تاریخ بعدی</label>
                    <input type="text" name="next_date" id="next_date" data-jdp
                        value="{{ old('next_date', $machineService->next_date ?? '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>


                <div class="col-md-6">
                    <label class="form-label fw-semibold">کیلومتر قبلی</label>
                    <input type="number" name="previous_km"
                           value="{{ old('previous_km') }}"
                           class="form-control rounded-pill text-center shadow-sm">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">کیلومتر بعدی</label>
                    <input type="number" name="next_km"
                           value="{{ old('next_km') }}"
                           class="form-control rounded-pill text-center shadow-sm" required>
                </div>

                @php
                    $checkboxes = [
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
                        'water_level' => 'آب',
                        'antifreeze' => 'ضد یخ',
                        'air_filter_change' => 'تعویض اتاق هواکش',
                        'engine_filter_change' => 'تعویض موتور هواکش',
                        'air_filter_inspect' => 'بازدید هواکش',
                        'grease' => 'گریس کاری',
                        'tire_pressure' => 'تنظیم باد',
                    ];
                @endphp

                @foreach($checkboxes as $key => $label)
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="{{ $key }}" id="{{ $key }}" value="1"
                                {{ old($key) ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
                        </div>
                    </div>
                @endforeach

                <div class="col-12">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">ثبت</button>
                </div>
            </div>
        </form>
    </div>
</div>
{{-- Jalali Datepicker --}}
<script>
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}
</script>
@endcomponent
