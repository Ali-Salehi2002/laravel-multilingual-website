@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 rounded">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">ویرایش فرصت فروش</h3>
            </div>

            <form id="multiStepForm" action="{{ route('sales.update', $sale->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۱: اطلاعات اولیه</h4>

                        <div class="form-group">
                            <label for="company_name" class="col-sm-2 control-label m-2">نام شرکت</label>
                            <input type="text" name="company_name" id="company_name" class="form-control" 
                                value="{{ old('company_name', $sale->company_name) }}" placeholder="نام شرکت را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="responsible_name" class="col-sm-2 control-label m-2">نام مسئول</label>
                            <input type="text" name="responsible_name" id="responsible_name" class="form-control" 
                                value="{{ old('responsible_name', $sale->responsible_name) }}" placeholder="نام مسئول پروژه را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="address" class="col-sm-2 control-label m-2">آدرس</label>
                            <input type="text" name="address" id="address" class="form-control" 
                                value="{{ old('address', $sale->address) }}" placeholder="آدرس را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="phone" class="col-sm-2 control-label m-2">شماره تماس</label>
                            <input type="tel" name="phone" id="phone" class="form-control" 
                                value="{{ old('phone', $sale->phone) }}" placeholder="شماره تماس را وارد کنید">
                        </div>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="step d-none" id="step-2">
                    <div class="card-body">
                        <h4 class="mb-3">جزئیات محصول</h4>

                        <div id="productFormsContainer">
                            @forelse($sale->products as $index => $product)
                                <div class="product-form card shadow-sm mb-4 border-0 rounded-3">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 product-number fw-bold text-primary">محصول {{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger removeProductBtn">
                                            <i class="fas fa-trash-alt"></i> حذف
                                        </button>
                                    </div>

                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">محصول درخواستی</label>
                                                <select name="requested_products[]" class="form-select product-select">
                                                    <option value="">انتخاب محصول...</option>
                                                    @foreach($products as $p)
                                                        <option value="{{ $p->id }}"
                                                            {{ (old('requested_products.'.$index, $product->requested_product) == $p->id) ? 'selected' : '' }}
                                                            data-price="{{ $p->price }}">
                                                            {{ $p->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">حجم برآوردی</label>
                                                <input type="number" name="estimated_volume[]" class="form-control" value="{{ $product->estimated_volume }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">حجم اعلامی مشتری</label>
                                                <input type="number" name="client_volume[]" class="form-control" value="{{ $product->client_volume }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">قیمت واحد</label>
                                                <div class="input-group">
                                                    <input type="number" name="unit_price[]" class="form-control unit-price"
                                                        value="{{ old('unit_price.'.$index, $product->unit_price) }}" readonly>
                                                    <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                {{-- If no product exists, show one empty card --}}
                                <div class="product-form card shadow-sm mb-4 border-0 rounded-3">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 product-number fw-bold text-primary">محصول 1</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger removeProductBtn">
                                            <i class="fas fa-trash-alt"></i> حذف
                                        </button>
                                    </div>

                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">محصول درخواستی</label>
                                                <select name="requested_products[]" class="form-select product-select">
                                                    <option value="">انتخاب محصول...</option>
                                                    @foreach($products as $p)
                                                        <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">حجم برآوردی</label>
                                                <input type="number" name="estimated_volume[]" class="form-control" value="">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">حجم اعلامی مشتری</label>
                                                <input type="number" name="client_volume[]" class="form-control" value="">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">قیمت واحد</label>
                                                <div class="input-group">
                                                    <input type="number" name="unit_price[]" class="form-control unit-price" value="" readonly>
                                                    <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <button type="button" class="btn btn-success mt-3" id="addProductBtn">
                            <i class="fas fa-plus"></i> افزودن محصول جدید
                        </button>

                        {{-- 🔹 Hidden template --}}
                        <template id="productFormTemplate">
                            <div class="product-form card shadow-sm mb-4 border-0 rounded-3">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 product-number fw-bold text-primary">محصول __INDEX__</h6>
                                    <button type="button" class="btn btn-sm btn-outline-danger removeProductBtn">
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </div>

                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">محصول درخواستی</label>
                                            <select name="requested_products[]" class="form-select product-select">
                                                <option value="">انتخاب محصول...</option>
                                                @foreach($products as $p)
                                                    <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">حجم برآوردی</label>
                                            <input type="number" name="estimated_volume[]" class="form-control" value="">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">حجم اعلامی مشتری</label>
                                            <input type="number" name="client_volume[]" class="form-control" value="">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">قیمت واحد</label>
                                            <div class="input-group">
                                                <input type="number" name="unit_price[]" class="form-control unit-price" value="" readonly>
                                                <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>


                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="step d-none" id="step-3">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۳: مذاکرات</h4>

                        <div class="form-group">
                            <label>نحوه شروع مذاکره</label>
                            <input type="text" name="negotiation_start" class="form-control" 
                                value="{{ old('negotiation_start', $sale->negotiation_start) }}">
                        </div>

                        <div class="form-group">
                            <label for="negotiation_date">تاریخ مذاکره</label>
                            <input data-jdp
                                data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                data-jdp-max-date="today"
                                data-jdp-only-date
                                name="negotiation_date"
                                id="negotiation_date"
                                class="form-control"
                                value="{{ old('negotiation_date', $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '') }}">
                        </div>

                        <div class="form-group">
                            <label for="next_negotiation_date">تاریخ پیگیری بعدی</label>
                            <input data-jdp
                                data-jdp-min-date="{{ old('negotiation_date', $sale->negotiation_date ?? \Morilog\Jalali\Jalalian::now()->format('Y/m/d')) }}"
                                data-jdp-only-date
                                name="next_negotiation_date"
                                id="next_negotiation_date"
                                class="form-control"
                              value="{{ old('next_negotiation_date', $sale->next_negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') : '') }}">
                        </div>

                        <div class="form-group">
                            <label>مذاکره</label>
                            <input type="text" name="main_negotiation" class="form-control" 
                                value="{{ old('main_negotiation', $sale->main_negotiation) }}">
                        </div>

                        <h5 class="mb-3">پیگیری‌های ثبت‌شده</h5>

                        @forelse($sale->followUps as $i => $followup)
                            <div class="border rounded p-3 mb-3">
                                <h6 class="text-muted">پیگیری {{ $i + 1 }}</h6>

                                <div class="form-group">
                                    <label for="followups[{{ $i }}][next_followup_date]">تاریخ پیگیری بعدی</label>
                                    <input data-jdp
                                        name="followups[{{ $i }}][next_followup_date]"
                                        id="followups_{{ $i }}_next_followup_date"
                                        class="form-control"
                                        value="{{ old("followups.$i.next_followup_date", $followup->next_followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($followup->next_followup_date)->format('Y/m/d') : '') }}">
                                </div>

                                <div class="form-group">
                                    <label for="followups[{{ $i }}][followup_text]">یادداشت پیگیری</label>
                                    <textarea name="followups[{{ $i }}][followup_text]"
                                            id="followups_{{ $i }}_followup_text"
                                            class="form-control"
                                            rows="3">{{ old("followups.$i.followup_text", $followup->followup_text) }}</textarea>
                                </div>

                                <input type="hidden" name="followups[{{ $i }}][id]" value="{{ $followup->id }}">
                            </div>
                        @empty
                            <div class="alert alert-info">هیچ پیگیری برای این فرصت ثبت نشده است.</div>
                        @endforelse

                    </div>
                </div>

                <!-- STEP 4 -->
                <div class="step d-none" id="step-4">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۴: نتیجه نهایی</h4>

                        <div class="form-group">
                            <label class="col-form-label">نتیجه</label>
                            <select name="final_result" id="final_result" class="form-control">
                                <option value="">انتخاب نتیجه...</option>
                                <option value="lost" {{ old('final_result', $sale->final_result ?? '') == 'lost' ? 'selected' : '' }}>فرصت از دست رفته</option>
                                <option value="sold" {{ old('final_result', $sale->final_result ?? '') == 'sold' ? 'selected' : '' }}>منجر به فروش</option>
                            </select>
                        </div>

                        <div class="form-group" id="reason_field">
                            <label class="col-form-label">دلیل</label>
                            <select name="reason" id="reason" style="width: 100%;">
                                <option value="">انتخاب دلیل...</option>
                                @foreach($reasons as $reason)
                                    <option value="{{ $reason }}" {{ old('reason', $sale->reason ?? '') == $reason ? 'selected' : '' }}>
                                        {{ $reason }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mt-3">
                            <label>جمع کل:</label>
                            <div class="alert alert-info" id="totalPriceBox">
                                {{ number_format($sale->total_price) }} تومان
                            </div>
                        </div>
                        <input type="hidden" name="total_price" id="totalPriceInput" value="{{ $sale->total_price ?? 0 }}">
                    </div>
                </div>

                <!-- Navigation -->
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="prevBtn">قبلی</button>
                    <button type="button" class="btn btn-primary" id="nextBtn">بعدی</button>
                    <button type="submit" class="btn btn-success d-none" id="submitBtn">ثبت نهایی</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Multi-step script --}}
<script>
    let currentStep = 1;
    const totalSteps = 4;

    function showStep(step) {
        document.querySelectorAll('.step').forEach(el => el.classList.add('d-none'));
        document.getElementById('step-' + step).classList.remove('d-none');

        // control buttons
        document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-block';
        document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'inline-block';
        document.getElementById('submitBtn').classList.toggle('d-none', step !== totalSteps);
    }

    document.getElementById('nextBtn').addEventListener('click', function() {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        }
    });

    document.getElementById('prevBtn').addEventListener('click', function() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    // init first step
    showStep(currentStep);
</script>
<script>
    // Handle edit unit price for ALL product blocks
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('editUnitPriceBtn')) {
            const btn = e.target;
            const input = btn.closest('.input-group').querySelector('input');

            input.readOnly = !input.readOnly;

            if (!input.readOnly) {
                input.focus();
                btn.textContent = ' تایید ';
                btn.classList.remove('btn-warning');
                btn.classList.add('btn-success');
            } else {
                btn.textContent = 'تغییر قیمت';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-warning');
            }
        }
    });
