@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white border-0 text-center">
                <h3 class="fw-bold text-dark mb-0">ویرایش فروش بتن</h3>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <form action="{{ route('daily-concrete-sales.update', $sale->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <!-- Daily Report -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="daily_report_id" class="m-2">گزارش روزانه :</label>
                        <div class="col-12 col-md-6">
                            <select name="daily_report_id" id="daily_report_id" class="form-control" required>
                                @foreach($dailyReports as $report)
                                    @php
                                        $jalaliDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($report->report_date)
                                        )->format('Y/m/d');
                                    @endphp
                                    <option value="{{ $report->id }}"
                                        {{ $sale->daily_report_id == $report->id ? 'selected' : '' }}>
                                        {{ $jalaliDate }} — {{ $report->day_of_week }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Customer Picker -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="customer_id" class="m-2">مشتری :</label>
                        <div class="col-12 col-md-6">
                            <div class="input-group">
                                <input type="hidden" name="customer_id" id="customer_id" value="{{ $sale->customer_id }}" required>
                                <button type="button" 
                                        class="btn btn-outline-primary"
                                        onclick="openCustomerPicker()">
                                    انتخاب مشتری
                                </button>
                                <input type="text" id="customer_name_display" 
                                       class="form-control" 
                                       value="{{ $sale->customer->company_name ?? '' }}" 
                                       placeholder="انتخاب مشتری" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Product -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="product" class="m-2">محصول :</label>
                        <div class="col-12 col-md-6">
                            <select name="product" id="product" class="form-control" required>
                                <option value="بتن" {{ $sale->product == 'بتن' ? 'selected' : '' }}>بتن</option>
                            </select>
                        </div>
                    </div>

                    <!-- Sale -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="sale" class="m-2">حجم (متر مکعب):</label>
                        <div class="col-12 col-md-6">
                            <input type="number" step="0.01" name="sale" id="sale" 
                                   value="{{ $sale->sale }}" class="form-control" required>
                        </div>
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
    function openCustomerPicker() {
        window.open('{{ route('customer.picker') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    function setCustomer(id, companyName) {
        document.getElementById('customer_id').value = id;
        document.getElementById('customer_name_display').value = companyName;
    }
</script>

@endcomponent
