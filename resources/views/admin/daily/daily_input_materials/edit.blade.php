@component('admin.layouts.content', ['title' => 'ویرایش مواد و مصالح ورودی'])
<div class="container my-4" dir="rtl">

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

    <form action="{{ route('daily-input-materials.update', $dailyReport->id) }}" method="POST">
        @csrf
        @method('PUT')

        @php
            // prepare old-vs-existing arrays & counts for JS
            $oldMaterials = old('materials', null);
            $oldCompressor = old('compressor', null);

            if ($oldMaterials !== null) {
                $materialsList = $oldMaterials;
                $materialsCount = count($oldMaterials);
            } else {
                $materialsList = $materials ?? collect([]);
                $materialsCount = is_countable($materialsList) ? count($materialsList) : $materialsList->count();
            }

            if ($oldCompressor !== null) {
                $compressorList = $oldCompressor;
                $compressorCount = count($oldCompressor);
            } else {
                $compressorList = $compressors ?? collect([]);
                $compressorCount = is_countable($compressorList) ? count($compressorList) : $compressorList->count();
            }
        @endphp

        <!-- Date Picker -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <label for="report_date" class="form-label fw-semibold">تاریخ گزارش</label>
                <input type="text" class="form-control text-center rounded-pill shadow-sm-sm"
                    data-jdp data-jdp-min-date="1404/07/01"
                    name="report_date" required id="report_date"
                    value="{{ old('report_date', \Morilog\Jalali\Jalalian::fromDateTime($dailyReport->report_date)->format('Y/m/d')) }}">
            </div>
        </div>

        {{-- container for deleted ids --}}
        <div id="deletedInputsContainer"></div>

        <!-- مواد و مصالح ورودی -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-0 text-center fw-bold fs-5">مواد و مصالح وروری</div>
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
                        {{-- Render rows: prefer old() values, otherwise DB models --}}
                        @if(is_array($materialsList) || $materialsList instanceof \Illuminate\Support\Collection)
                            @foreach($materialsList as $i => $mat)
                                @php
                                    // When from DB model, fields are properties; when from old input, it's array
                                    $isOld = $oldMaterials !== null;
                                    $id = $isOld ? ($mat['id'] ?? null) : ($mat->id ?? null);
                                    $supplier_id = $isOld ? ($mat['supplier_id'] ?? '') : ($mat->supplier_id ?? '');
                                    $unit = $isOld ? ($mat['unit'] ?? '') : ($mat->unit ?? '');
                                    $service_1 = $isOld ? ($mat['service_1'] ?? '') : ($mat->service_1 ?? '');
                                    $nakhl_taqi_1 = $isOld ? ($mat['nakhl_taqi_1'] ?? '') : ($mat->nakhl_taqi_1 ?? '');
                                    $shirino_1 = $isOld ? ($mat['shirino_1'] ?? '') : ($mat->shirino_1 ?? '');
                                    $total_1 = (float)($nakhl_taqi_1 ?? 0) + (float)($shirino_1 ?? 0);
                                @endphp
                                <tr data-existing-id="{{ $id ?? '' }}">
                                    @if($id)
                                        <input type="hidden" name="materials[{{ $i }}][id]" value="{{ $id }}">
                                    @endif
                                    <td>
                                        <select name="materials[{{ $i }}][supplier_id]" class="form-control" required>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}"
                                                    {{ (string)old("materials.$i.supplier_id", $supplier_id) === (string)$supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="text" name="materials[{{ $i }}][unit]" class="form-control" required value="{{ old("materials.$i.unit", $unit) }}"></td>
                                    <td><input type="text" name="materials[{{ $i }}][service_1]" class="form-control" value="{{ old("materials.$i.service_1", $service_1) }}"></td>
                                    <td><input type="number" name="materials[{{ $i }}][nakhl_taqi_1]" class="form-control calc-material" step="0.01" value="{{ old("materials.$i.nakhl_taqi_1", $nakhl_taqi_1) }}"></td>
                                    <td><input type="number" name="materials[{{ $i }}][shirino_1]" class="form-control calc-material" step="0.01" value="{{ old("materials.$i.shirino_1", $shirino_1) }}"></td>
                                    <td><input type="number" name="materials[{{ $i }}][total_1]" class="form-control total-field" readonly value="{{ number_format($total_1, 2, '.', '') }}"></td>
                                    <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
                                </tr>
                            @endforeach
                        @endif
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
                        @if(is_array($compressorList) || $compressorList instanceof \Illuminate\Support\Collection)
                            @foreach($compressorList as $i => $cmp)
                                @php
                                    $isOldCmp = $oldCompressor !== null;
                                    $cid = $isOldCmp ? ($cmp['id'] ?? null) : ($cmp->id ?? null);
                                    $compressor_tanker = $isOldCmp ? ($cmp['compressor_tanker'] ?? '') : ($cmp->compressor_tanker ?? '');
                                    $service_2 = $isOldCmp ? ($cmp['service_2'] ?? '') : ($cmp->service_2 ?? '');
                                    $quantity = $isOldCmp ? ($cmp['quantity'] ?? '') : ($cmp->quantity ?? '');
                                    $nakhl_taqi_2 = $isOldCmp ? ($cmp['nakhl_taqi_2'] ?? '') : ($cmp->nakhl_taqi_2 ?? '');
                                    $shirino_2 = $isOldCmp ? ($cmp['shirino_2'] ?? '') : ($cmp->shirino_2 ?? '');
                                    $total_2 = (float)($nakhl_taqi_2 ?? 0) + (float)($shirino_2 ?? 0);
                                @endphp
                                <tr data-existing-id="{{ $cid ?? '' }}">
                                    @if($cid)
                                        <input type="hidden" name="compressor[{{ $i }}][id]" value="{{ $cid }}">
                                    @endif
                                    <td><input type="text" name="compressor[{{ $i }}][compressor_tanker]" class="form-control" value="{{ old("compressor.$i.compressor_tanker", $compressor_tanker) }}"></td>
                                    <td><input type="number" name="compressor[{{ $i }}][service_2]" class="form-control" step="0.01" value="{{ old("compressor.$i.service_2", $service_2) }}"></td>
                                    <td><input type="number" name="compressor[{{ $i }}][quantity]" class="form-control" step="0.01" value="{{ old("compressor.$i.quantity", $quantity) }}"></td>
                                    <td><input type="number" name="compressor[{{ $i }}][nakhl_taqi_2]" class="form-control calc-compressor" step="0.01" value="{{ old("compressor.$i.nakhl_taqi_2", $nakhl_taqi_2) }}"></td>
                                    <td><input type="number" name="compressor[{{ $i }}][shirino_2]" class="form-control calc-compressor" step="0.01" value="{{ old("compressor.$i.shirino_2", $shirino_2) }}"></td>
                                    <td><input type="number" name="compressor[{{ $i }}][total_2]" class="form-control total-field" readonly value="{{ number_format($total_2, 2, '.', '') }}"></td>
                                    <td><button type="button" class="btn btn-sm btn-danger removeRow">حذف</button></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-5 rounded-pill">به‌روزرسانی</button>
        </div>
    </form>
</div>

<script>
    // initialize indices based on server-side counts
    let materialIndex = {{ $materialsCount }};
    let compressorIndex = {{ $compressorCount }};

    // utility to build supplier options (server-rendered)
    const supplierOptionsHTML = `@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach`;

    // Add material row
    document.getElementById('addMaterialRow').addEventListener('click', () => {
        const tbody = document.querySelector('#materialsTable tbody');
        tbody.insertAdjacentHTML('beforeend', `
            <tr>
                <td>
                    <select name="materials[${materialIndex}][supplier_id]" class="form-control" required>
                        ${supplierOptionsHTML}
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

    // Remove row (and if existing, record deleted id)
    document.addEventListener('click', e => {
        if (e.target.classList.contains('removeRow')) {
            const tr = e.target.closest('tr');
            const existingId = tr.dataset.existingId;
            if (existingId && existingId !== '') {
                // Determine whether it's a material or compressor by searching for input names
                if (tr.querySelector('[name^="materials"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'materials_deleted[]';
                    input.value = existingId;
                    document.getElementById('deletedInputsContainer').appendChild(input);
                } else if (tr.querySelector('[name^="compressor"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'compressor_deleted[]';
                    input.value = existingId;
                    document.getElementById('deletedInputsContainer').appendChild(input);
                }
            }
            tr.remove();
        }
    });

    // Auto-sum materials & compressors
    document.addEventListener('input', e => {
        if (e.target.classList.contains('calc-material')) {
            const row = e.target.closest('tr');
            const nEl = row.querySelector('[name*="nakhl_taqi_1"]');
            const sEl = row.querySelector('[name*="shirino_1"]');
            const n = parseFloat(nEl?.value) || 0;
            const s = parseFloat(sEl?.value) || 0;
            const totalEl = row.querySelector('[name*="total_1"]');
            if (totalEl) totalEl.value = (n + s).toFixed(2);
        }
        if (e.target.classList.contains('calc-compressor')) {
            const row = e.target.closest('tr');
            const nEl = row.querySelector('[name*="nakhl_taqi_2"]');
            const sEl = row.querySelector('[name*="shirino_2"]');
            const n = parseFloat(nEl?.value) || 0;
            const s = parseFloat(sEl?.value) || 0;
            const totalEl = row.querySelector('[name*="total_2"]');
            if (totalEl) totalEl.value = (n + s).toFixed(2);
        }
    });
</script>

<script>
    // datepicker init (preserve the same behavior as create)
    if (typeof jalaliDatepicker !== 'undefined') {
        jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "today" });
    }
</script>

@endcomponent
