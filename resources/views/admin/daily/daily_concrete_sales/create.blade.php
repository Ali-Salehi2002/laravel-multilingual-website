@component('admin.layouts.content')

<div class="container-fluid py-4" dir="rtl">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center">
            <h3 class="fw-bold mb-3 text-primary">افزودن فروش روزانه بتن</h3>
            <a href="{{ route('daily-concrete-sales.index') }}" 
               class="btn btn-outline-primary btn-lg rounded-pill px-4">
                لیست فروش‌ها
            </a>
        </div>
    </div>

    <!-- Error Alerts -->
    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center rounded-top-4">
            <h5 class="mb-0 fw-semibold">فرم ثبت فروش بتن</h5>
            <button type="button" id="addRowBtn" class="btn btn-primary btn-sm rounded-pill px-3">
                + ردیف جدید
            </button>
        </div>

        <form action="{{ route('daily-concrete-sales.store') }}" method="POST" class="p-4">
            @csrf

            <!-- Date Picker -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-6">
                    <label for="report_date" class="form-label fw-semibold">تاریخ گزارش</label>
                    <input type="text" class="form-control text-center rounded-pill shadow-sm-sm"
                        data-jdp data-jdp-min-date="1404/07/01"
                        name="report_date" required id="report_date"
                        value="{{ old('report_date', \Morilog\Jalali\Jalalian::now()->format('Y/m/d')) }}">
                </div>
            </div>

            <!-- Sales Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center border rounded-3" id="salesTable">
                    <thead class="table-light border-bottom fw-semibold">
                        <tr>
                            <th>مشتری</th>
                            <th class="d-none">محصول</th>
                            <th>حجم (متر مکعب)</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="hidden" name="sales[0][customer_id]" id="customer_id_0" required>
                                <div class="input-group">
                                    <button type="button" 
                                            class="btn btn-outline-secondary rounded-start-pill d-none d-md-inline"
                                            onclick="openCustomerPicker(0)">
                                        انتخاب مشتری
                                    </button>
                                    <button type="button" 
                                            class="btn btn-outline-secondary rounded-start-pill d-inline d-md-none"
                                            onclick="openCustomerPicker(0)">
                                        ...
                                    </button>
                                    <input type="text" id="customer_name_display_0" 
                                           class="form-control rounded-end-pill text-center" readonly>
                                </div>
                            </td>
                            <td class="d-none">
                                <select name="sales[0][product]" class="form-select" required>
                                    <option value="بتن">بتن</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" step="0.01" 
                                       name="sales[0][sale]" 
                                       class="form-control text-center rounded-pill" 
                                       placeholder="مثلاً 12.5" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                        onclick="removeRow(this)">
                                    حذف
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">ثبت</button>
                <a href="{{ route('daily-reports.index') }}" 
                   class="btn btn-outline-secondary rounded-pill px-5">لغو</a>
            </div>
        </form>
    </div>

</div>

{{-- JS for dynamic rows --}}
<script>
    let rowIndex = 1;
    let currentRowIndex = null;

    document.getElementById('addRowBtn').addEventListener('click', () => {
        const tbody = document.getElementById('salesTable').querySelector('tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="hidden" name="sales[${rowIndex}][customer_id]" id="customer_id_${rowIndex}" required>
                <div class="input-group">
                    <button type="button" 
                            class="btn btn-outline-secondary rounded-start-pill d-none d-md-inline" 
                            onclick="openCustomerPicker(${rowIndex})">انتخاب مشتری</button>
                    <button type="button" 
                            class="btn btn-outline-secondary rounded-start-pill d-inline d-md-none" 
                            onclick="openCustomerPicker(${rowIndex})">...</button>
                    <input type="text" id="customer_name_display_${rowIndex}" 
                           class="form-control rounded-end-pill text-center" readonly>
                </div>
            </td>
            <td class="d-none">
                <select name="sales[${rowIndex}][product]" class="form-select" required>
                    <option value="بتن">بتن</option>
                </select>
            </td>
            <td>
                <input type="number" step="0.01" name="sales[${rowIndex}][sale]" 
                       class="form-control text-center rounded-pill" 
                       placeholder="مثلاً 12.5" required>
            </td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                        onclick="removeRow(this)">حذف</button>
            </td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
    });

    function removeRow(button) {
        const tr = button.closest('tr');
        if (tr) tr.remove();
    }

    function openCustomerPicker(index) {
        currentRowIndex = index;
        window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    function setCustomer(id, companyName) {
        if (currentRowIndex !== null) {
            document.getElementById('customer_id_' + currentRowIndex).value = id;
            document.getElementById('customer_name_display_' + currentRowIndex).value = companyName;
        }
    }

    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "today" });
    }
</script>

@endcomponent
