@component('admin.layouts.content', ['title' => 'جزئیات مناقصه'])

@php
use Morilog\Jalali\Jalalian;
@endphp

<div class="container-fluid py-4" dir="rtl">

    <!-- Header -->
    <div class="card border-0 shadow-sm rounded-4">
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
           <a href="{{ route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status]) }}" 
            class="btn btn-outline-secondary rounded-pill px-4">
                بازگشت به لیست مناقصات
            </a>
        </div>  
    </div>

    <!-- Tender Info -->
   <div class="container-fluid py-4" dir="rtl">

    <div class="card border-0 shadow-sm rounded-4 p-3">
        <h5 class="fw-bold mb-3 text-primary">جزئیات مناقصه</h5>

        <table class="table table-bordered table-sm text-center align-middle mb-0" style="font-size: 0.9rem;">
            
            <!-- General Info -->
            <thead class="table-light">
                <tr>
                    <th colspan="2">اطلاعات کلی</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>عنوان</strong></td>
                    <td>{{ $tender->title }}</td>
                </tr>
                <tr>
                    <td><strong>کارفرما</strong></td>
                    <td>{{ $tender->employer }}</td>
                </tr>
                <tr>
                    <td><strong>نوع مناقصه</strong></td>
                    <td>{{ $tender->is_two_stage ? 'دو مرحله‌ای' : 'تک مرحله‌ای' }}</td>
                </tr>
                <tr>
                    <td><strong>مدت پیمان</strong></td>
                    <td>{{ $tender->contract_duration ?? '-' }}</td>
                </tr>
            </tbody>

            <!-- Payments / Financial -->
            <thead class="table-light">
                <tr>
                    <th colspan="2">پرداخت و مالی</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>مبلغ</strong></td>
                    <td>{{ number_format($tender->amount) }} ریال</td>
                </tr>
                <tr>
                    <td><strong>نحوه پرداخت</strong></td>
                    <td>{{ $tender->payment_method ?? '—' }}</td>
                </tr>
                <tr>
                    <td><strong>تعدیل</strong></td>
                    <td>{{ is_null($tender->taadil) ? '— نامشخص —' : ($tender->taadil ? 'دارد' : 'ندارد') }}</td>
                </tr>
                <tr>
                    <td><strong>پیش‌پرداخت</strong></td>
                    <td>{{ is_null($tender->pish_pardakht) ? '— نامشخص —' : ($tender->pish_pardakht ? 'دارد' : 'ندارد') }}</td>
                </tr>
                <tr>
                    <td><strong>درصد پیش پرداخت</strong></td>
                    <td style="white-space: pre-wrap;">{!! $tender->pish_pardakht_percent ?? '-' !!}</td>
                </tr>
            </tbody>

            <!-- Dates / Visits -->
            <thead class="table-light">
                <tr>
                    <th colspan="2">تاریخ‌ها و بازدیدها</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>مهلت دریافت اسناد</strong></td>
                    <td>{{ $tender->document_receive_date ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>مهلت ارسال پاکت‌ها</strong></td>
                    <td>{{ $tender->proposal_deadline ? Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>تاریخ بازگشایی پاکت</strong></td>
                    <td>{{ $tender->envelope_opening_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->envelope_opening_date)->format('Y/m/d') : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>تاریخ بازدید</strong></td>
                    <td>{{ $tender->visit_date ? Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}</td>
                </tr>
                <tr>
                    <td><strong>بازدید</strong></td>
                    <td>{{ isset($tender->mandatory_visit) ? ($tender->mandatory_visit ? 'اجباری' : 'اختیاری') : '-' }}</td>
                </tr>
            </tbody>

            <!-- Notes -->
            <thead class="table-light">
                <tr>
                    <th colspan="2">توضیحات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2" style="white-space: pre-wrap;">{!! $tender->description ?? '-' !!}</td>
                </tr>
            </tbody>

        </table>
    </div>

</div>


    <!-- Comments + Status Update Combined -->
    @php
        $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
    @endphp

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-semibold mb-3">نظرات کاربران و وضعیت مناقصه</h5>

        <!-- Comments Table -->
        @if($groupedComments->count() > 0)
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>کاربر</th>
                            <th>پاسخ‌ها</th>
                            <th>آخرین تاریخ</th>
                            @can('tender-comments.delete')
                                <th>اقدامات</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupedComments as $index => $group)
                            @php 
                                $latest = $group['latest'];
                                $older = $group['older'];
                            @endphp

                            <tr>
                                {{-- Row number --}}
                                <td class="fw-semibold">{{ $loop->iteration }}</td>

                                {{-- User --}}
                                <td class="fw-semibold">
                                    <div class="d-flex flex-column align-items-center">
                                        <div>{{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $latest->user?->name ?? '---') }}</div>
                                        
                                    </div>
                                </td>

                                {{-- Unified comment cell --}}
                                <td class="text-start" style="vertical-align: middle;">
                                    {{-- Latest comment --}}
                                    <div class="border rounded-3 p-2 mb-2 bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                @if($latest->approved)
                                                    <span class="badge bg-success me-1"><i data-feather="check"></i></span>
                                                @else
                                                    <span class="badge bg-danger me-1"><i data-feather="x"></i></span>
                                                @endif
                                                {{ $latest->explanation }}
                                            </span>
                                            <small class="text-muted">
                                                {{ Jalalian::fromDateTime($latest->updated_at)->format('Y/m/d') }}
                                            </small>
                                        </div>
                                    </div>

                                    {{-- Older comments (crossed full width) --}}
                                    @foreach($older as $old)
                                        <div class="border rounded-3 p-2 mb-2 position-relative text-decoration-line-through opacity-75">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span>
                                                    @if($old->approved)
                                                        <span class="badge bg-success me-1"><i data-feather="check"></i></span>
                                                    @else
                                                        <span class="badge bg-danger me-1"><i data-feather="x"></i></span>
                                                    @endif
                                                    {{ $old->explanation }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ Jalalian::fromDateTime($old->updated_at)->format('Y/m/d') }}
                                                </small>
                                            </div>
                                            {{-- line through full row --}}
                                            <div style="position:absolute;top:50%;left:0;width:100%;height:1px;background-color:#999;opacity:0.5;"></div>
                                        </div>
                                    @endforeach
                                </td>

                                {{-- Latest comment date --}}
                                <td>{{ Jalalian::fromDateTime($latest->updated_at)->format('Y/m/d') }}</td>

                                {{-- Actions --}}
                                @can('tender-comments.delete')
                                    <td>
                                        <form action="{{ route('tender-comments.destroy', $latest->id) }}" method="POST"
                                            onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')" class="d-inline">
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
            <p class="text-muted text-center my-3">هیچ نظری ثبت نشده است.</p>
        @endif


        <!-- Status Update -->
        @if($uniqueCommentersCount >= 4)
            @can('central-office.tenders.update')
                <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="d-flex gap-3 justify-content-start">
                    @csrf
                    @method('PUT')
                    <label>شرکت در مناقصه :</label>
                    <input type="hidden" name="status" value="approved" id="status-approved">
                    <input type="hidden" name="status" value="rejected" id="status-rejected">

                    <button type="submit" name="status" value="approved" class="btn btn-outline-success rounded-pill px-4">
                        ✔
                    </button>

                    <button type="submit" name="status" value="rejected" class="btn btn-outline-danger rounded-pill px-4">
                         ✖
                    </button>
                </form>
            @endcan
        @endif 
    </div>


    <!-- User Comment Form -->
    @can('central-office.tender-details.create')
        @if($tender->status === 'in_progress')
            <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
                <h5 class="fw-semibold mb-3">ثبت نظر جدید</h5>

                @php
                    $hasUserComment = $tender->tenderComments->contains('user_id', auth()->user()->id);
                @endphp

                <form action="{{ route('tender-comments.store') }}" method="POST" class="d-flex flex-wrap align-items-start gap-3">
                    @csrf
                    <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                <div class="flex-grow-0" style="min-width: 180px;">
                    <label class="form-label fw-semibold d-block text-center mb-2">پاسخ شما</label>

                    <div class="d-flex flex-column gap-2">

                        <!-- Agree -->
                        <label for="approved_yes" 
                            class="d-flex align-items-center justify-content-center rounded-pill py-2 border shadow-sm option-green"
                            style="cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';"
                        >
                            <input class="form-check-input mx-2" type="radio" 
                                name="approved" id="approved_yes" value="1"
                                {{ old('approved') == 1 ? 'checked' : '' }}>
                            <span class="fw-semibold text-success">موافق هستم</span>
                        </label>

                        <!-- Disagree -->
                        <label for="approved_no" 
                            class="d-flex align-items-center justify-content-center rounded-pill py-2 border shadow-sm option-red"
                            style="cursor: pointer; transition: all 0.2s;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';"
                        >
                            <input class="form-check-input mx-2" type="radio" 
                                name="approved" id="approved_no" value="0"
                                {{ old('approved') === '0' ? 'checked' : '' }}>
                            <span class="fw-semibold text-danger">موافق نیستم</span>
                        </label>

                    </div>
                </div>
                   <div class="flex-grow-1">
                        <label class="form-label fw-semibold">
                            توضیح
                            @if($hasUserComment)
                                <span class="text-danger small"> (الزامی)</span>
                            @else
                                <span class="text-muted small"> (اختیاری )</span>
                            @endif
                        </label>

                        <input
                            type="text"
                            name="explanation"
                            class="form-control rounded-pill"
                            placeholder="توضیح خود را وارد کنید"
                            value="{{ old('explanation') }}"
                            {{ $hasUserComment ? 'required' : '' }}
                        >
                    </div>

                    <div class="flex-grow-0 align-self-end">
                        <button type="submit" class="btn btn-success rounded-pill px-4">ثبت نظر جدید</button>
                    </div>
                </form>
            </div>
        @endif
    @endcan

    <!-- Navigation Between Tenders (Filtered by Same Status) -->
    @php
        $previousTender = \App\Models\Tender::where('status', $tender->status)
            ->where('id', '<', $tender->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextTender = \App\Models\Tender::where('status', $tender->status)
            ->where('id', '>', $tender->id)
            ->orderBy('id', 'asc')
            ->first();
    @endphp

    <div class="modern-pagination d-flex justify-content-between align-items-center mt-4" dir="rtl">
        <div class="modern-pagination__nav d-flex gap-2">
            <!-- Previous Button -->
            @if($previousTender)
                <a href="{{ route('tenders.show', $previousTender->id) }}" 
                class="btn btn-sm btn-outline-primary rounded-pill px-4">
                      قبلی
                </a>
            @else
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-4" disabled>
                      قبلی
                </button>
            @endif

            <!-- Next Button -->
            @if($nextTender)
                <a href="{{ route('tenders.show', $nextTender->id) }}" 
                class="btn btn-sm btn-outline-primary rounded-pill px-4">
                     بعدی 
                </a>
            @else
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-4" disabled>
                     بعدی 
                </button>
            @endif
        </div>
    </div>



</div> 
@endcomponent
