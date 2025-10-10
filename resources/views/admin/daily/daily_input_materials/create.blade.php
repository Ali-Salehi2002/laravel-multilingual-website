@component('admin.layouts.content', ['title' => 'ایجاد مواد و مصالح ورودی'])
<div class="container my-4" dir="rtl">
    <!-- Header Card -->
    <div class="daily-report-card card border-0 shadow-sm rounded-4 mb-4 text-center p-4">
        <div class="card-body d-flex flex-column align-items-center gap-3">
            <h3 class="fw-bold text-primary mb-1">مواد و مصالح ورودی</h3>

            <!-- Create Button -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                <a href="{{ route('daily-input-materials.index') }}" 
                   class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm fw-semibold daily-report-btn">
                    <i class="bi bi-plus-circle me-1"></i>  لیست گزارش ها 
                </a>
            </div>
        </div>
    </div>
    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>خطا!</strong> لطفاً خطاهای زیر را بررسی کنید:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('daily-input-materials.store') }}" method="POST">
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

        <!-- مواد و مصالح ورودی -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-0 text-center fw-bold fs-5">مواد و مصالح ورودی</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle text-center" id="materialsTable">
                    <thead class="table-light">
                        <tr>
                            <th>تامین‌کننده</th>
                            <th>واحد</th>
                            <th>سرویس</th>
                            <th>نخل تقی</th>
                            <th>شیرینو</th>
                            <th>جمع</th>
                            <th><button type="button" id="addMaterialRow" class="btn btn-sm btn-success px-3">+</button></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="materials[0][supplier_id]" class="form-control" required>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" name="materials[0][unit]" class="form-control" required></td>
                            <td><input type="text" name="materials[0][service_1]" class="form-control"></td>
                            <td><input type="number" name="materials[0][nakhl_taqi_1]" class="form-control calc-material" step="0.01"></td>
                            <td><input type="number" name="materials[0][shirino_1]" class="form-control calc-material" step="0.01"></td>
                            <td><input type="number" name="materials[0][total_1]" class="form-control total-field" readonly></td>
                            <td><button type="button" class="btn btn-sm btn-danger removeRow ">حذف</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- کارکرد کمپرسور و تانکر -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 text-center fw-bold fs-5">کارکرد کمپرسور و تانکر</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle text-center" id="compressorTable">
                    <thead class="table-light">
                        <tr>
                            <th>شرح</th>
                            <th>سرویس</th>
                            <th>مقدار</th>
                            <th>نخل تقی</th>
                            <th>شیرینو</th>
                            <th>جمع</th>
                            <th><button type="button" id="addCompressorRow" class="btn btn-sm btn-success px-3">+</button></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="compressor[0][compressor_tanker]" class="form-control"></td>
                            <td><input type="number" name="compressor[0][service_2]" class="form-control" step="0.01"></td>
                            <td><input type="number" name="compressor[0][quantity]" class="form-control" step="0.01"></td>
                            <td><input type="number" name="compressor[0][nakhl_taqi_2]" class="form-control calc-compressor" step="0.01"></td>
                            <td><input type="number" name="compressor[0][shirino_2]" class="form-control calc-compressor" step="0.01"></td>
                            <td><input type="number" name="compressor[0][total_2]" class="form-control total-field" readonly></td>
                            <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-5 rounded-pill">ذخیره</button>
        </div>
    </form>
</div>

<script>
let materialIndex = 1;
let compressorIndex = 1;

// Add material row
document.getElementById('addMaterialRow').addEventListener('click', () => {
    const tbody = document.querySelector('#materialsTable tbody');
    tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td>
                <select name="materials[${materialIndex}][supplier_id]" class="form-control" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="materials[${materialIndex}][unit]" class="form-control" required></td>
            <td><input type="text" name="materials[${materialIndex}][service_1]" class="form-control"></td>
            <td><input type="number" name="materials[${materialIndex}][nakhl_taqi_1]" class="form-control calc-material" step="0.01"></td>
            <td><input type="number" name="materials[${materialIndex}][shirino_1]" class="form-control calc-material" step="0.01"></td>
            <td><input type="number" name="materials[${materialIndex}][total_1]" class="form-control total-field" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
        </tr>
    `);
    materialIndex++;
});

// Add compressor row
document.getElementById('addCompressorRow').addEventListener('click', () => {
    const tbody = document.querySelector('#compressorTable tbody');
    tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td><input type="text" name="compressor[${compressorIndex}][compressor_tanker]" class="form-control"></td>
            <td><input type="number" name="compressor[${compressorIndex}][service_2]" class="form-control" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][quantity]" class="form-control" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][nakhl_taqi_2]" class="form-control calc-compressor" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][shirino_2]" class="form-control calc-compressor" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][total_2]" class="form-control total-field" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
        </tr>
    `);
    compressorIndex++;
});

// Remove row
document.addEventListener('click', e => {
    if (e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
    }
});

// Auto-sum materials & compressors
document.addEventListener('input', e => {
    if (e.target.classList.contains('calc-material')) {
        const row = e.target.closest('tr');
        const n = parseFloat(row.querySelector('[name*="nakhl_taqi_1"]').value) || 0;
        const s = parseFloat(row.querySelector('[name*="shirino_1"]').value) || 0;
        row.querySelector('[name*="total_1"]').value = (n + s).toFixed(2);
    }
    if (e.target.classList.contains('calc-compressor')) {
        const row = e.target.closest('tr');
        const n = parseFloat(row.querySelector('[name*="nakhl_taqi_2"]').value) || 0;
        const s = parseFloat(row.querySelector('[name*="shirino_2"]').value) || 0;
        row.querySelector('[name*="total_2"]').value = (n + s).toFixed(2);
    }
});
</script>
<script>
    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "today" });
    }
</script>

@endcomponent
