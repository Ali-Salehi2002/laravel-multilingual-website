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
                <h3 class="card-title">ایجاد فروش جدید</h3>
            </div>

            <form id="multiStepForm" action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- STEP 1 -->
                <div class="step" id="step-1">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۱: اطلاعات اولیه</h4>

                        <div class="form-group">
                            <label for="company_name" class="col-sm-2 control-label m-2">نام شرکت</label>
                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="نام شرکت را وارد کنید" required>
                        </div>

                        <div class="form-group">
                            <label for="responsible_name" class="col-sm-2 control-label m-2">نام مسئول</label>
                            <input type="text" name="responsible_name" id="responsible_name" class="form-control" placeholder="نام مسئول پروژه را وارد کنید" required>
                        </div>

                        <div class="form-group">
                            <label for="final_info" class="col-sm-2 control-label m-2">اطلاعات نهایی</label>
                            <input type="text" name="final_info" id="final_info" class="form-control" placeholder="اطلاعات نهایی قرارداد را وارد کنید" required>
                        </div>

                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="step d-none" id="step-2">
                    <div class="card-body">
                        <h4 class="mb-3">جزئیات محصول</h4>

                        <div class="form-group">
                            <label class="col-form-label" for="requested_products">محصولات درخواستی</label>
                            <input type="text" name="requested_products" id="requested_products" class="form-control" placeholder="نام محصول یا محصولات">
                        </div>

                        <div class="form-group">
                            <label class="col-form-label" for="estimated_volume">حجم برآوردی</label>
                            <input type="number" name="estimated_volume" id="estimated_volume" class="form-control" placeholder="مقدار برآوردی (مثال: 500)">
                        </div>

                        <div class="form-group">
                            <label class="col-form-label" for="client_volume">حجم اعلامی مشتری</label>
                            <input type="number" name="client_volume" id="client_volume" class="form-control" placeholder="مقدار اعلام شده توسط مشتری">
                        </div>

                        <div class="form-group">
                            <label class="col-form-label" for="unit_price">قیمت واحد</label>
                            <div class="input-group">
                                <input type="number" name="unit_price" id="unit_price" class="form-control" 
                                    value="{{ config('app.default_unit_price', 10000) }}" readonly >
                                <button type="button" class="btn btn-warning" id="editUnitPriceBtn">تغییر قیمت</button>
                            </div>
                            <small class="text-muted">برای تغییر قیمت روی دکمه بالا کلیک کنید</small>
                        </div>
                    </div>
                </div>

            <!-- STEP 3 -->
                <div class="step d-none" id="step-3">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۳: مذاکرات</h4>

                        <div id="negotiations-wrapper">
                            <div class="form-group negotiation-item">
                                <label for="negotiation-1">مذاکره 1</label>
                                <input type="text" name="negotiations[]" id="negotiation-1" class="form-control" placeholder="متن مذاکره">
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-primary mt-2" id="addNegotiationBtn">➕ افزودن مذاکره</button>
                    </div>
                </div>

                <!-- STEP 4 -->
                <div class="step d-none" id="step-4">
                    <div class="card-body">
                        <h4 class="mb-3">مرحله ۴: توضیحات و نهایی‌سازی</h4>

                        <div class="form-group">
                            <label for="description" class="col-sm-2 control-label m-2">توضیحات</label>
                            <textarea name="description" id="description" class="form-control" rows="6"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="metadesc" class="col-sm-2 control-label m-2">توضیحات SEO (حداکثر 160 کاراکتر)</label>
                            <textarea name="metadesc" id="metadesc" maxlength="160" class="form-control" rows="3"></textarea>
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
            document.getElementById('editUnitPriceBtn').addEventListener('click', function () {
                const input = document.getElementById('unit_price');
                input.readOnly = !input.readOnly;
                if (!input.readOnly) {
                    input.focus();
                    this.textContent = 'قفل کن';
                    this.classList.remove('btn-warning');
                    this.classList.add('btn-success');
                } else {
                    this.textContent = 'تغییر قیمت';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-warning');
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let count = 1;
                const wrapper = document.getElementById('negotiations-wrapper');
                const addBtn = document.getElementById('addNegotiationBtn');

                addBtn.addEventListener('click', function () {
                    count++;
                    const newDiv = document.createElement('div');
                    newDiv.classList.add('form-group', 'negotiation-item', 'mt-2');
                    newDiv.innerHTML = `
                        <label for="negotiation-${count}">مذاکره ${count}</label>
                        <input type="text" name="negotiations[]" id="negotiation-${count}" class="form-control" placeholder="متن مذاکره">
                    `;
                    wrapper.appendChild(newDiv);
                });
            });
        </script>
@endcomponent
