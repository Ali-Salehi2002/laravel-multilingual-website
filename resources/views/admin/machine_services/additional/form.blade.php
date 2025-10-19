@component('admin.layouts.content', ['title' => 'اطلاعات تکمیلی ماشین آلات'])

<div class="container py-4" dir="rtl">

    <h4 class="mb-4">{{ $machinery->name }}</h4>

    <form action="{{ route('additional-info.save', $machinery->id) }}" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">سیستم</label>
                <select name="system" class="form-control rounded-pill">
                    <option value="خودرو" {{ old('system', $additionalInfo->system) == 'خودرو' ? 'selected' : '' }}>خودرو</option>
                    <option value="تجهیزات" {{ old('system', $additionalInfo->system) == 'تجهیزات' ? 'selected' : '' }}>تجهیزات</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">مدل</label>
                <input type="text" name="model" class="form-control rounded-pill"
                       value="{{ old('model', $additionalInfo->model) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">ظرفیت</label>
                <input type="text" name="capacity" class="form-control rounded-pill"
                       value="{{ old('capacity', $additionalInfo->capacity) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">نوع سوخت</label>
                <input type="text" name="fuel_type" class="form-control rounded-pill"
                       value="{{ old('fuel_type', $additionalInfo->fuel_type) }}">
            </div>

            {{-- New Vehicle Fields --}}
            <div class="col-md-4">
                <label class="form-label">شهر پلاک</label>
                <input type="text" name="city_plate" class="form-control rounded-pill"
                       value="{{ old('city_plate', $additionalInfo->city_plate) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">سریال پلاک</label>
                <input type="text" name="serial_plate" class="form-control rounded-pill"
                       value="{{ old('serial_plate', $additionalInfo->serial_plate) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">شماره موتور</label>
                <input type="text" name="engine_number" class="form-control rounded-pill"
                       value="{{ old('engine_number', $additionalInfo->engine_number) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">شماره شاسی</label>
                <input type="text" name="chassis_number" class="form-control rounded-pill"
                       value="{{ old('chassis_number', $additionalInfo->chassis_number) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">VIN</label>
                <input type="text" name="vin" class="form-control rounded-pill"
                       value="{{ old('vin', $additionalInfo->vin) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">رنگ خودرو</label>
                <input type="text" name="car_color" class="form-control rounded-pill"
                       value="{{ old('car_color', $additionalInfo->car_color) }}">
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-4 py-2">
                {{ $additionalInfo->exists ? 'بروزرسانی' : 'ذخیره' }}
            </button>
        </div>

    </form>

</div>
@endcomponent
