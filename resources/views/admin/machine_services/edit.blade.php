@component('admin.layouts.content', ['title' => 'ویرایش سرویس'])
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

            <form action="{{ route('machine-services.update', $machineService->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- --- Section 1: دستگاه و تاریخ‌ها --- --}}
                <div class="mb-3 border rounded-3 p-3 bg-light">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">نام دستگاه</label>
                            <select name="machinery_id" class="form-select text-center rounded-pill shadow-sm" required>
                                <option value="">انتخاب دستگاه</option>
                                @foreach($machineries as $machinery)
                                    <option value="{{ $machinery->id }}"
                                        {{ old('machinery_id', $machineService->machinery_id) == $machinery->id ? 'selected' : '' }}>
                                        {{ $machinery->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @php
                            use Morilog\Jalali\Jalalian;
                        @endphp

                        <div class="col-md-2">
                            <label class="form-label">تاریخ قبلی</label>
                            <input type="text" name="previous_date" id="previous_date" data-jdp
                                value="{{ old('previous_date', $machineService->previous_date ? Jalalian::fromDateTime($machineService->previous_date)->format('Y/m/d') : '') }}"
                                class="form-control text-center rounded-pill shadow-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">تاریخ بعدی</label>
                            <input type="text" name="next_date" id="next_date" data-jdp
                                value="{{ old('next_date', $machineService->next_date ? Jalalian::fromDateTime($machineService->next_date)->format('Y/m/d') : '') }}"
                                class="form-control text-center rounded-pill shadow-sm">
                        </div>


                        <div class="col-md-2">
                            <label class="form-label">کیلومتر قبلی</label>
                            <input type="number" name="previous_km"
                                   value="{{ old('previous_km', $machineService->previous_km) }}"
                                   class="form-control text-center rounded-pill shadow-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">کیلومتر بعدی</label>
                            <input type="number" name="next_km"
                                   value="{{ old('next_km', $machineService->next_km) }}"
                                   class="form-control text-center rounded-pill shadow-sm" required>
                        </div>
                    </div>
                </div>

                {{-- --- Section 2: چک‌لیست سرویس (جدولی و فشرده) --- --}}
                <div class="border rounded-3 p-3 bg-light">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle small mb-0">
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
                                                    <label for="{{ $key }}" class="d-flex justify-content-between align-items-center border rounded-3 p-2 small bg-light">
                                                        <span>{{ $label }}</span>
                                                        <input
                                                            class="form-check-input m-0"
                                                            type="checkbox"
                                                            name="{{ $key }}"
                                                            id="{{ $key }}"
                                                            value="1"
                                                            {{ old($key, $machineService->$key ?? false) ? 'checked' : '' }}>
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
                    <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">
                        به‌روزرسانی سرویس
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
@endcomponent
