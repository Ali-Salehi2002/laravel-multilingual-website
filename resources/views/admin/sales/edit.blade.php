@component('admin.layouts.content')

<div class="row justify-content-center" dir="rtl">
    <div class="col-lg-12">
          <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                           <!-- Global quick links -->
                            <a href="{{ url('admin') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill">
                                داشبورد
                            </a>
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @if ($errors->any())
                <div class="bg-danger text-light p-2 rounded mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    </div>

    <div class="d-flex justify-content-center align-items-center">
        <div class="card sale-card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">ویرایش فرصت فروش #{{ $sale->id }}</h3>
            </div>

            <form id="editSaleForm" action="{{ route('sales.update', $sale->id) }}" method="POST" enctype="multipart/form-data" class="sales-form">
                @csrf
                @method('PUT')

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body text-center">
                        <h4 class="mb-5">مرحله ۱: اطلاعات اولیه</h4>

                        <!-- نام شرکت (readonly) -->
                        <div class="group-sale mx-auto">
                            <input type="text" readonly name="company_name" id="company_name" value="{{ old('company_name', $sale->company_name) }}">
                            <label for="company_name">نام شرکت</label>
                        </div>

                        <!-- آدرس -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="address" id="address" value="{{ old('address', $sale->address) }}">
                            <label for="address">آدرس</label>
                        </div>

                        <!-- مسئولین -->
                        <div id="responsibles-wrapper" class="mx-auto">
                            @php $responsibleIndex = 0; @endphp
                            @foreach(old('responsibles', $sale->responsibles) as $responsible)
                                <div class="responsible-item mb-3 p-3 border rounded d-flex flex-wrap gap-2 align-items-center">
                                    <div class="group-sale flex-grow-1 min-w-150">
                                        <input type="text" name="responsibles[{{ $responsibleIndex }}][responsible_name]" value="{{ $responsible['responsible_name'] }}" required>
                                        <label>نام مسئول</label>
                                    </div>
                                    <div class="group-sale flex-grow-1 min-w-150">
                                        <input type="tel" name="responsibles[{{ $responsibleIndex }}][phone]" value="{{ $responsible['phone'] }}" dir="rtl" required>
                                        <label>شماره تماس</label>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-responsible mt-2 mt-md-0">حذف</button>
                                </div>
                                @php $responsibleIndex++; @endphp
                            @endforeach
                        </div>

                        <button type="button" id="add-responsible" class="btn btn-outline-primary mt-3">
                            افزودن مسئول دیگر
                        </button>
                    </div>
                </div>


                <!-- STEP 2 - products (editable, can add/remove rows) -->
                <div class="step d-none" id="step-2">
                    <div class="card-body">
                        <h4 class="mb-3">جزئیات محصول</h4>

                        <div class="table-responsive product-table-wrapper">
                            <table class="product-table table table-bordered align-middle text-center" id="productTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>حذف</th>
                                        <th>ردیف</th>
                                        <th>نام محصول</th>
                                        <th>مقدار</th>
                                        <th>قیمت واحد</th>
                                        <th>مبلغ کل</th>
                                    </tr>
                                </thead>

                                <tbody id="productFormsContainer">
                                    @if($sale->products && $sale->products->count())
                                        @foreach($sale->products as $i => $p)
                                            <tr class="product-form">
                                                <td data-label="حذف" class="text-end">
                                                    <button type="button" class="btn btn-sm btn-danger removeProductBtn">✖</button>
                                                </td>
                                                <td data-label="ردیف" class="product-number">{{ $i + 1 }}</td>

                                                <td data-label="نام محصول">
                                                    <select name="requested_products[]" class="form-select product-select no-arrow">
                                                        <option value="">انتخاب محصول...</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                                                {{ (int)$product->id === (int)$p->requested_product ? 'selected' : '' }}>
                                                                {{ $product->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                                <td data-label="مقدار">
                                                    <input type="number" name="volume[]" class="form-control volume-input"
                                                        value="{{ $p->volume }}" placeholder="مثال: 500">
                                                </td>

                                                <td data-label="قیمت واحد">
                                                    <input type="number" name="unit_price[]" class="form-control unit-price"
                                                        value="{{ $p->unit_price }}" placeholder="0">
                                                </td>

                                                <td data-label="مبلغ کل" class="row-total">
                                                    {{ number_format(($p->volume ?? 0) * ($p->unit_price ?? 0)) }}
                                                </td>

                                            </tr>
                                        @endforeach
                                    @else
                                        {{-- fallback empty row --}}
                                        <tr class="product-form">
                                            <td data-label="ردیف" class="product-number">1</td>
                                            <td data-label="نام محصول">
                                                <select name="requested_products[]" class="form-select product-select no-arrow">
                                                    <option value="">انتخاب محصول...</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                            {{ $product->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td data-label="مقدار">
                                                <input type="number" name="volume[]" class="form-control volume-input" placeholder="مثال: 500">
                                            </td>
                                            <td data-label="قیمت واحد">
                                                <input type="number" name="unit_price[]" class="form-control unit-price" placeholder="0">
                                            </td>
                                            <td data-label="مبلغ کل" class="row-total">0</td>
                                            <td data-label="حذف" class="text-end">
                                                <button type="button" class="btn btn-sm btn-danger removeProductBtn">✖</button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end fw-bold">جمع کل</td>
                                        <td id="grandTotal" class="fw-bold">
                                            {{ number_format($sale->total_price ?? 0) }}
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- hidden total input (important for saving total price) -->
                            <input type="hidden" name="total_price" id="totalPriceInput"
                                value="{{ old('total_price', $sale->total_price ?? 0) }}">
                        </div>

                        <button type="button" class="btn btn-success mt-3" id="addProductBtn">➕ افزودن محصول جدید</button>

                        <!-- template for JS adding new rows -->
                        <template id="productFormTemplate">
                            <tr class="product-form">
                                <td data-label="حذف" class="text-end">
                                    <button type="button" class="btn btn-sm btn-danger removeProductBtn">✖</button>
                                </td>
                                <td data-label="ردیف" class="product-number">__INDEX__</td>
                                <td data-label="نام محصول">
                                    <select name="requested_products[]" class="form-select product-select no-arrow">
                                        <option value="">انتخاب محصول...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td data-label="مقدار">
                                    <input type="number" name="volume[]" class="form-control volume-input">
                                </td>
                                <td data-label="قیمت واحد">
                                    <input type="number" name="unit_price[]" class="form-control unit-price">
                                </td>
                                <td data-label="مبلغ کل" class="row-total">0</td>
                            </tr>
                        </template>
                    </div>
                </div>


                <!-- STEP 3 - negotiations -->
                <div class="step d-none" id="step-3">
                    <div class="card-body text-center">
                        <h4 class="mb-5">مذاکرات</h4>

                        <div class="row g-4 justify-content-center">
                            <!-- نحوه شروع مذاکره -->
                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <select name="negotiation_start" id="negotiation_start" class="form-select">
                                        <option value="">انتخاب کنید...</option>
                                        <option value="تماس ورودی" {{ old('negotiation_start', $sale->negotiation_start) == 'تماس ورودی' ? 'selected' : '' }}>تماس ورودی</option>
                                        <option value="تماس خروجی" {{ old('negotiation_start', $sale->negotiation_start) == 'تماس خروجی' ? 'selected' : '' }}>تماس خروجی</option>
                                        <option value="حضوری" {{ old('negotiation_start', $sale->negotiation_start) == 'حضوری' ? 'selected' : '' }}>حضوری</option>
                                        <option value="سایت" {{ old('negotiation_start', $sale->negotiation_start) == 'سایت' ? 'selected' : '' }}>سایت</option>
                                        <option value="سایر" {{ old('negotiation_start', $sale->negotiation_start) == 'سایر' ? 'selected' : '' }}>سایر</option>
                                    </select>
                                    <label for="negotiation_start">نحوه شروع مذاکره</label>
                                </div>
                            </div>

                            <!-- مذاکره اصلی -->
                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <input type="text" name="main_negotiation" id="main_negotiation" placeholder=" "
                                        value="{{ old('main_negotiation', $sale->main_negotiation) }}">
                                    <label for="main_negotiation">خلاصه مذاکره</label>
                                </div>
                            </div>

                            @php
                                $editNextNegotiationDate = old('next_negotiation_date',
                                    $sale->next_negotiation_date
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d')
                                        : ''
                                );

                                // If old() is Gregorian (Y-m-d), convert back to Jalali
                                if ($editNextNegotiationDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $editNextNegotiationDate)) {
                                    try {
                                        $editNextNegotiationDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($editNextNegotiationDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {
                                        // leave it unchanged if parsing fails
                                    }
                                }
                            @endphp

                            <!-- تاریخ پیگیری بعدی -->
                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <input data-jdp
                                        data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                        name="next_negotiation_date" id="next_negotiation_date"
                                        value="{{ $editNextNegotiationDate }}">
                                    <label for="next_negotiation_date">تاریخ پیگیری بعدی</label>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- FOLLOWUPS -->
                <div class="step d-none" id="step-4">
                    <div class="card-body">
                        <h4 class="mb-3">پیگیری‌ها</h4>

                        @forelse($sale->followups as $i => $f)
                            <div class="card mb-3 p-3">
                            
                            <!-- Hidden ID -->
                            <input type="hidden" name="existing_followups[{{ $i }}][id]" value="{{ $f->id }}">
                            
                            <div class="mb-2">
                                    <h5 class="mb-0">پیگیری {{ $i + 1 }}</h5>
                                </div>
                                <!-- Next followup date (editable) -->
                                @php
                                $oldNextFollowupDate = old("existing_followups.$i.next_followup_date",
                                    $f->next_followup_date
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d')
                                        : ''
                                );

                                // Convert Gregorian (Y-m-d) back to Jalali (Y/m/d)
                                if ($oldNextFollowupDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $oldNextFollowupDate)) {
                                    try {
                                        $oldNextFollowupDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($oldNextFollowupDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {
                                        // leave unchanged if parsing fails
                                    }
                                }
                            @endphp

                            <div class="group-sale mx-auto">
                                <input data-jdp class="form-control"
                                    name="existing_followups[{{ $i }}][next_followup_date]"
                                    value="{{ $oldNextFollowupDate }}">
                                <label>تاریخ پیگیری بعدی</label>
                            </div>


                                <!-- Followup text (editable) -->
                                <div class="group-sale mx-auto">
                                    <textarea name="existing_followups[{{ $i }}][followup_text]" class="form-control" rows="3">{{ old("existing_followups.$i.followup_text", $f->followup_text) }}</textarea>
                                    <label>یادداشت پیگیری</label>
                                </div>

                            </div>
                        @empty
                            <div class="alert alert-secondary">هیچ پیگیری‌ای ثبت نشده است.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Navigation footer -->
                <div class="card-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
                    <!-- Left buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="button" class="btn btn-outline-secondary w-100" id="prevBtn">قبلی</button>
                        <button type="button" class="btn btn-primary w-100" id="nextBtn">بعدی</button>
                    </div>

                    <!-- Right buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-2 mt-2 mt-sm-0">
                        <a href="{{ route('sales.index', $sale->id) }}" class="btn btn-secondary w-100">انصراف</a>
                        <button type="submit" class="btn btn-success w-100" id="submitBtn">ذخیره تغییرات</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    // Multi-step
    let currentStep = 1;
    const totalSteps = 4;
    function showStep(step) {
        document.querySelectorAll('.step').forEach(el => el.classList.add('d-none'));
        document.getElementById('step-' + step).classList.remove('d-none');
        document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-block';
        document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'inline-block';
    }
    document.getElementById('nextBtn').addEventListener('click', () => { if (currentStep < totalSteps) { currentStep++; showStep(currentStep); } });
    document.getElementById('prevBtn').addEventListener('click', () => { if (currentStep > 1) { currentStep--; showStep(currentStep); } });
    showStep(currentStep);

    // jalali datepickers (reuse)
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });

    // Select2 for reasons (if present on this page)
    $(document).ready(function() {
        if ($('#reason').length) {
            $('#reason').select2({
                tags: true,
                placeholder: "انتخاب یا وارد کردن دلیل...",
                allowClear: true,
                width: '100%'
            });

            const selectedReason = $('#reason').val();
            if (selectedReason) {
                $('#reason').val(selectedReason).trigger('change');
            }
        }

        // show/hide reason area based on final_result (if present)
        $('#final_result').on('change', function() {
            if ($(this).val() === 'lost') {
                $('#reason_field').show();
            } else {
                $('#reason_field').hide();
            }
        });
    });

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

    function floatLabels() {
        document.querySelectorAll('.group-sale').forEach(function(wrap) {
            const ctrl = wrap.querySelector('input, select, textarea');
            if (!ctrl) return;
            // add filled class if value exists
            if ((ctrl.value || '').trim() !== '') wrap.classList.add('filled');

            // events to toggle filled state
            ctrl.addEventListener('input', function() {
                wrap.classList.toggle('filled', this.value.trim() !== '');
            });
            ctrl.addEventListener('change', function() {
                wrap.classList.toggle('filled', this.value.trim() !== '');
            });
            ctrl.addEventListener('focus', function() {
                wrap.classList.add('focus-within');
            });
            ctrl.addEventListener('blur', function() {
                wrap.classList.remove('focus-within');
            });
        });
    }

    floatLabels();

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('productFormsContainer');
    const addBtn = document.getElementById('addProductBtn');
    const tpl = document.getElementById('productFormTemplate');

    // helper: parse numbers (strip commas + Persian digits -> return Number)
    function parseNumber(v) {
        if (v === null || v === undefined) return 0;
        let s = String(v).trim();
        if (s === '') return 0;
        // convert Persian/Arabic digits to latin
        const persianMap = { '۰':'0','۱':'1','۲':'2','۳':'3','۴':'4','۵':'5','۶':'6','۷':'7','۸':'8','۹':'9' };
        s = s.replace(/[۰-۹]/g, ch => persianMap[ch]);
        // remove anything except digits, dot and minus
        s = s.replace(/[^0-9\.\-]/g, '');
        const n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    }

    function updateIndexes() {
        container.querySelectorAll('.product-form').forEach((row, i) => {
            const idxEl = row.querySelector('.product-number');
            if (idxEl) idxEl.textContent = i + 1;
        });
    }

    function calculateTotalPrice() {
        let total = 0;
        container.querySelectorAll('.product-form').forEach(form => {
            const volInput = form.querySelector('[name="volume[]"]');
            const priceInput = form.querySelector('[name="unit_price[]"]');

            const volume = parseNumber(volInput?.value);
            const unitPrice = parseNumber(priceInput?.value);

            const rowTotal = volume * unitPrice;
            const rowTotalEl = form.querySelector('.row-total');
            if (rowTotalEl) rowTotalEl.textContent = rowTotal ? rowTotal.toLocaleString() : '0';
            total += rowTotal;
        });

        const grandEl = document.getElementById('grandTotal');
        if (grandEl) grandEl.textContent = total ? total.toLocaleString() : '0';

        const totalInput = document.getElementById('totalPriceInput');
        if (totalInput) totalInput.value = total;
    }

    // initial fix for any prefilled unit-price values that may contain commas:
    container.querySelectorAll('input.unit-price').forEach(inp => {
        // normalize to raw number (remove commas) keeping value numeric string
        const n = parseNumber(inp.value);
        inp.value = n || '';
    });

    // delegate all clicks (add, remove, edit price)
    document.addEventListener('click', function (e) {
        const addBtnClicked = e.target.closest && e.target.closest('#addProductBtn');
        if (addBtnClicked) {
            if (!tpl) {
                console.error('productFormTemplate not found');
                return;
            }
            const clone = tpl.content.cloneNode(true);
            container.appendChild(clone);

            // Make sure newly appended row has correct initial button text/state
            const newRow = container.querySelector('.product-form:last-child');
            if (newRow) {
                const editBtn = newRow.querySelector('.editUnitPriceBtn');
                const priceInput = newRow.querySelector('input.unit-price');
                if (editBtn && priceInput) {
                    editBtn.textContent = 'تغییر قیمت';
                    editBtn.classList.remove('btn-success');
                    editBtn.classList.add('btn-outline-warning');
                    priceInput.readOnly = true;
                    priceInput.value = priceInput.value ? parseNumber(priceInput.value) : '';
                }
            }

            updateIndexes();
            calculateTotalPrice();
            return;
        }

        const removeBtn = e.target.closest && e.target.closest('.removeProductBtn');
        if (removeBtn) {
            const row = removeBtn.closest('.product-form');
            if (row) row.remove();
            updateIndexes();
            calculateTotalPrice();
            return;
        }

        const editBtn = e.target.closest && e.target.closest('.editUnitPriceBtn');
        if (editBtn) {
            const btn = editBtn;
            const input = btn.closest('.input-group').querySelector('input.unit-price');
            if (!input) return;
            input.readOnly = !input.readOnly;
            if (!input.readOnly) {
                // enabling edit
                input.focus();
                btn.textContent = 'تایید';
                btn.classList.remove('btn-outline-warning');
                btn.classList.add('btn-success');
            } else {
                // disabling edit -> normalize and recalc totals
                btn.textContent = 'تغییر قیمت';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-warning');
                // normalize input value to numeric string (strip commas/persian digits)
                const n = parseNumber(input.value);
                input.value = n || '';
                calculateTotalPrice();
            }
            return;
        }
    });

    // handle input and change events (delegated)
    document.addEventListener('input', function (e) {
        if (e.target.matches('[name="volume[]"], [name="unit_price[]"]')) {
            // when user types unit price or volume, keep raw value and recalc
            const n = parseNumber(e.target.value);
            // do not format the input (so submission is clean); keep numeric string
            e.target.value = e.target.value === '' ? '' : (isNaN(n) ? '' : String(n));
            calculateTotalPrice();
        }
    });

    document.addEventListener('change', function (e) {
        // product selected -> set unit price from data-price (raw number)
        if (e.target.matches('.product-select')) {
            const sel = e.target;
            const opt = sel.options[sel.selectedIndex];
            const price = opt ? parseNumber(opt.getAttribute('data-price') || 0) : 0;
            const row = sel.closest('.product-form');
            const priceInput = row ? row.querySelector('input.unit-price') : null;
            if (priceInput) {
                priceInput.value = price || '';
            }
            calculateTotalPrice();
        }
    });

    // ensure prefilled rows indexes & totals are correct
    updateIndexes();
    calculateTotalPrice();
});
</script>
<script>
document.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        let target = event.target;

        // Allow enter only in textarea
        if (target.tagName.toLowerCase() !== "textarea") {
            event.preventDefault();
        }
    }
});
</script>
<script>
    let responsibleIndex = {{ $responsibleIndex ?? 0 }};

    // Add new responsible
    document.getElementById('add-responsible').addEventListener('click', function () {
        const wrapper = document.getElementById('responsibles-wrapper');

        const newItem = document.createElement('div');
        newItem.classList.add('responsible-item', 'mb-3', 'p-3', 'border', 'rounded', 'd-flex', 'flex-wrap', 'gap-2', 'align-items-center');

        newItem.innerHTML = `
            <div class="group-sale flex-grow-1 min-w-150">
                <input type="text" name="responsibles[${responsibleIndex}][responsible_name]" placeholder="" required>
                <label>نام مسئول</label>
            </div>
            <div class="group-sale flex-grow-1 min-w-150">
                <input type="tel" name="responsibles[${responsibleIndex}][phone]" placeholder="" dir="rtl" required>
                <label>شماره تماس</label>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-responsible mt-2 mt-md-0">حذف</button>
        `;

        wrapper.appendChild(newItem);
        responsibleIndex++;
    });

    // Remove responsible (but keep at least 1)
    document.getElementById('responsibles-wrapper').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-responsible')) {
            const items = document.querySelectorAll('#responsibles-wrapper .responsible-item');
            if (items.length > 1) {
                e.target.closest('.responsible-item').remove();
            } else {
                alert('حداقل یک مسئول باید وجود داشته باشد');
            }
        }
    });
</script>

@endcomponent
