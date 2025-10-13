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
            <div class="col-md-6"><strong>مبلغ:</strong> {{ number_format($tender->amount) }} تومان</div>
            <div class="col-md-6">
                <strong>نوع مناقصه:</strong>
                {{ $tender->is_two_stage ? 'دو مرحله‌ای' : 'تک مرحله‌ای' }}
            </div>
            <div class="col-md-6">
                <strong>تاریخ دریافت اسناد:</strong>
                {{ $tender->document_receive_date ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
            </div>
            <div class="col-md-6">
                <strong>مهلت ارایه پیشنهاد:</strong>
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tender->comments as $index => $comment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $comment->user?->name ?? '---' }}</td>
                                <td>
                                    @if($comment->yes_no)
                                        <span class="badge bg-success">بله</span>
                                    @else
                                        <span class="badge bg-danger">خیر</span>
                                    @endif
                                </td>
                                <td>{{ $comment->explanation }}</td>
                                <td>{{ $comment->created_at ? Jalalian::fromDateTime($comment->created_at)->format('Y/m/d') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted py-3">هیچ نظری برای این مناقصه ثبت نشده است.</p>
        @endif
    </div>

</div>

@endcomponent
