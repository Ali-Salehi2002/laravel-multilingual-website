@component('admin.layouts.content')

<div class="container-fluid py-4" dir="rtl">

    <!-- Page Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-center">
        <div class="card-body">
            <h3 class="fw-bold text-primary mb-0">ویرایش فروش بتن</h3>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="card border-0 shadow-sm rounded-4">
        <form action="{{ route('daily-concrete-sales.update', $sale->id) }}" method="POST" class="p-4">
            @csrf
            @method('PUT')

            <div class="row justify-content-center gy-4">

                <!-- Jalali Date Picker -->
                <div class="col-12 col-md-6">
                    <label for="report_date" class="form-label fw-semibold">تاریخ گزارش</label>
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
                           class="form-control text-center rounded-pill shadow-sm"
                           required>
                </div>

                <!-- Customer Picker -->
                <div class="col-12 col-md-6">
                    <label for="customer_id" class="form-label fw-semibold">مشتری</label>
                    <div class="input-group">
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ $sale->customer_id }}" required>
                        <button type="button" class="btn btn-outline-secondary rounded-start-pill" onclick="openCustomerPicker()">
                            انتخاب مشتری
                        </button>
                        <input type="text" id="customer_name_display" 
                               class="form-control rounded-end-pill text-center" 
                               value="{{ $sale->customer->company_name ?? '' }}" 
                               placeholder="انتخاب مشتری" readonly>
                    </div>
                </div>

                <!-- Product -->
                <div class="col-12 col-md-6">
                    <label for="product" class="form-label fw-semibold">محصول</label>
                    <select name="product" id="product" class="form-select rounded-pill shadow-sm" required>
                        <option value="بتن" {{ $sale->product == 'بتن' ? 'selected' : '' }}>بتن</option>
                    </select>
                </div>

                <!-- Sale Volume -->
                <div class="col-12 col-md-6">
                    <label for="sale" class="form-label fw-semibold">حجم (متر مکعب)</label>
                    <input type="number" step="0.01" name="sale" id="sale"
                           value="{{ old('sale', $sale->sale) }}"
                           class="form-control text-center rounded-pill shadow-sm" required>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between mt-5 flex-wrap gap-2">
                <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">
                    ذخیره تغییرات
                </button>
                <a href="{{ route('daily-concrete-sales.index') }}" 
                   class="btn btn-outline-secondary rounded-pill px-5 shadow-sm">
                    لغو
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Jalali Datepicker -->
<script src="https://cdn.jsdelivr.net/npm/moment-jalaali@0.9.2/build/moment-jalaali.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.css">

<script>
    // Initialize Jalali datepicker
    jalaliDatepicker.startWatch({ minDate: "attr" });

    // Customer picker popup
    function openCustomerPicker() {
        window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    function setCustomer(id, companyName) {
        document.getElementById('customer_id').value = id;
        document.getElementById('customer_name_display').value = companyName;
    }
</script>

@endcomponent
