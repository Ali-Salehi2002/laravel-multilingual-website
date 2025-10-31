@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @can('concrete-workshop.marketing-sales.sales-opportunities.view')
                                <a href="{{ route('sales.index') }}" 
                                class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                                لیست فرصت فروش
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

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

            <!-- Step Indicator -->
            <div class="modern-step-indicator">
                    <div class="modern-step active" data-step="1">
                        <div class="modern-step-circle">1</div>
                        <span class="modern-step-label">اطلاعات اولیه</span>
                    </div>
                    <div class="modern-step" data-step="2">
                        <div class="modern-step-circle">2</div>
                        <div class="modern-step-line"></div>
                        <span class="modern-step-label">محصولات</span>
                    </div>
                    <div class="modern-step" data-step="3">
                        <div class="modern-step-circle">3</div>
                        <div class="modern-step-line"></div>
                        <span class="modern-step-label">مذاکرات</span>
                    </div>
                </div>

            <form id="multiStepForm" action="{{ route('sales.store') }}" method="POST" enctype="multipart/form-data" class="sales-form">
                @csrf

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body text-center">
                        <h4 class="mb-5">مرحله ۱: اطلاعات اولیه</h4>

                        <!-- نام شرکت -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="company_name" id="company_name" placeholder="" required>
                            <label for="company_name">نام شرکت</label>
                        </div>

                        <!-- آدرس -->
                        <div class="group-sale mx-auto">
                            <input type="text" name="address" id="address" placeholder="" required>
                            <label for="address">آدرس</label>
                        </div>

                        <!-- مسئولین -->
                        <div id="responsibles-wrapper" class="mx-auto">
                            <div class="responsible-item mb-3 p-3 border rounded d-flex flex-wrap gap-2 align-items-center">
                                <div class="group-sale flex-grow-1 min-w-150">
                                    <input type="text" name="responsibles[0][responsible_name]" placeholder="" required>
                                    <label>نام مسئول</label>
                                </div>
                                <div class="group-sale flex-grow-1 min-w-150">
                                    <input type="tel" name="responsibles[0][phone]" placeholder="" dir="rtl" required>
                                    <label>شماره تماس</label>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm remove-responsible mt-2 mt-md-0">حذف</button>
                            </div>
                        </div>

                        <!-- دکمه اضافه کردن مسئول جدید -->
                        <button type="button" id="add-responsible" class="btn btn-outline-primary mt-3">
                            افزودن مسئول دیگر
                        </button>

                    </div>
                </div>


                <!-- STEP 2 -->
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
                            <tr class="product-form">
                                <td>
                                <button type="button" class="btn btn-sm btn-danger removeProductBtn">✖</button>
                                </td>
                                <td class="product-number">1</td>
                                <td>
                                <select name="requested_products[]" class="form-select product-select no-arrow">
                                    <option value="">انتخاب محصول...</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                        {{ $product->name }}
                                    </option>
                                    @endforeach
                                </select>
                                </td>
                                <td>
                                <input type="number" name="volume[]" class="form-control volume-input" placeholder="مثال: 500">
                                </td>
                                <td>
                                <input type="number" name="unit_price[]" class="form-control unit-price" placeholder="0">
                                </td>
                                <td class="row-total text-nowrap">0</td>
                            </tr>
                            </tbody>

                            <tfoot>
                            <tr>
                                <td class="text-end fw-bold">جمع کل</td>
                                <td  id="grandTotal" class="fw-bold text-nowrap">0</td>
                            </tr>
                            </tfoot>
                        </table>
                        <input type="hidden" name="total_price" id="totalPriceInput" value="0">
                        </div>

                        <button type="button" class="btn btn-success mt-3" id="addProductBtn">➕ افزودن محصول جدید</button>

                        <!-- template -->
                        <template id="productFormTemplate">
                        <tr class="product-form">
                            <td>
                            <button type="button" class="btn btn-sm btn-danger removeProductBtn">✖</button>
                            </td>
                            <td class="product-number">__INDEX__</td>
                            <td>
                            <select name="requested_products[]" class="form-select product-select  no-arrow">
                                <option value="">انتخاب محصول...</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                    {{ $product->name }}
                                </option>
                                @endforeach
                            </select>
                            </td>
                            <td><input type="number" name="volume[]" class="form-control volume-input"></td>
                            <td><input type="number" name="unit_price[]" class="form-control unit-price"></td>
                            <td class="row-total text-nowrap">0</td>
                        </tr>
                        </template>
                    </div>
                </div>


                <!-- STEP 3 -->
                <div class="step d-none" id="step-3">
                    <div class="card-body text-center">
                        <h4 class="mb-5">مذاکرات</h4>

                        <div class="row g-4 justify-content-center">
                            <!-- نحوه شروع مذاکره -->
                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <select name="negotiation_start" id="negotiation_start" class="form-select" required>
                                        <option value="">انتخاب کنید...</option>
                                        <option value="تماس ورودی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس ورودی' ? 'selected' : '' }}>تماس ورودی</option>
                                        <option value="تماس خروجی" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'تماس خروجی' ? 'selected' : '' }}>تماس خروجی</option>
                                        <option value="حضوری" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'حضوری' ? 'selected' : '' }}>حضوری</option>
                                        <option value="سایت" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایت' ? 'selected' : '' }}>سایت</option>
                                        <option value="سایر" {{ old('negotiation_start', $sale->negotiation_start ?? '') == 'سایر' ? 'selected' : '' }}>سایر</option>
                                    </select>
                                    <label for="negotiation_start">نحوه شروع مذاکره</label>
                                </div>
                            </div>

                            <!-- تاریخ مذاکره -->
                            @php
                                $oldNegotiationDate = old('negotiation_date', $sale->negotiation_date ?? '');
                                if ($oldNegotiationDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $oldNegotiationDate)) {
                                    try {
                                        $oldNegotiationDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($oldNegotiationDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {
                                        // If parsing fails, keep the original
                                    }
                                }
                            @endphp

                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <input data-jdp
                                        data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                        data-jdp-max-date="today"
                                        name="negotiation_date" required id="negotiation_date"
                                        value="{{ $oldNegotiationDate }}">
                                    <label for="negotiation_date">تاریخ مذاکره</label>
                                </div>
                            </div>

                            <!-- مذاکره اصلی -->
                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <input type="text" required name="main_negotiation" id="main_negotiation" placeholder=" "
                                        value="{{ old('main_negotiation', $sale->main_negotiation ?? '') }}">
                                    <label for="main_negotiation">خلاصه مذاکره</label>
                                </div>
                            </div>

                            @php
                                $oldNextDate = old('next_negotiation_date', $sale->next_negotiation_date ?? '');
                                if ($oldNextDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $oldNextDate)) {
                                    try {
                                        $oldNextDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($oldNextDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {
                                        // If parsing fails, keep the original
                                    }
                                }
                            @endphp

                            <div class="col-12 col-md-6">
                                <div class="group-sale w-100">
                                    <input data-jdp
                                        data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                        name="next_negotiation_date" id="next_negotiation_date"
                                        value="{{ $oldNextDate }}">
                                    <label for="next_negotiation_date">تاریخ پیگیری بعدی</label>
                                </div>
                            </div>

                        </div>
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
    const totalSteps = 3;

    function showStep(step) {
    document.querySelectorAll('.step').forEach((el, index) => {
        if (index + 1 === step) {
            // Current step = visible
            el.classList.remove('d-none');
        } else {
            // All other steps = hidden
            el.classList.add('d-none');
        }
    });

        // Update step indicators
        document.querySelectorAll('.modern-step').forEach((stepEl, index) => {
            const stepNumber = parseInt(stepEl.dataset.step);
            stepEl.classList.remove('active', 'completed');
            
            if (stepNumber < step) {
                stepEl.classList.add('completed');
            } else if (stepNumber === step) {
                stepEl.classList.add('active');
            }
        });

    // Control buttons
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

    // init
    showStep(currentStep);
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
    let responsibleIndex = {{ $responsibleIndex ?? 1 }};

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
