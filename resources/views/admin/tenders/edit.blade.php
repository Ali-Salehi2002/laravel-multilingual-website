@component('admin.layouts.content', ['title' => 'ویرایش مناقصه'])

<div class="container-fluid py-4" dir="rtl">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center">
            <h3 class="fw-bold mb-3 text-primary">ویرایش مناقصه</h3>
            <a href="{{ route('tenders.index') }}" 
               class="btn btn-outline-primary btn-lg rounded-pill px-4">
                بازگشت به لیست مناقصات
            </a>
        </div>
    </div>

    <!-- Error Alerts -->
    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-light rounded-top-4">
            <h5 class="mb-0 fw-semibold text-center">فرم ویرایش مناقصه</h5>
        </div>

        <form action="{{ route('tenders.update', $tender->id) }}" method="POST" class="p-4"  enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- General Info Section --}}
            <h5 class="fw-bold mt-4 mb-3 text-primary">اطلاعات کلی</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold">عنوان مناقصه</label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $tender->title) }}"
                           class="form-control rounded-pill text-center shadow-sm" required>
                </div>
                <div class="col-md-6">
                    <label for="employer" class="form-label fw-semibold">کارفرما</label>
                    <input type="text" name="employer" id="employer"
                           value="{{ old('employer', $tender->employer) }}"
                           class="form-control rounded-pill text-center shadow-sm" required>
                </div>
                <div class="col-md-6">
                    <label for="is_two_stage" class="form-label fw-semibold">نوع مناقصه</label>
                    <select name="is_two_stage" id="is_two_stage"
                            class="form-select rounded-pill text-center shadow-sm">
                        <option value="0" {{ old('is_two_stage', $tender->is_two_stage) == 0 ? 'selected' : '' }}>تک مرحله‌ای</option>
                        <option value="1" {{ old('is_two_stage', $tender->is_two_stage) == 1 ? 'selected' : '' }}>دو مرحله‌ای</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="contract_duration" class="form-label fw-semibold">مدت پیمان</label>
                    <input type="text" name="contract_duration" id="contract_duration"
                           class="form-control rounded-pill shadow-sm"
                           value="{{ old('contract_duration', $tender->contract_duration ?? '') }}">
                </div>
            </div>

            {{-- Payments / Financial Section --}}
            <h5 class="fw-bold mt-5 mb-3 text-primary">پرداخت و مالی</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="amount" class="form-label fw-semibold">مبلغ (ریال)</label>
                    <input type="text" name="amount" id="amount"
                        value="{{ old('amount', number_format($tender->amount)) }}"
                        class="form-control rounded-pill text-center shadow-sm"
                        placeholder="مثلاً 25,000,000">
                </div>
                <div class="col-md-6">
                    <label for="taadil" class="form-label fw-semibold">تعدیل</label>
                    <select name="taadil" id="taadil" class="form-select rounded-pill text-center shadow-sm">
                        <option value="" {{ old('taadil', $tender->taadil ?? '') === null ? 'selected' : '' }}>— نامشخص —</option>
                        <option value="1" {{ old('taadil', $tender->taadil ?? '') === 1 ? 'selected' : '' }}>دارد</option>
                        <option value="0" {{ old('taadil', $tender->taadil ?? '') === 0 ? 'selected' : '' }}>ندارد</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="pish_pardakht" class="form-label fw-semibold">پیش‌پرداخت</label>
                    <select name="pish_pardakht" id="pish_pardakht" class="form-select rounded-pill text-center shadow-sm">
                        <option value="" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === null ? 'selected' : '' }}>— نامشخص —</option>
                        <option value="1" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === 1 ? 'selected' : '' }}>دارد</option>
                        <option value="0" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === 0 ? 'selected' : '' }}>ندارد</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="payment_method" class="form-label fw-semibold">نحوه پرداخت کارفرما</label>
                    <select name="payment_method"
                            id="payment_method"
                            class="form-select rounded-pill text-center shadow-sm">
                        <option value="">انتخاب یا وارد کنید...</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" {{ old('payment_method', $tender->payment_method ?? '') == $method ? 'selected' : '' }}>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label for="pish_pardakht_percent" class="form-label fw-semibold">درصد پیش پرداخت</label>
                    <textarea name="pish_pardakht_percent" id="pish_pardakht_percent"
                              class="form-control rounded-pill text-center shadow-sm"
                              style="white-space: pre-wrap;" rows="3">{{ old('pish_pardakht_percent', $tender->pish_pardakht_percent ?? '') }}</textarea>
                </div>
            </div>

            {{-- Dates / Visits Section --}}
            <h5 class="fw-bold mt-5 mb-3 text-primary">تاریخ‌ها و بازدیدها</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="document_receive_date" class="form-label fw-semibold">مهلت دریافت اسناد</label>
                    <input type="text" name="document_receive_date" id="document_receive_date" data-jdp
                        value="{{ old('document_receive_date', $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>
                <div class="col-md-6">
                    <label for="proposal_deadline" class="form-label fw-semibold">مهلت ارسال پاکت های پیشنهاد</label>
                    <input type="text" name="proposal_deadline" id="proposal_deadline" data-jdp
                        value="{{ old('proposal_deadline', $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>
                <div class="col-md-6">
                    <label for="visit_date" class="form-label fw-semibold">تاریخ بازدید</label>
                    <input type="text" name="visit_date" id="visit_date" data-jdp
                        value="{{ old('visit_date', $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>
                <div class="col-md-6">
                    <label for="envelope_opening_date" class="form-label fw-semibold">تاریخ بازگشایی پاکت</label>
                    <input type="text" name="envelope_opening_date" id="envelope_opening_date" data-jdp
                        value="{{ old('envelope_opening_date', $tender->envelope_opening_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->envelope_opening_date)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>

                <div class="col-md-6">
                    <label for="mandatory_visit" class="form-label fw-semibold">بازدید</label>
                    <select name="mandatory_visit" id="mandatory_visit" class="form-select rounded-pill text-center shadow-sm">
                        <option value="" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') === '' ? 'selected' : '' }}>— نامشخص —</option>
                        <option value="1" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') == 1 ? 'selected' : '' }}>اجباری</option>
                        <option value="0" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') == 0 ? 'selected' : '' }}>اختیاری</option>
                    </select>
                </div>
            </div>

            {{-- Files / Notes Section --}}
            <h5 class="fw-bold mt-5 mb-3 text-primary">فایل‌ها و توضیحات</h5>
            <div class="row g-4">
                <div class="col-md-12">
                    <label for="pdf_path" class="form-label fw-semibold">فایل PDF مناقصه</label>
                    @if($tender->pdf_path)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $tender->pdf_path) }}" target="_blank" class="btn btn-outline-danger rounded-pill px-4">
                                <i data-feather="file-text"></i> مشاهده فایل موجود
                            </a>
                        </div>
                    @endif
                    <input type="file" name="pdf_path" id="pdf_path" 
                        class="form-control rounded-pill shadow-sm"
                        accept="application/pdf">
                </div>
                <div class="col-md-12">
                    <label for="description" class="form-label fw-semibold">توضیحات</label>
                    <textarea name="description" id="description"
                              class="form-control shadow-sm"
                              style="white-space: pre-wrap;" rows="4">{{ old('description', $tender->description ?? '') }}</textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between mt-5 flex-wrap gap-2">
                <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">به‌روزرسانی</button>
                <a href="{{ route('tenders.index') }}" 
                   class="btn btn-outline-secondary rounded-pill px-5">لغو</a>
            </div>

        </form>
    </div>

</div>

{{-- Jalali Datepicker --}}
<script>
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}

// Amount formatting
const amountInput = document.getElementById('amount');
amountInput.addEventListener('input', (e) => {
    let value = e.target.value.replace(/,/g, '');
    if (!isNaN(value) && value !== '') {
        e.target.value = Number(value).toLocaleString('en-US');
    }
});

// Payment method select2
$(document).ready(function() {
    $('#payment_method').select2({
        tags: true,
        placeholder: "انتخاب یا وارد کنید...",
        allowClear: true,
        width: '100%'
    });
});
</script>

@endcomponent
