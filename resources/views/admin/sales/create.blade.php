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
                <h3 class="card-title">فرصت فروش جدید</h3>
            </div>

            <form id="multiStepForm" action="{{ route('sales.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۱: اطلاعات اولیه</h4>

                        <div class="form-group">
                            <label for="company_name" class="col-sm-2 control-label m-2">نام شرکت</label>
                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="نام شرکت را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="responsible_name" class="col-sm-2 control-label m-2">نام مسئول</label>
                            <input type="text" name="responsible_name" id="responsible_name" class="form-control" placeholder="نام مسئول پروژه را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="address" class="col-sm-2 control-label m-2">آدرس</label>
                                <input type="text" name="address" id="address" class="form-control" placeholder="آدرس را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label for="phone" class="col-sm-2 control-label m-2">شماره تماس</label>
                                <input type="tel" name="phone" id="phone" class="form-control" placeholder="شماره تماس را وارد کنید">
                        </div>


                    </div>
                </div>

                <!-- STEP 2 -->
               <div class="step d-none" id="step-2">
                <div class="card-body">
                    <h4 class="mb-3">جزئیات محصول</h4>
 
                    <!-- Container for multiple product forms -->
           <div id="productFormsContainer">

                <!-- Single product form -->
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
                                <label class="form-label" for="requested_products_1">محصول درخواستی</label>
                                <select name="requested_products[]" id="requested_products_1" class="form-select product-select">
                                    <option value="">انتخاب محصول...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="estimated_volume_1">حجم برآوردی</label>
                                <input type="number" name="estimated_volume[]" id="estimated_volume_1" class="form-control" placeholder="مقدار برآوردی (مثال: 500)">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="client_volume_1">حجم اعلامی مشتری</label>
                                <input type="number" name="client_volume[]" id="client_volume_1" class="form-control" placeholder="مقدار اعلام شده توسط مشتری">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="unit_price_1">قیمت واحد</label>
                                <div class="input-group">
                                    <input type="number" name="unit_price[]" id="unit_price_1" class="form-control unit-price" readonly>
                                    <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


                    <!-- Button to add more products -->
                    <button type="button" class="btn btn-success mt-3" id="addProductBtn">افزودن محصول جدید</button>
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
                                            <button type="button" class="btn btn-outline-warning editUnitPriceBtn">
                                                تغییر قیمت
                                            </button>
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
                        <label for="negotiation_start">نحوه شروع مذاکره</label>
                        <select name="negotiation_start" id="negotiation_start" class="form-control">
                            <option value="">انتخاب کنید...</option>
                            <option value="تماس ورودی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس ورودی' ? 'selected' : '' }}>تماس ورودی</option>
                            <option value="تماس خروجی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس خروجی' ? 'selected' : '' }}>تماس خروجی</option>
                            <option value="حضوری" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'حضوری' ? 'selected' : '' }}>حضوری</option>
                            <option value="سایت" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایت' ? 'selected' : '' }}>سایت</option>
                            <option value="سایر" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایر' ? 'selected' : '' }}>سایر</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="negotiation_date">تاریخ مذاکره</label>
                        <input data-jdp
                            data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                            data-jdp-max-date="today"
                            name="negotiation_date" id="negotiation_date" 
                            class="form-control" 
                            value="{{ old('negotiation_date', $sale->negotiation_date ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="next_negotiation_date">تاریخ پیگیری بعدی</label>
                        <input data-jdp
                            data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                            name="next_negotiation_date" id="next_negotiation_date" 
                            class="form-control" 
                            value="{{ old('next_negotiation_date', $sale->next_negotiation_date ?? '') }}">
                    </div>

                    <!-- مذاکره اصلی -->
                    <div class="form-group">
                        <label for="main_negotiation">مذاکره</label>
                        <input type="text" name="main_negotiation" id="main_negotiation" class="form-control" placeholder="متن مذاکره">
                    </div>

                </div>
            </div>

                <!-- STEP 4 -->
                <div class="step d-none" id="step-4">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۴: نتیجه نهایی</h4>

                        <!-- نتیجه نهایی -->
                        <div class="form-group">
                            <label class="col-form-label">نتیجه</label>
                            <select name="final_result" id="final_result" class="form-control">
                                <option value="">انتخاب نتیجه...</option>
                                <option value="lost">فرصت از دست رفته</option>
                                <option value="sold">منجر به فروش</option>
                            </select>
                        </div>
                        <div class="form-group" id="reason_field" style="display: none;">
                            <label class="col-form-label">دلیل</label>
                            <select name="reason" id="reason" style="width: 100%;">
                                <option value="">انتخاب دلیل...</option>
                                @foreach($reasons as $reason)
                                    <option value="{{ $reason }}" 
                                        {{ old('reason', $sale->reason ?? '') == $reason ? 'selected' : '' }}>
                                        {{ $reason }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- نمایش جمع کل -->
                        <div class="form-group mt-3">
                            <label class="col-form-label">جمع کل:</label>
                            <div class="alert alert-info" id="totalPriceBox">
                                0 تومان
                            </div>
                        </div>
                        <input type="hidden" name="total_price" id="totalPriceInput">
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

    // Delegate remove button clicks
    document.getElementById('productFormsContainer').addEventListener('click', function(e) {
        if (e.target.classList.contains('removeProductBtn')) {
            let form = e.target.closest('.product-form');
            form.remove();

            // Re-number product titles after removal
            document.querySelectorAll('#productFormsContainer .product-form').forEach((el, idx) => {
                el.querySelector('.product-number').textContent = 'محصول ' + (idx + 1);
            });
        }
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

            function toggleReason() {
                if (finalResult.val() === 'lost') {
                    reasonField.show();
                } else {
                    reasonField.hide();
                }
            }

            toggleReason();
            finalResult.on('change', toggleReason);

            // Initialize Select2 with tagging (custom input allowed)
            $('#reason').select2({
                tags: true,
                placeholder: "انتخاب یا وارد کردن دلیل...",
                allowClear: true,
            });
        });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const finalResult = $('#final_result');
        const reasonField = $('#reason_field');
        const reasonSelect = $('#reason');

        function toggleReason() {
            if (finalResult.val() === 'lost') {
                reasonField.show();
            } else {
                reasonField.hide();
            }
        }

        // Show/hide on page load
        toggleReason();

        // Show/hide on change
        finalResult.on('change', toggleReason);

        // Initialize Select2 with tagging
        reasonSelect.select2({
            tags: true,
            placeholder: "انتخاب یا وارد کردن دلیل...",
            allowClear: true,
        });

        // If editing and there is a pre-selected value, trigger Select2
        const selectedReason = reasonSelect.val();
        if (selectedReason) {
            reasonSelect.val(selectedReason).trigger('change');
        }
    });
</script>
@endcomponent
