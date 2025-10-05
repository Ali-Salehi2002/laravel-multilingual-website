@component('admin.layouts.content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/daily-sales.css') }}">
@endpush

<div id="daily-sales-ui" class="ds-container container-fluid py-4" dir="rtl">

    <!-- Header Card -->
    <div class="card ds-card ds-card-hero mb-4 border-0">
        <div class="card-body text-center d-flex flex-column align-items-center gap-3">
            <h3 class="ds-title mb-0">گزارش‌های روزانه بتن</h3>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('daily-concrete-sales.index') }}" class="ds-btn ds-btn-outline ds-btn-lg ds-btn-pill">لیست فروش</a>
            </div>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="card ds-card rounded-4 border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="ds-section-title mb-0">افزودن فروش بتن (چند ردیف همزمان)</h5>
            <button type="button" id="ds-add-row" class="ds-btn ds-btn-primary ds-btn-sm ds-btn-pill">+ ردیف جدید</button>
        </div>

        <form action="{{ route('daily-concrete-sales.store') }}" method="POST" class="p-3">
            @csrf

            <!-- Date Picker -->
            <div class="d-flex justify-content-center mb-4">
                <div class="col-12 col-md-6">
                    <div class="group-sale w-100">
                        <input data-jdp
                            data-jdp-min-date="1404/07/01"
                            name="report_date"
                            required
                            id="report_date"
                            value="{{ old('report_date', \Morilog\Jalali\Jalalian::now()->format('Y/m/d')) }}"
                            class="ds-input ds-input-date">
                        <label for="report_date">تاریخ گزارش</label>
                    </div>
                </div>
            </div>

            <!-- Excel-like Table -->
            <div class="table-responsive ds-table-wrapper">
                <table class="table ds-table text-center mb-0" id="salesTable">
                    <thead>
                        <tr>
                            <th> مشتری</th>
                            <th class="d-none">محصول</th>
                            <th>حجم</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="hidden" name="sales[0][customer_id]" id="customer_id_0" required>

                                <div class="input-group ds-inputgroup">
                                    <button type="button" class="ds-btn ds-btn-outline d-none d-md-inline" onclick="openCustomerPicker(0)">
                                        انتخاب مشتری
                                    </button>

                                    <button type="button" class="ds-btn ds-btn-outline d-inline d-md-none ds-btn-icon" onclick="openCustomerPicker(0)">
                                        ...
                                    </button>

                                    <input type="text" id="customer_name_display_0" class="form-control ds-input ds-input-readonly" readonly>
                                </div>
                            </td>

                            <td class="d-none">
                                <select name="sales[0][product]" class="form-control ds-input" required>
                                    <option value="بتن">بتن</option>
                                </select>
                            </td>

                            <td>
                                <input type="number" step="0.01" name="sales[0][sale]" class="form-control ds-input" required>
                            </td>

                            <td>
                                <button type="button" class="ds-btn ds-btn-danger ds-btn-sm ds-btn-pill" onclick="removeRow(this)">حذف</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between flex-wrap mt-3">
                <button type="submit" class="ds-btn ds-btn-success ds-btn-pill">ثبت</button>
                <a href="{{ route('daily-reports.index') }}" class="ds-btn ds-btn-outline ds-btn-pill">لغو</a>
            </div>
        </form>
    </div>
</div>

<script>
    // dynamic rows
    let rowIndex = 1;
    let currentRowIndex = null;

    document.getElementById('ds-add-row').addEventListener('click', addRow);

    function addRow() {
        const tbody = document.getElementById('salesTable').querySelector('tbody');
        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>
                <input type="hidden" name="sales[${rowIndex}][customer_id]" id="customer_id_${rowIndex}" required>
                <div class="input-group ds-inputgroup">
                    <button type="button" class="ds-btn ds-btn-outline d-none d-md-inline" onclick="openCustomerPicker(${rowIndex})">انتخاب مسئول</button>
                    <button type="button" class="ds-btn ds-btn-outline d-inline d-md-none ds-btn-icon" onclick="openCustomerPicker(${rowIndex})">...</button>
                    <input type="text" id="customer_name_display_${rowIndex}" class="form-control ds-input ds-input-readonly" placeholder="انتخاب مشتری" readonly>
                </div>
            </td>

            <td class="d-none">
                <select name="sales[${rowIndex}][product]" class="form-control ds-input" required>
                    <option value="بتن">بتن</option>
                </select>
            </td>

            <td>
                <input type="number" step="0.01" name="sales[${rowIndex}][sale]" class="form-control ds-input" required>
            </td>

            <td>
                <button type="button" class="ds-btn ds-btn-danger ds-btn-sm ds-btn-pill" onclick="removeRow(this)">حذف</button>
            </td>
        `;

        tbody.appendChild(tr);
        rowIndex++;
    }

    function removeRow(button) {
        const tr = button.closest('tr');
        if (tr) tr.remove();
    }

    function openCustomerPicker(index) {
        currentRowIndex = index;
        window.open('{{ route('customer.picker.index') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    // Called from popup
    function setCustomer(id, companyName) {
        if (currentRowIndex !== null && document.getElementById('customer_id_' + currentRowIndex)) {
            document.getElementById('customer_id_' + currentRowIndex).value = id;
            document.getElementById('customer_name_display_' + currentRowIndex).value = companyName;
        }
    }

    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({
            minDate: "attr",
            maxDate: "today"
        });
    }
</script>

@endcomponent
