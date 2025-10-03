@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
        <div class="card shadow-sm border-0 rounded-3 sale-card mb-4">
            <div class="card-header bg-white border-0 text-center">
                <h3 class="card-title fw-bold text-dark mb-0">ویرایش فروش بتن</h3>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mx-auto">
        <div class="card" dir="rtl">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">ویرایش ردیف #{{ $dailyConcreteSale->id }}</h3>
                <a href="{{ route('daily-concrete-sales.index') }}" class="btn btn-sm btn-outline-secondary">بازگشت</a>
            </div>

            <form action="{{ route('daily-concrete-sales.update', $dailyConcreteSale->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    {{-- Errors --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Daily Report -->
                    <div class="mb-3 d-flex justify-content-center">
                        <label for="daily_report_id" class="control-label m-2">گزارش روزانه :</label>
                        <div class="col-12 col-md-6">
                            <select name="daily_report_id" id="daily_report_id" class="form-control" required>
                                @foreach($dailyReports as $report)
                                    @php
                                        $jalaliDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($report->report_date)
                                        )->format('Y/m/d');
                                    @endphp
                                    <option value="{{ $report->id }}"
                                        {{ (old('daily_report_id', $dailyConcreteSale->daily_report_id) == $report->id) ? 'selected' : '' }}>
                                        {{ $jalaliDate }} — {{ $report->day_of_week }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Customer (picker) -->
                    <div class="mb-3">
                        <label class="form-label">مشتری / نام شرکت</label>

                        {{-- Hidden fields --}}
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id', $dailyConcreteSale->customer_id) }}" required>
                        <input type="hidden" name="customer_name" id="customer_name" value="{{ old('customer_name', $dailyConcreteSale->customer_name) }}" required>

                        <div class="input-group">
                            <button type="button" class="btn btn-outline-primary d-none d-md-inline" onclick="openCustomerPicker()">
                                انتخاب مشتری
                            </button>

                            <button type="button" class="btn btn-outline-primary d-inline d-md-none" style="width:50px" onclick="openCustomerPicker()">
                                ...
                            </button>

                            <input type="text" id="customer_name_display" class="form-control" readonly value="{{ old('customer_name', $dailyConcreteSale->customer_name) }}">
                        </div>
                    </div>

                    <!-- Product (hidden like create) -->
                    <div class="mb-3 d-none">
                        <label class="form-label">محصول</label>
                        <select name="product" class="form-control">
                            <option value="بتن" {{ old('product', $dailyConcreteSale->product) === 'بتن' ? 'selected' : '' }}>بتن</option>
                            <option value="ماشین آلات" {{ old('product', $dailyConcreteSale->product) === 'ماشین آلات' ? 'selected' : '' }}>ماشین آلات</option>
                        </select>
                    </div>

                    <!-- Sale amount -->
                    <div class="mb-3">
                        <label class="form-label">حجم / مقدار فروش</label>
                        <input type="number" step="0.01" name="sale" class="form-control" required value="{{ old('sale', $dailyConcreteSale->sale) }}">
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
                    <a href="{{ route('daily-concrete-sales.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // opener popup must call window.opener.setCustomer(id, companyName)
    const pickerUrl = "{{ route('customer.picker') }}";

    function openCustomerPicker() {
        window.open(pickerUrl, 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    function setCustomer(id, companyName) {
        // called by popup
        const cid = document.getElementById('customer_id');
        const cname = document.getElementById('customer_name');
        const cnameDisplay = document.getElementById('customer_name_display');

        if (cid) cid.value = id;
        if (cname) cname.value = companyName;
        if (cnameDisplay) cnameDisplay.value = companyName;
    }
</script>

@endcomponent
