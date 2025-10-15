@component('admin.layouts.content', ['title' => 'جزئیات مناقصه'])

@php
use Morilog\Jalali\Jalalian;
@endphp

<div class="container-fluid py-4" dir="rtl">

    <!-- Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <h3 class="fw-bold text-primary mb-2 mb-md-0">جزئیات مناقصه</h3>
            <!-- PDF button -->
            @if($tender->pdf_path)
                    <a href="{{ asset('storage/' . $tender->pdf_path) }}" 
                       target="_blank" 
                       class="btn btn-outline-danger rounded-pill px-4">
                        <i data-feather="file-text"></i> مشاهده فایل PDF
                    </a>
            @endif
            <a href="{{ route('tenders.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                بازگشت به لیست مناقصات
            </a>
        </div>
    </div>

    <!-- Tender Info -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
        <h5 class="fw-semibold mb-3">اطلاعات اصلی مناقصه</h5>
        <div class="row g-3">
            <div class="col-md-6"><strong>عنوان:</strong> {{ $tender->title }}</div>
            <div class="col-md-6"><strong>کارفرما:</strong> {{ $tender->employer }}</div>
            <div class="col-md-6"><strong>مبلغ:</strong> {{ number_format($tender->amount) }} ریال</div>
            <div class="col-md-6">
                <strong>نوع مناقصه:</strong>
                {{ $tender->is_two_stage ? 'دو مرحله‌ای' : 'تک مرحله‌ای' }}
            </div>
            <div class="col-md-6">
                <strong>مهلت دریافت اسناد:</strong>
                {{ $tender->document_receive_date ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
            </div>
            <div class="col-md-6">
                <strong>مهلت ارسال پاکت‌های پیشنهاد:</strong>
                {{ $tender->proposal_deadline ? Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-semibold mb-3">نظرات کاربران</h5>

        @if($tender->comments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ردیف</th>
                            <th>کاربر</th>
                            <th>پاسخ</th>
                            <th>توضیح</th>
                            <th>تاریخ ثبت</th>
                            @can('tender-comments.delete')
                                <th> اقدامات </th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tender->comments as $index => $comment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $comment->user?->name ?? '---' }}</td>
                                <td class="text-center">
                                    @if($comment->approved)
                                        <span class="badge bg-success">
                                            <i data-feather="check"></i>
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i data-feather="x"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $comment->explanation }}</td>
                                <td>{{ $comment->created_at ? Jalalian::fromDateTime($comment->created_at)->format('Y/m/d') : '-' }}</td>
                                @can('tender-comments.delete')
                                    <td>
                                        <form action="{{ route('tender-comments.destroy', $comment->id) }}" method="POST" 
                                            onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')" 
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted py-3">هیچ نظری برای این مناقصه ثبت نشده است.</p>
        @endif
    </div>

    <!-- Tender Status Update -->
    @can('tenders.update')
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-semibold mb-0 text-primary d-flex align-items-center gap-2">
                        <i data-feather="refresh-cw" class="text-primary"></i>
                        به‌روزرسانی وضعیت مناقصه
                    </h5>

                    <!-- Show current status as a badge -->
                    <span class="badge px-3 py-2 fs-6 
                        {{ $tender->status === 'in_progress' ? 'bg-warning text-dark' : 'bg-success' }}">
                        {{ $tender->status === 'in_progress' ? 'در حال بررسی' : ($tender->status === 'concluded' ? 'خاتمه یافته' : $tender->status) }}
                    </span>
                </div>

                <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="row g-3 align-items-end">
                    @csrf 
                    @method('PUT')

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">انتخاب یا افزودن وضعیت جدید</label>
                        <select name="status" class="form-select status-select rounded-pill text-center" style="width: 100%;">
                            @foreach($previousStatuses as $status)
                                <option value="{{ $status }}" {{ $tender->status === $status ? 'selected' : '' }}>
                                    {{ $status === 'in_progress' ? 'در حال بررسی' : ($status === 'concluded' ? 'خاتمه یافته' : $status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 text-end">
                        <button type="submit" class="btn btn-success rounded-pill px-4 d-flex align-items-center justify-content-center gap-2 w-100">
                            <i data-feather="save"></i>
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan


    <!-- User Comment Form -->
    @can('tender-comments.create')
        <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
            <h5 class="fw-semibold mb-3">
                {{ $userComment ? 'ویرایش نظر شما' : 'ثبت نظر جدید' }}
            </h5>

            <form action="{{ $userComment ? route('tender-comments.update', $userComment->id) : route('tender-comments.store') }}"
                method="POST" class="d-flex flex-wrap align-items-start gap-3">
                @csrf
                @if($userComment)
                    @method('PUT')
                @endif

                <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                <!-- Approved (Yes/No) -->
                <div class="flex-grow-0" style="min-width: 120px;">
                    <label class="form-label fw-semibold">پاسخ شما</label>
                    <select name="approved" class="form-select rounded-pill text-center">
                        <option value="1" {{ ($userComment?->approved ?? old('approved')) == 1 ? 'selected' : '' }}>
                            ✔
                        </option>
                        <option value="0" {{ ($userComment?->approved ?? old('approved')) == 0 ? 'selected' : '' }}>
                            ✖
                        </option>
                    </select>
                </div>

                <!-- Explanation -->
                <div class="flex-grow-1">
                    <label class="form-label fw-semibold">توضیح (اختیاری)</label>
                    <input type="text" name="explanation" class="form-control rounded-pill"
                        placeholder="توضیح خود را وارد کنید" 
                        value="{{ $userComment?->explanation ?? old('explanation') }}">
                </div>

                <!-- Submit -->
                <div class="flex-grow-0 align-self-end">
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        {{ $userComment ? 'بروزرسانی نظر' : 'ثبت نظر' }}
                    </button>
                </div>
            </form>
        </div>
    @endcan

</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();

        $('.status-select').select2({
            tags: true, // allow adding new status
            placeholder: 'انتخاب یا افزودن وضعیت جدید',
            dir: "rtl"
        });
    });
</script>
@endcomponent
