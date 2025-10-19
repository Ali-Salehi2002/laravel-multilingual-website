@component('admin.layouts.content', ['title' => $insurance->exists ? 'ویرایش بیمه نامه' : 'ثبت بیمه نامه جدید'])
<div class="container py-4" dir="rtl">

    <form action="{{ $insurance->exists 
        ? route('vehicle-insurances.update', $insurance->id) 
        : route('vehicle-insurances.store') }}" method="POST">
        @csrf
        @if($insurance->exists)
            @method('PUT')
        @endif

        {{-- Machinery dropdown --}}
        <div class="mb-3">
            <label class="form-label">ماشین‌آلات</label>
            <select name="machinery_id" class="form-control select2">
                <option value="">انتخاب ماشین‌آلات</option>
                @foreach($machineries as $machinery)
                    <option value="{{ $machinery->id }}" 
                        {{ old('machinery_id', $insurance->machinery_id) == $machinery->id ? 'selected' : '' }}>
                        {{ $machinery->name }} - {{ $machinery->plate }}
                    </option>
                @endforeach
            </select>
            @error('machinery_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
        {{-- Insurance Number --}}
        <div class="mb-3 col-md-6">
            <label class="form-label">شماره بیمه نامه</label>
            <input type="text" name="insurance_number" class="form-control"
                   value="{{ old('insurance_number', $insurance->insurance_number) }}">
            @error('insurance_number')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        {{-- Insurer --}}
        <div class="mb-3 col-md-6">
            <label class="form-label">بیمه گذار</label>
            <input type="text" name="insurer" class="form-control"
                   value="{{ old('insurer', $insurance->insurer) }}">
            @error('insurer')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        {{-- Dates --}}
            <div class="mb-3 col-md-6">
                <label class="form-label">تاریخ شروع</label>
                <input type="text" name="start_date"
                    id="start_date"
                    data-jdp
                    value="{{ old('start_date', $insurance->start_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->start_date)->format('Y/m/d') : '') }}"
                    class="form-control rounded-pill text-center shadow-sm">
                @error('start_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3 col-md-6">
                <label class="form-label">تاریخ پایان</label>
                <input type="text" name="end_date"
                    id="end_date"
                    data-jdp
                    value="{{ old('end_date', $insurance->end_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->end_date)->format('Y/m/d') : '') }}"
                    class="form-control rounded-pill text-center shadow-sm">
                @error('end_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $insurance->exists ? 'بروزرسانی' : 'ثبت' }}
        </button>
    </form>

</div>

{{-- JS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Initialize Select2
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "انتخاب ماشین‌آلات",
            allowClear: true,
            width: '100%'
        });
    });

    // Jalali datepicker
    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
    }
</script>
@endcomponent
