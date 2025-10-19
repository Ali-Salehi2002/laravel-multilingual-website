@component('admin.layouts.content', ['title' => $insurance->exists ? 'ویرایش بیمه نامه' : 'ثبت بیمه نامه جدید'])
<div class="container py-4">

    <form action="{{ $insurance->exists 
        ? route('vehicle-insurances.update', $insurance->id) 
        : route('vehicle-insurances.store') }}" method="POST">
        @csrf
        @if($insurance->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">ماشین‌آلات</label>
            <select name="machinery_id" class="form-control">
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

        <div class="mb-3">
            <label class="form-label">شماره بیمه نامه</label>
            <input type="text" name="insurance_number" class="form-control"
                   value="{{ old('insurance_number', $insurance->insurance_number) }}">
            @error('insurance_number')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">بیمه گذار</label>
            <input type="text" name="insurer" class="form-control"
                   value="{{ old('insurer', $insurance->insurer) }}">
            @error('insurer')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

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


        <button type="submit" class="btn btn-primary">
            {{ $insurance->exists ? 'بروزرسانی' : 'ثبت' }}
        </button>
    </form>

</div>
<script>
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}
</script>

@endcomponent
