@component('admin.layouts.content')
<div class="row">
    <div class="col-lg-12" dir="rtl">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 rounded">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div> 
        @endif
    </div>

    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">
                    افزودن پیگیری #{{ $sale->followUps->count() + 1 }} برای فرصت فروش #{{ $sale->id }} 
                </h3>

            </div>

            <form action="{{ route('followups.store', $sale->id) }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="form-group">
                        <label for="followup_date">تاریخ پیگیری</label>
                        <input data-jdp
                                data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                data-jdp-max-date="today"
                                name="followup_date" id="followup_date" 
                                class="form-control" 
                                value="{{ old('followup_date') }}">
                        @error('followup_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="next_followup_date">تاریخ پیگیری بعدی</label>
                        <input data-jdp
                               data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                               name="next_followup_date" id="next_followup_date" 
                               class="form-control" 
                               value="{{ old('next_followup_date') }}">
                        @error('next_followup_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="followup_text">یادداشت پیگیری</label>
                        <textarea name="followup_text" id="followup_text" 
                                  class="form-control" rows="5">{{ old('followup_text') }}</textarea>
                        @error('followup_text') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-secondary">بازگشت</a>
                    <button type="submit" class="btn btn-success">ذخیره پیگیری</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    jalaliDatepicker.startWatch({
        minDate: "attr",
        maxDate: "attr",
    });
</script>
@endcomponent
