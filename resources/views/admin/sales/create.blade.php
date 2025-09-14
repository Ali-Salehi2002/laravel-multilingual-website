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

    <div class="d-flex justify-content-center align-items-center">
        <div class="card sale-card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">فرصت فروش جدید</h3>
            </div>

            <form id="multiStepForm" action="{{ route('sales.store') }}" method="POST" enctype="multipart/form-data" class="sales-form">
                @csrf

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body text-center">
                        <h4 class="mb-5">مرحله ۱: اطلاعات اولیه</h4>

                        <!-- نام شرکت -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="company_name" id="company_name" placeholder="">
                            <label for="company_name">نام شرکت</label>
                        </div>

                        <!-- نام مسئول -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="responsible_name" id="responsible_name" placeholder="">
                            <label for="responsible_name">نام مسئول</label>
                        </div>

                        <!-- آدرس -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="address" id="address" placeholder="">
                            <label for="address">آدرس</label>
                        </div>

                        <!-- شماره تماس -->
                        <div class="group-sale mx-auto">
                            <input type="tel" name="phone" id="phone" placeholder="" dir="rtl">
                            <label for="phone">شماره تماس</label>
                        </div>

                    </div>
                </div>


                <!-- STEP 2 -->
                <div class="step d-none" id="step-2">
                    <div class="card-body">
                        <h4 class="mb-3">جزئیات محصول</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="productTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام محصول</th>
                                        <th>نوع حجم</th>
                                        <th>مقدار</th>
                                        <th>قیمت واحد</th>
                                        <th>مبلغ کل</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody id="productFormsContainer">
                                    <!-- Initial row -->
                                    <tr class="product-form">
                                        <td data-label="ردیف" class="product-number">1</td>
                                        <td data-label="نام محصول">
                                            <select name="requested_products[]" class="form-select product-select">
                                                <option value="">انتخاب محصول...</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td data-label="نوع حجم">
                                            <select name="volume_type[]" class="form-select">
                                                <option value="estimated_volume">حجم برآوردی</option>
                                                <option value="client_volume">حجم اعلامی مشتری</option>
                                            </select>
                                        </td>
                                        <td data-label="مقدار">
                                            <input type="number" name="volume[]" class="form-control volume-input" placeholder="مثال: 500">
                                        </td>
                                        <td data-label="قیمت واحد">
                                            <div class="input-group">
                                                <input type="number" name="unit_price[]" class="form-control unit-price" readonly>
                                                <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                            </div>
                                        </td>
                                        <td data-label="مبلغ کل" class="row-total">0</td>
                                        <td data-label="حذف" class="text-center">
                                            <button type="button" class="btn btn-sm removeProductBtn">
                                                X 
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-end fw-bold">جمع کل</td>
                                        <td id="grandTotal" class="fw-bold">0</td>
                                        <td></td>
                                    </tr>
                                    <input type="hidden" name="total_price" id="totalPriceInput" value="0">
                                </tfoot>
                            </table>
                        </div>
                        <button type="button" class="btn btn-success mt-3" id="addProductBtn">افزودن محصول جدید</button>

                        {{-- 🔹 Hidden template --}}
                        <template id="productFormTemplate">
                            <tr class="product-form">
                                <td class="product-number">__INDEX__</td>
                                <td>
                                    <select name="requested_products[]" class="form-select product-select">
                                        <option value="">انتخاب محصول...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="volume_type[]" class="form-select">
                                        <option value="estimated_volume">حجم برآوردی</option>
                                        <option value="client_volume">حجم اعلامی مشتری</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="volume[]" class="form-control volume-input" value="">
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" name="unit_price[]" class="form-control unit-price" value="" readonly>
                                        <button type="button" class="btn btn-outline-warning editUnitPriceBtn">تغییر قیمت</button>
                                    </div>
                                </td>
                                <td class="row-total">0</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm removeProductBtn">
                                         X 
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="step d-none" id="step-3">
                    <div class="card-body text-center">
                        <h4 class="mb-5"> مذاکرات</h4>

                        <!-- نحوه شروع مذاکره -->
                        <div class="group-sale mx-auto">
                            <select name="negotiation_start" id="negotiation_start">
                                <option value="">انتخاب کنید...</option>
                                <option value="تماس ورودی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس ورودی' ? 'selected' : '' }}>تماس ورودی</option>
                                <option value="تماس خروجی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس خروجی' ? 'selected' : '' }}>تماس خروجی</option>
                                <option value="حضوری" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'حضوری' ? 'selected' : '' }}>حضوری</option>
                                <option value="سایت" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایت' ? 'selected' : '' }}>سایت</option>
                                <option value="سایر" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایر' ? 'selected' : '' }}>سایر</option>
                            </select>
                            <label for="negotiation_start">نحوه شروع مذاکره</label>
                        </div>

                        <!-- تاریخ مذاکره -->
                        <div class="group-sale mx-auto">
                            <input data-jdp
                                data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                data-jdp-max-date="today"
                                name="negotiation_date" id="negotiation_date" 
                                value="{{ old('negotiation_date', $sale->negotiation_date ?? '') }}">
                            <label for="negotiation_date">تاریخ مذاکره</label>
                        </div>

                        <!-- تاریخ پیگیری بعدی -->
                        <div class="group-sale mx-auto">
                            <input data-jdp
                                data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                name="next_negotiation_date" id="next_negotiation_date" 
                                value="{{ old('next_negotiation_date', $sale->next_negotiation_date ?? '') }}">
                            <label for="next_negotiation_date">تاریخ پیگیری بعدی</label>
                        </div>

                        <!-- مذاکره اصلی -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="main_negotiation" id="main_negotiation" placeholder=" " value="{{ old('main_negotiation', $sale->main_negotiation ?? '') }}">
                            <label for="main_negotiation">مذاکره</label>
                        </div>

                    </div>
                </div>


                {{-- <!-- STEP 4 -->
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
                </div> --}}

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
    const totalSteps = 3;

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
function calculateTotalPrice() {
    let total = 0;

    document.querySelectorAll('.product-form').forEach((form, index) => {
        const volume = parseFloat(form.querySelector('[name="volume[]"]').value) || 0;
        const price = parseFloat(form.querySelector('[name="unit_price[]"]').value) || 0;
        const rowTotal = volume * price;
        form.querySelector('.row-total').textContent = rowTotal.toLocaleString();
        total += rowTotal;

        // Update row number
        form.querySelector('.product-number').textContent = index + 1;
    });

    document.getElementById('grandTotal').textContent = total.toLocaleString();
    document.getElementById('totalPriceInput').value = total; // submit this to backend
}

// Handle changes in volume or unit price
document.addEventListener('input', function (e) {
    if (e.target.matches('[name="volume[]"], [name="unit_price[]"]')) {
        calculateTotalPrice();
    }
});

// Handle product selection change
document.addEventListener('change', function(e) {
    if (e.target.matches('.product-select')) {
        const select = e.target;
        const selectedOption = select.options[select.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || 0;
        select.closest('.product-form').querySelector('.unit-price').value = price;
        calculateTotalPrice();
    }
});

// Add new product row
document.getElementById('addProductBtn').addEventListener('click', function() {
    const template = document.getElementById('productFormTemplate').content.cloneNode(true);
    const index = document.querySelectorAll('.product-form').length + 1;
    template.querySelector('.product-number').textContent = index;
    document.getElementById('productFormsContainer').appendChild(template);
    calculateTotalPrice();
});

// Remove product row
document.addEventListener('click', function(e) {
    if (e.target.closest('.removeProductBtn')) {
        const row = e.target.closest('.product-form');
        row.remove();
        calculateTotalPrice();
    }
});

// Initial calculation
calculateTotalPrice();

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
