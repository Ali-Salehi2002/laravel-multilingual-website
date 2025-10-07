@component('admin.layouts.content', ['title' => 'ایجاد مواد و مصالح ورودی'])
<div class="container" dir="rtl">
    <form action="{{ route('daily-input-materials.store') }}" method="POST">
        @csrf

        {{-- گزارش روزانه --}}
        <div class="mb-3">
            <label class="form-label">گزارش روزانه</label>
            <select name="daily_report_id" class="form-control" required>
                @foreach($reports as $report)
                    <option value="{{ $report->id }}">{{ $report->id }} - {{ $report->title ?? '' }}</option>
                @endforeach
            </select>
        </div>

        {{-- مواد و مصالح ورودی --}}
        <h4 class="mt-4">مواد و مصالح ورودی</h4>
        <table class="table table-bordered" id="materialsTable">
            <thead>
                <tr>
                    <th>تامین‌کننده</th>
                    <th>واحد</th>
                    <th>سرویس</th>
                    <th>نخل تقی</th>
                    <th>شیرینو</th>
                    <th><button type="button" id="addMaterialRow" class="btn btn-sm btn-success">افزودن ردیف</button></th>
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
                    <td><input type="number" name="materials[0][nakhl_taqi_1]" class="form-control" step="0.01"></td>
                    <td><input type="number" name="materials[0][shirino_1]" class="form-control" step="0.01"></td>
                    <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
                </tr>
            </tbody>
        </table>

        {{-- کارکرد کمپرسور و تانکر --}}
        <h4 class="mt-4">کارکرد کمپرسور و تانکر</h4>
        <table class="table table-bordered" id="compressorTable">
            <thead>
                <tr>
                    <th>کمپرسور و تانکر</th>
                    <th>سرویس ۲</th>
                    <th>مقدار</th>
                    <th>نخل تقی</th>
                    <th>شیرینو</th>
                    <th><button type="button" id="addCompressorRow" class="btn btn-sm btn-success">افزودن ردیف</button></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="compressor[0][compressor_tanker]" class="form-control"></td>
                    <td><input type="number" name="compressor[0][service_2]" class="form-control" step="0.01"></td>
                    <td><input type="number" name="compressor[0][quantity]" class="form-control" step="0.01"></td>
                    <td><input type="number" name="compressor[0][nakhl_taqi_2]" class="form-control" step="0.01"></td>
                    <td><input type="number" name="compressor[0][shirino_2]" class="form-control" step="0.01"></td>
                    <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
                </tr>
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary mt-3">ذخیره</button>
    </form>
</div>

<script>
let materialIndex = 1;
let compressorIndex = 1;

document.getElementById('addMaterialRow').addEventListener('click', function() {
    let tbody = document.querySelector('#materialsTable tbody');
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
            <td><input type="number" name="materials[${materialIndex}][nakhl_taqi_1]" class="form-control" step="0.01"></td>
            <td><input type="number" name="materials[${materialIndex}][shirino_1]" class="form-control" step="0.01"></td>
            <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
        </tr>
    `);
    materialIndex++;
});

document.getElementById('addCompressorRow').addEventListener('click', function() {
    let tbody = document.querySelector('#compressorTable tbody');
    tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td><input type="text" name="compressor[${compressorIndex}][compressor_tanker]" class="form-control"></td>
            <td><input type="number" name="compressor[${compressorIndex}][service_2]" class="form-control" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][quantity]" class="form-control" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][nakhl_taqi_2]" class="form-control" step="0.01"></td>
            <td><input type="number" name="compressor[${compressorIndex}][shirino_2]" class="form-control" step="0.01"></td>
            <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
        </tr>
    `);
    compressorIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
    }
});
</script>
@endcomponent
