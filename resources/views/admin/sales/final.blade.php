@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
          <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                           <!-- Global quick links -->
                            <a href="{{ url('admin') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill">
                                داشبورد
                            </a>
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>
                        </div>
                    </div>
                </div>
            </div>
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

     <div class="d-flex justify-content-center align-items-center">
        <div class="card sale-card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">فرصت فروش جدید</h3>
            </div>

            <form id="multiStepForm" action="{{ route('sales.final.update', $sale->id) }}" method="POST" enctype="multipart/form-data" class="sales-form">
                @csrf

                    <!-- نتیجه نهایی -->
                    <div class="group-sale mx-auto mb-4">
                        <select name="final_result" id="final_result" class="form-control">
                            <option value="">انتخاب نتیجه...</option>
                            <option value="lost" {{ $sale->final_result === 'lost' ? 'selected' : '' }}>فرصت از دست رفته</option>
                            <option value="sold" {{ $sale->final_result === 'sold' ? 'selected' : '' }}>منجر به فروش</option>
                        </select>
                        <label for="final_result">نتیجه</label>
                    </div>

                    <!-- دلیل -->
                    <div class="reason-sale mx-auto mb-4" id="reason_field" style="{{ $sale->final_result === 'lost' ? '' : 'display:none' }}">
                        <label for="reason">دلیل</label>
                        <select name="reason" id="reason" class="form-control">
                            <option value="">انتخاب دلیل...</option>
                            @foreach($reasons as $reason)
                                <option value="{{ $reason }}" {{ $sale->reason === $reason ? 'selected' : '' }}>
                                    {{ $reason }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-4 mb-4">
                        <button type="submit" class="btn btn-success">ثبت نتیجه نهایی</button>
                        <a href="{{ route('sales.index') }}" class="btn btn-secondary">بازگشت</a>
                    </div>

            </form>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    // Initialize Select2 with tagging
    $('#reason').select2({
        tags: true,
        placeholder: "انتخاب یا وارد کردن دلیل...",
        allowClear: true,
        width: '100%'
    });

    // Trigger Select2 for preselected value
    const selectedReason = $('#reason').val();
    if (selectedReason) {
        $('#reason').val(selectedReason).trigger('change');
    }

    // Show/hide reason field based on final result
    $('#final_result').on('change', function() {
        if ($(this).val() === 'lost') {
            $('#reason_field').show();
        } else {
            $('#reason_field').hide();
        }
    });
});
</script>

@endcomponent
