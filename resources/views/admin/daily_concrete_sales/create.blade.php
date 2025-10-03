@component('admin.layouts.content')

@php
    // Determine initial rows source:
    // 1) old('sales') if validation failed
    // 2) $existingSales (passed by controller in edit mode)
    // 3) default single empty row
    $oldSales = old('sales', null);
    if ($oldSales) {
        $initialRows = $oldSales;
    } elseif (isset($existingSales) && $existingSales->count()) {
        $initialRows = $existingSales->map(function($s){
            return [
                'id' => $s->id,
                'customer_id' => $s->customer_id,
                'customer_name' => $s->customer_name,
                'product' => $s->product,
                'sale' => $s->sale,
            ];
        })->toArray();
    } else {
        $initialRows = [
            ['id' => null, 'customer_id' => '', 'customer_name' => '', 'product' => 'بتن', 'sale' => '']
        ];
    }

    $initialCount = count($initialRows);
@endphp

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
                <h3 class="card-title">
                    @if(isset($existingSales)) ویرایش فروش‌های بتن @else افزودن فروش بتن (چند ردیف همزمان) @endif
                </h3>
                <button type="button" class="btn btn-sm btn-primary" onclick="addRow()">+ ردیف جدید</button>
            </div>

            {{-- Form: choose action based on edit/create --}}
            @if(isset($selectedReport) && isset($existingSales))
                <form action="{{ route('daily-concrete-sales.update', $selectedReport) }}" method="POST" id="salesForm">
                @csrf
                @method('PUT')
            @else
                <form action="{{ route('daily-concrete-sales.store') }}" method="POST" id="salesForm">
                @csrf
            @endif

                <div class="card-body">

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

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
                                            {{ (old('daily_report_id', $selectedReport ?? null) == $report->id) ? 'selected' : '' }}>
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
                                    <th style="min-width:320px">نام مسئول</th>
                                    <th class="d-none">محصول</th>
                                    <th>حجم</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody id="salesTbody">
                                {{-- Render initial rows from $initialRows --}}
                                @foreach($initialRows as $i => $row)
                                    <tr id="row_{{ $i }}" data-existing-id="{{ $row['id'] ?? '' }}">
                                        <td>
                                            {{-- Hidden ID for existing rows --}}
                                            @if(!empty($row['id']))
                                                <input type="hidden" name="sales[{{ $i }}][id]" value="{{ $row['id'] }}">
                                            @endif

                                            {{-- Hidden customer_id and customer_name --}}
                                            <input type="hidden" name="sales[{{ $i }}][customer_id]" id="customer_id_{{ $i }}" value="{{ $row['customer_id'] ?? '' }}" required>
                                            <input type="hidden" name="sales[{{ $i }}][customer_name]" id="customer_name_{{ $i }}" value="{{ $row['customer_name'] ?? '' }}" required>

                                            <div class="input-group">
                                                <!-- Desktop button -->
                                                <button type="button"
                                                        class="btn btn-outline-primary d-none d-md-inline"
                                                        onclick="openCustomerPicker({{ $i }})">
                                                    انتخاب مسئول
                                                </button>

                                                <!-- Mobile button -->
                                                <button type="button"
                                                        class="btn btn-outline-primary d-inline d-md-none"
                                                        style="width: 50px;"
                                                        onclick="openCustomerPicker({{ $i }})">
                                                    ...
                                                </button>

                                                <!-- Display field -->
                                                <input type="text" id="customer_name_display_{{ $i }}" class="form-control" placeholder="انتخاب مشتری" readonly value="{{ $row['customer_name'] ?? '' }}">
                                            </div>
                                        </td>

                                        <td class="d-none">
                                            <select name="sales[{{ $i }}][product]" class="form-control" required>
                                                <option value="بتن" {{ (isset($row['product']) && $row['product'] === 'بتن') ? 'selected' : '' }}>بتن</option>
                                                <option value="ماشین آلات" {{ (isset($row['product']) && $row['product'] === 'ماشین آلات') ? 'selected' : '' }}>ماشین آلات</option>
                                            </select>
                                        </td>

                                        <td>
                                            <input type="number" step="0.01" name="sales[{{ $i }}][sale]" class="form-control" value="{{ $row['sale'] ?? '' }}" required>
                                        </td>

                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this, {{ $i }})">حذف</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Container for hidden deleted_ids[] inputs --}}
                    <div id="deletedInputsContainer"></div>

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
    // start rowIndex from the number of initial rows rendered
    let rowIndex = {{ $initialCount }};
    let currentRowIndex = null;

    // route for opening picker (string)
    const customerPickerUrl = "{{ route('customer.picker') }}";

    function addRow() {
        const tbody = document.getElementById('salesTbody');

        const rid = rowIndex;
        const tr = document.createElement('tr');
        tr.id = `row_${rid}`;

        // use innerHTML but keep inputs inside proper cells
        tr.innerHTML = `
            <td>
                <input type="hidden" name="sales[${rid}][customer_id]" id="customer_id_${rid}" required>
                <input type="hidden" name="sales[${rid}][customer_name]" id="customer_name_${rid}" required>

                <div class="input-group">
                    <button type="button" class="btn btn-outline-primary d-none d-md-inline" onclick="openCustomerPicker(${rid})">انتخاب مسئول</button>
                    <button type="button" class="btn btn-outline-primary d-inline d-md-none" style="width:50px" onclick="openCustomerPicker(${rid})">...</button>
                    <input type="text" id="customer_name_display_${rid}" class="form-control" placeholder="انتخاب مشتری" readonly>
                </div>
            </td>

            <td class="d-none">
                <select name="sales[${rid}][product]" class="form-control" required>
                    <option value="بتن">بتن</option>
                    <option value="ماشین آلات">ماشین آلات</option>
                </select>
            </td>

            <td>
                <input type="number" step="0.01" name="sales[${rid}][sale]" class="form-control" required>
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this, ${rid})">حذف</button>
            </td>
        `;

        tbody.appendChild(tr);
        rowIndex++;
    }

    function removeRow(button, index) {
        // If the row had an existing DB id, send it to deleted_ids
        const tr = button.closest('tr');
        const existingId = tr ? tr.getAttribute('data-existing-id') : null;

        if (existingId) {
            // create a hidden input deleted_ids[]
            const container = document.getElementById('deletedInputsContainer');
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'deleted_ids[]';
            inp.value = existingId;
            container.appendChild(inp);
        }

        // remove the row from DOM
        if (tr) tr.remove();
    }

    function openCustomerPicker(index) {
        currentRowIndex = index;
        // open popup; popup must call window.opener.setCustomer(id, companyName)
        window.open(customerPickerUrl, 'CustomerPicker', 'width=1000,height=600,scrollbars=yes');
    }

    // Called by popup after user picks a customer
    function setCustomer(id, companyName) {
        if (currentRowIndex === null) return;

        const cid = document.getElementById('customer_id_' + currentRowIndex);
        const cnameHidden = document.getElementById('customer_name_' + currentRowIndex);
        const cnameDisplay = document.getElementById('customer_name_display_' + currentRowIndex);

        if (cid) cid.value = id;
        if (cnameHidden) cnameHidden.value = companyName;
        if (cnameDisplay) cnameDisplay.value = companyName;
    }

    // For safety: if user removed all rows and clicks submit, validation will catch it.
</script>

@endcomponent
