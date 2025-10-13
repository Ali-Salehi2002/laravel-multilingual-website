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

        <form action="{{ route('tenders.update', $tender->id) }}" method="POST" class="p-4">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <!-- Title -->
                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold">عنوان مناقصه</label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $tender->title) }}"
                           class="form-control rounded-pill text-center shadow-sm" required>
                </div>

                <!-- Employer -->
                <div class="col-md-6">
                    <label for="employer" class="form-label fw-semibold">کارفرما</label>
                    <input type="text" name="employer" id="employer"
                           value="{{ old('employer', $tender->employer) }}"
                           class="form-control rounded-pill text-center shadow-sm" required>
                </div>

                <!-- Amount -->
                <div class="col-md-6">
                    <label for="amount" class="form-label fw-semibold">مبلغ (تومان)</label>
                    <input type="number" name="amount" id="amount" step="0.01"
                           value="{{ old('amount', $tender->amount) }}"
                           class="form-control rounded-pill text-center shadow-sm" placeholder="مثلاً 25000000">
                </div>

                <!-- Stage Type -->
                <div class="col-md-6">
                    <label for="is_two_stage" class="form-label fw-semibold">نوع مناقصه</label>
                    <select name="is_two_stage" id="is_two_stage"
                            class="form-select rounded-pill text-center shadow-sm">
                        <option value="0" {{ old('is_two_stage', $tender->is_two_stage) == 0 ? 'selected' : '' }}>تک مرحله‌ای</option>
                        <option value="1" {{ old('is_two_stage', $tender->is_two_stage) == 1 ? 'selected' : '' }}>دو مرحله‌ای</option>
                    </select>
                </div>

                @php
                    use Morilog\Jalali\Jalalian;
                @endphp

                <!-- Document Receive Date -->
                <div class="col-md-6">
                    <label for="document_receive_date" class="form-label fw-semibold">تاریخ دریافت اسناد</label>
                    <input type="text" name="document_receive_date"
                        id="document_receive_date" data-jdp
                        value="{{ old('document_receive_date', $tender->document_receive_date ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
                </div>

                <!-- Proposal Deadline -->
                <div class="col-md-6">
                    <label for="proposal_deadline" class="form-label fw-semibold">مهلت ارایه پیشنهاد قیمت</label>
                    <input type="text" name="proposal_deadline"
                        id="proposal_deadline" data-jdp
                        value="{{ old('proposal_deadline', $tender->proposal_deadline ? Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '') }}"
                        class="form-control rounded-pill text-center shadow-sm">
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
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "today" });
}
</script>

@endcomponent
