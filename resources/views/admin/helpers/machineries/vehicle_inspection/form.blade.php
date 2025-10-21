@component('admin.layouts.content', ['title' => $inspection->exists ? 'ویرایش معاینه فنی' : 'ثبت معاینه فنی جدید'])
<div class="container py-4">

    <form action="{{ $inspection->exists 
        ? route('vehicle-inspections.update', $inspection->id) 
        : route('vehicle-inspections.store') }}" method="POST">
        @csrf
        @if($inspection->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">ماشین‌آلات</label>
            <select name="machinery_id" class="form-control select2">
                <option value="">انتخاب ماشین‌آلات</option>
                @foreach($machineries as $machinery)
                    <option value="{{ $machinery->id }}" 
                        {{ old('machinery_id', $inspection->machinery_id) == $machinery->id ? 'selected' : '' }}>
                        {{ $machinery->name }} - {{ $machinery->plate }}
                    </option>
                @endforeach
            </select>
            @error('machinery_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">تاریخ اعتبار</label>
            <input type="text" name="valid_until" class="form-control rounded-pill text-center shadow-sm" data-jdp
                   value="{{ old('valid_until', $inspection->valid_until ? \Morilog\Jalali\Jalalian::fromDateTime($inspection->valid_until)->format('Y/m/d') : '') }}">
            @error('valid_until')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $inspection->exists ? 'بروزرسانی' : 'ثبت' }}
        </button>
    </form>

</div>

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
