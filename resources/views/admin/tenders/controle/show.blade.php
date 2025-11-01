@component('admin.layouts.content')

<div class="container py-4" dir="rtl">

    <h4 class="mb-4"> مناقصه : {{ $tender->title }}</h4>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-semibold">کنترل مناقصه</h5>

                    @php
                        $statusLabels = [
                            'approved' => 'تایید جهت براورد',
                            'participated' => 'اسناد ارسال شده',
                            'not_participated' => 'شرکت نکرده',
                            'won' => 'برنده شده',
                            'lost' => 'برنده نشده',
                        ];

                        $statusColors = [
                            'approved' => 'secondary',
                            'participated' => 'info',
                            'not_participated' => 'warning',
                            'won' => 'success',
                            'lost' => 'danger',
                        ];

                        $statusText = $statusLabels[$tender->status] ?? 'نامشخص';
                        $statusColor = $statusColors[$tender->status] ?? 'dark';
                    @endphp

                    <span class="badge bg-{{ $statusColor }} px-3 py-2 rounded-pill small">
                        {{ $statusText }}
                    </span>
                </div>

                <a href="{{ route('tenders.index', ['status' => $tender->status]) }}" 
                class="btn btn-outline-secondary rounded-pill px-4">
                    بازگشت به لیست مناقصات
                </a>
            </div>

            @can('central-office.tender-details.controle')
                <form action="{{ $controle && $controle->exists 
                                ? route('tender_controles.update', $controle->id) 
                                : route('tender_controles.store') }}" 
                      method="POST" novalidate>
                    @csrf
                    @if($controle && $controle->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>وضعیت اسناد</th>
                                <th>توضیح وضعیت اسناد</th>
                                <th>وضعیت مشارکت</th>
                                <th>توضیح مشارکت</th>
                                <th>نتیجه نهایی</th>
                                <th>توضیح نتیجه نهایی</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                {{-- وضعیت کنترل مناقصه (documents_status) --}}
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <input type="hidden" name="documents_status" value="">
                                        <label><input type="radio" name="documents_status" value="دریافت اسناد" @checked(old('documents_status', $controle?->documents_status) === 'دریافت اسناد')> دریافت اسناد</label>
                                        <label><input type="radio" name="documents_status" value="در حال بررسی" @checked(old('documents_status', $controle?->documents_status) === 'در حال بررسی')> در حال بررسی</label>
                                        @error('documents_status')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </td>
                                {{-- Documents Explanation --}}
                                <td>
                                    <textarea name="documents_status_explanation" rows="2" class="form-control rounded-3" placeholder="توضیح وضعیت اسناد">{{ old('documents_status_explanation', $controle?->documents_status_explanation) }}</textarea>
                                </td>
                                {{-- وضعیت مشارکت (participation_status) --}}
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <input type="hidden" name="participation_status" value="">
                                        <label><input type="radio" name="participation_status" value="برآورد شده" @checked(old('participation_status', $controle?->participation_status) === 'برآورد شده')> برآورد شده</label>
                                        <label><input type="radio" name="participation_status" value="شرکت نکرده" @checked(old('participation_status', $controle?->participation_status) === 'شرکت نکرده')> شرکت نکرده</label>
                                        @error('participation_status')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </td>
                                {{-- Participation Explanation --}}
                                <td>
                                    <textarea name="participation_status_explanation" rows="2" class="form-control rounded-3" placeholder="توضیح مشارکت">{{ old('participation_status_explanation', $controle?->participation_status_explanation) }}</textarea>
                                </td>
                                {{-- نتیجه نهایی (final_result) --}}
                                <td>
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <input type="hidden" name="final_result" value="">
                                        <label><input type="radio" name="final_result" value="برنده شده" @checked(old('final_result', $controle?->final_result) === 'برنده شده')> برنده شده</label>
                                        <label><input type="radio" name="final_result" value="برنده نشده" @checked(old('final_result', $controle?->final_result) === 'برنده نشده')> برنده نشده</label>
                                    </div>
                                </td>
                                <td>
                                    <textarea name="final_result_explanation" rows="2" class="form-control rounded-3" placeholder="توضیح نتیجه نهایی">{{ old('final_result_explanation', $controle?->final_result_explanation) }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-outline-secondary rounded-pill px-4">
                            انصراف
                        </a>
                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            {{ $controle && $controle->exists ? 'بروزرسانی' : 'ثبت' }}
                        </button>
                    </div>
                </form>
            @endcan

        </div>
    </div>

</div>
@endcomponent

<script>
// Makes radio groups deselectable by clicking again on the checked one
function makeRadiosDeselectable(name) {
    const radios = document.querySelectorAll('input[type="radio"][name="' + name + '"]');
    radios.forEach(radio => {
        let prevChecked = radio.checked;
        radio.addEventListener('mousedown', function(e) {
            prevChecked = radio.checked;
        });
        radio.addEventListener('click', function(e) {
            if (prevChecked) {
                setTimeout(() => radio.checked = false, 1);
            }
        });
    });
}
document.addEventListener('DOMContentLoaded', function() {
    makeRadiosDeselectable('documents_status');
    makeRadiosDeselectable('participation_status');
    makeRadiosDeselectable('final_result');
});
</script>
