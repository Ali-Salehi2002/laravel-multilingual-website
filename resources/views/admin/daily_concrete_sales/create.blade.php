@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
        {{-- Top card: Title + Buttons --}}
        <div class="card shadow-sm border-0 rounded-3 sale-card mb-4">
            <div class="card-header bg-white border-0 text-center">
                <div class="d-flex flex-column align-items-center gap-3">

                    <!-- Title -->
                    <h3 class="card-title fw-bold text-dark mb-0">گزارش‌های روزانه بتن</h3>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('daily-concrete-sales.index') }}" 
                           class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فروش
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main card -->
    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">افزودن فروش بتن (چند ردیف همزمان)</h3>
                <button type="button" class="btn btn-sm btn-primary" onclick="addRow()">+ ردیف جدید</button>
            </div>

            <form action="{{ route('daily-concrete-sales.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    <!-- Daily Report -->
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <label for="daily_report_id" class="control-label m-2">گزارش روزانه :</label>

                        <div class="col-12 col-md-6">
                            <div class="group-sale w-100">
                                <select name="daily_report_id" id="daily_report_id" class="form-control" required>
                                    @foreach($dailyReports as $report)
                                        @php
                                            $jalaliDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                                \Carbon\Carbon::parse($report->report_date)
                                            )->format('Y/m/d');
                                        @endphp
                                        <option value="{{ $report->id }}"
                                            {{ (old('daily_report_id', $selectedReport) == $report->id) ? 'selected' : '' }}>
                                            {{ $jalaliDate }} — {{ $report->day_of_week }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Excel-like Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered text-center" id="salesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>نام مسئول</th>
                                    <th>حجم</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- First row -->
                                <tr> 
                                    <td>
                                        <!-- hidden field -->
                                        <input type="hidden" name="sales[0][customer_id]" id="customer_id_0" required>

                                        <!-- readonly display field -->
                                        <div class="input-group">
                                            <!-- Desktop button -->
                                            <button type="button" 
                                                    class="btn btn-outline-primary d-none d-md-inline"
                                                    onclick="openCustomerPicker(0)">
                                                انتخاب مسئول
                                            </button>
                                            <input type="hidden" name="sales[0][customer_name]" id="customer_name_0" required>
                                            <!-- Mobile button -->
                                            <button type="button" 
                                                    class="btn btn-outline-primary d-inline d-md-none"
                                                    style="width: 50px;"
                                                    onclick="openCustomerPicker(0)">
                                                ...
                                            </button>

                                            <!-- Display field -->
                                            <input type="text" id="customer_name_display_0" class="form-control" placeholder="انتخاب مشتری" readonly>
                                        </div>
                                    </td>
                                
                                    <td class="d-none">
                                        <select name="sales[0][product]" class="form-control" required>
                                            <option value="بتن">بتن</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="sales[0][sale]" class="form-control" required>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">حذف</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">ثبت</button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Script for dynamic rows -->
<script>
    let rowIndex = 1;
    let currentRowIndex = null;

    function addRow() {
        const table = document.getElementById('salesTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();

        row.innerHTML = `
            <td>
                <input type="hidden" name="sales[${rowIndex}][customer_id]" id="customer_id_${rowIndex}" required>
                <div class="input-group">
                    <button type="button" 
                            class="btn btn-outline-primary d-none d-md-inline"
                            onclick="openCustomerPicker(${rowIndex})">
                        انتخاب مسئول
                    </button>
                    <button type="button" 
                            class="btn btn-outline-primary d-inline d-md-none"
                            style="width: 50px;"
                            onclick="openCustomerPicker(${rowIndex})">
                        ...
                    </button>
                    <input type="text" id="customer_name_display_${rowIndex}" class="form-control" placeholder="انتخاب مشتری" readonly>
                </div>
            </td>
            <input type="hidden" name="sales[${rowIndex}][customer_name]" id="customer_name_${rowIndex}" required>
            <td class="d-none">
                <select name="sales[${rowIndex}][product]" class="form-control" required>
                    <option value="بتن">بتن</option>
                </select>
            </td>

            <td>
                <input type="number" step="0.01" name="sales[${rowIndex}][sale]" class="form-control" required>
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">حذف</button>
            </td>
        `;

        rowIndex++;
    }

    function removeRow(button) {
        button.closest('tr').remove();
    }

    function openCustomerPicker(index) {
        currentRowIndex = index;
        window.open('{{ route('customer.picker') }}', 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    // This will be called from popup
    function setCustomer(id, companyName) {
        if (currentRowIndex !== null) {
            document.getElementById('customer_id_' + currentRowIndex).value = id;
            document.getElementById('customer_name_display_' + currentRowIndex).value = companyName;

            // also store it in a hidden field for saving
            let hiddenNameField = document.getElementById('customer_name_' + currentRowIndex);
            if (hiddenNameField) {
                hiddenNameField.value = companyName;
            }
        }
    }
</script>
@endcomponent