</script>

<script>
    let productCount = document.querySelectorAll('#productFormsContainer .product-form').length || 0;

    document.getElementById('addProductBtn').addEventListener('click', function() {
        productCount++;

        let template = document.getElementById('productFormTemplate').innerHTML;
        template = template.replace('__INDEX__', productCount);

        let container = document.getElementById('productFormsContainer');
        container.insertAdjacentHTML('beforeend', template);
    });
</script>

<script>
function calculateTotalPrice() {
    let total = 0;

    // Loop through all product forms
    document.querySelectorAll('.product-form').forEach((form, index) => {
        const volume = parseFloat(form.querySelector('[name="estimated_volume[]"]').value) || 0;
        const price = parseFloat(form.querySelector('[name="unit_price[]"]').value) || 0;
        total += volume * price;
    });

    // Update the visible total
    document.getElementById('totalPriceBox').textContent = total.toLocaleString() + ' تومان';

    // Update the hidden input for submission
    document.getElementById('totalPriceInput').value = total;
}

// Recalculate when values change
document.addEventListener('input', function (e) {
    if (e.target.matches('[name="estimated_volume[]"], [name="unit_price[]"]')) {
        calculateTotalPrice();
    }
});

// Initial calc
calculateTotalPrice();
</script>
<script>
document.addEventListener('change', function(e) {
    if (e.target.matches('.product-select')) {
        const select = e.target;
        const selectedOption = select.options[select.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || 0;

        // find the related unit price input in the same product form
        const unitPriceInput = select.closest('.product-form').querySelector('.unit-price');
        unitPriceInput.value = price;
    }
});
</script>
<script>
    jalaliDatepicker.startWatch({
        minDate: "attr",
        maxDate: "attr",
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const finalResult = $('#final_result');
    const reasonField = $('#reason_field');
    const reasonSelect = $('#reason');

    // Initialize Select2 first
    reasonSelect.select2({
        tags: true,
        placeholder: "انتخاب یا وارد کردن دلیل...",
        allowClear: true,
    });

    // Function to show/hide the reason field
    function toggleReason() {
        if (finalResult.val() === 'lost') {
            reasonField.show();
        } else {
            reasonField.hide();
        }
    }

    // Run on page load
    toggleReason();

    // Run on change
    finalResult.on('change', function () {
        toggleReason();
        // Clear the reason value if not lost
        if (finalResult.val() !== 'lost') {
            reasonSelect.val(null).trigger('change');
        }
    });
});
</script>

<style>
/* Hide by default and let JS handle it */
#reason_field {
    display: none;
}
</style>
@endcomponent
