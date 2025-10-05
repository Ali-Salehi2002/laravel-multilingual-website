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

                    <!-- Jalali Date Picker for Daily Report -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="report_date" class="m-2">تاریخ گزارش :</label>
                        <div class="col-12 col-md-6">
                            <input type="text"
                                   name="report_date"
                                   id="report_date"
                                   data-jdp
                                   data-jdp-min-date="1404/07/01"
                                   value="{{ old('report_date', \Morilog\Jalali\Jalalian::fromCarbon(
                                       $sale->dailyReport && $sale->dailyReport->report_date instanceof \Carbon\Carbon
                                           ? $sale->dailyReport->report_date
                                           : \Carbon\Carbon::parse($sale->dailyReport->report_date ?? now())
                                   )->format('Y/m/d')) }}"
                                   class="form-control"
                                   required>
                        </div>
                    </div>

                    <!-- Customer Picker -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="customer_id" class="m-2">مشتری :</label>
                        <div class="col-12 col-md-6">
                            <div class="input-group">
                                <input type="hidden" name="customer_id" id="customer_id" value="{{ $sale->customer_id }}" required>
                                <button type="button" class="btn btn-outline-primary" onclick="openCustomerPicker()">انتخاب مشتری</button>
                                <input type="text" id="customer_name_display" class="form-control" value="{{ $sale->customer->company_name ?? '' }}" placeholder="انتخاب مشتری" readonly>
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
                            <input type="number" step="0.01" name="sale" id="sale" value="{{ old('sale', $sale->sale) }}" class="form-control" required>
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

<script src="https://cdn.jsdelivr.net/npm/moment-jalaali@0.9.2/build/moment-jalaali.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.css">

<script>
    jalaliDatepicker.startWatch({
        minDate: "attr"
    });

    function openCustomerPicker() {
        window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    function setCustomer(id, companyName) {
        document.getElementById('customer_id').value = id;
        document.getElementById('customer_name_display').value = companyName;
    }
</script>

@endcomponent
