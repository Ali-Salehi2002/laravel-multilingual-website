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
                <div class="form-group mb-3">
                    <label for="daily_report_id" class="control-label">گزارش روزانه</label>
                    <select name="daily_report_id" class="form-control" required>
                        @php
                            use Morilog\Jalali\Jalalian;
                            $today = \Carbon\Carbon::today();
                            $yesterday = \Carbon\Carbon::yesterday();
                        @endphp

                        @foreach($dailyReports as $report)
                            @php 
                                $reportDate = \Carbon\Carbon::parse($report->report_date);
                            @endphp

                            @if($reportDate->equalTo($today) || $reportDate->equalTo($yesterday))
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', $today->toDateString()) == $report->report_date ? 'selected' : '' }}>
                                    
                                    {{-- Show date in Jalali format --}}
                                    {{ Jalalian::fromDateTime($report->report_date)->format('%d %B %Y') }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>


                    <!-- Excel-like Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered text-center" id="salesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>نام مشتری</th>
                                    <th>محصول</th>
                                    <th>فروش (متر مکعب)</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>
                                    <select name="sales[0][customer_name]" class="form-control" required>
                                        <option value="">انتخاب مشتری</option>
                                        @foreach(\App\Models\DailyCustomer::all() as $customer)
                                            <option value="{{ $customer->name }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            
                                <td>
                                        <select name="sales[0][product]" class="form-control" required>
                                            <option value="بتن">بتن</option>
                                        </select>
                                    </td>
                                    <td><input type="number" step="0.01" name="sales[0][sale]" class="form-control" required></td>
                                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">حذف</button></td>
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

    function addRow() {
        const table = document.getElementById('salesTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        
        row.innerHTML = `
            <td><input type="text" name="sales[${rowIndex}][customer_name]" class="form-control" required></td>
            <td>
                <select name="sales[${rowIndex}][product]" class="form-control" required>
                    <option value="">-- انتخاب کنید --</option>
                    <option value="بتن">بتن</option>
                    <option value="ماشین آلات">ماشین آلات</option>
                </select>
            </td>
            <td><input type="number" step="0.01" name="sales[${rowIndex}][sale]" class="form-control" required></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">حذف</button></td>
        `;
        rowIndex++;
    }

    function removeRow(button) {
        button.closest('tr').remove();
    }
</script>

@endcomponent
