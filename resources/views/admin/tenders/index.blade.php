@component('admin.layouts.content', ['title' => 'لیست مناقصات'])

<div class="container-fluid py-3" dir="rtl">
    <div class="row g-3"> 

        <!-- Sidebar / Filter Section --> 
        <div class="col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body py-3 px-2">
                    <h6 class="fw-bold mb-3 text-primary">فیلتر بر اساس وضعیت</h6>
                
                    <div class="list-group small">
                        {{-- Supervision / صندوق نظارت --}}
                        @if($hasInProgress)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => 'supervision'])) }}"
                            class="list-group-item list-group-item-action rounded-pill mb-2 d-flex justify-content-between {{ $status === 'supervision' ? 'active' : '' }}">
                                صندوق ورودی
                                <span>({{ $statusCounts['supervision'] ?? 0 }})</span>
                            </a>
                        @endif 

                        {{-- مشاهده نظرات --}}
                        <a href="{{ route('tenders.reviewed') }}"
                        class="list-group-item list-group-item-action rounded-pill mb-2 d-flex justify-content-between {{ request()->routeIs('tenders.reviewed') ? 'active' : '' }}">
                            مشاهده نظرات
                            <span></span>
                        </a>

                        {{-- DB statuses --}}
                        @foreach($dbStatuses as $key => $label)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => $key])) }}"
                            class="list-group-item list-group-item-action rounded-pill mb-2 d-flex justify-content-between {{ $status === $key ? 'active' : '' }}">
                                {{ $label }}
                                <span>({{ $statusCounts[$key] ?? 0 }})</span>
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>


        <!-- Main Content -->
        <div class="col-lg-10">

        <!-- Header -->
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center py-2 gap-2">

                <!-- Title -->
                <h5 class="fw-bold text-primary m-0 fs-6 fs-md-5">لیست مناقصات</h5>
                <!-- fs-6 on mobile, fs-5 on md+ screens -->

                <!-- Right controls: search + buttons -->
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2 w-100 w-md-auto">

                    <!-- Search form -->
                    <form method="GET" class="d-flex flex-grow-1 flex-md-grow-0 gap-1" action="{{ route('tenders.index') }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        <input type="text" name="search" value="{{ $search ?? '' }}"
                            class="form-control form-control-sm rounded-pill text-center flex-grow-1 fs-6 fs-md-5"
                            placeholder=" جستجو ">
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill d-flex justify-content-center align-items-center">
                            <i data-feather="search" class="align-middle"></i>
                        </button>
                    </form>

                    <!-- Action buttons -->
                    @can('central-office.tenders.create')
                        <div class="d-flex flex-wrap gap-1 justify-content-start">
                            <a href="{{ route('tenders.create') }}" 
                                class="btn btn-success btn-sm rounded-pill px-3 d-flex align-items-center gap-1 fs-6 fs-md-5">
                                <i class="bi bi-plus-circle"></i> افزودن
                            </a>
                            <a href="{{ route('tenders.export.html', ['status' => $status]) }}"
                                class="btn btn-outline-danger btn-sm rounded-pill px-3 d-flex align-items-center gap-1 fs-6 fs-md-5" target="_blank">
                                <i class="bi bi-file-earmark-pdf"></i> خروجی PDF
                            </a>
                        </div>
                    @endcan

                </div>

            </div>
        </div>



            <!-- Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body table-responsive p-2">
                    <table class="table table-bold-border table-sm align-middle text-center m-0">
                        <thead class="table-light small">
                            <tr>
                                @if(in_array($status, ['supervision','participated','approved']))
                                    <th>#</th>
                                    <th>شرح </th>
                                    <th>توضیحات</th>
                                    <th>عملیات</th>
                                @else
                                    <th>#</th>
                                    <th>
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'title', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                            عنوان
                                            @if(request('sort') === 'title')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="icon-sort"></i>
                                            @else
                                                <i data-feather="chevron-up" class="icon-sort text-muted opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'employer', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                            کارفرما
                                            @if(request('sort') === 'employer')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="icon-sort"></i>
                                            @else
                                                <i data-feather="chevron-up" class="icon-sort text-muted opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        مبلغ (ریال)<br>
                                        مهلت دریافت اسناد
                                    </th>
                                    <th>مهلت ارسال پاکت‌های پیشنهاد</th>
                                    <th>عملیات</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $userId = auth()->user()->id;
                                $currentPageTenders = collect($tenders->items());
                                $uncommented = $currentPageTenders->filter(function($t){
                                    return $t->tenderComments->where('user_id', auth()->user()->id)->isEmpty();
                                });
                                $commented = $currentPageTenders->filter(function($t){
                                    return $t->tenderComments->where('user_id', auth()->user()->id)->isNotEmpty();
                                });
                            @endphp
                            {{-- Supervision: Un-commented first --}}
                            @if($status === 'supervision' && $uncommented->count() > 0)
                                <tr class="section-divider">
                                    <td colspan="4" class="bg-warning bg-opacity-10 fw-bold text-dark py-2">
                                        <i class="bi bi-exclamation-circle me-2"></i> مناقصات نیازمند بررسی شما
                                    </td>
                                </tr>
                                @foreach($uncommented as $tender)
                                    @php
                                        $userCanComment = auth()->user()->can('tender-comments.create');
                                        $userHasCommented = $tender->tenderComments->where('user_id', $userId)->isNotEmpty();
                                        $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                    @endphp
                                <tr class="tender-row"
                                    style="
                                        @can('central-office.tenders.update')
                                            @if($uniqueCommentersCount >= 4)
                                                background-color: #c9ffc9; cursor:pointer;
                                            @elseif($userCanComment && !$userHasCommented)
                                                background-color: #fdff90; cursor:pointer;
                                            @else
                                                cursor:pointer;
                                            @endif
                                        @else
                                            @if($userCanComment && !$userHasCommented)
                                                background-color: #fdff90; cursor:pointer;
                                            @else
                                                cursor:pointer;
                                            @endif
                                        @endcan
                                    "
                                    @can('central-office.tenders.update')
                                        data-bs-toggle="collapse"
                                        data-bs-target="#comments-{{ $tender->id }}"
                                    @endcan
                                >

                                    {{-- Row number and cells --}}
                                    @if(in_array($status, ['supervision','participated','approved']))
                                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $tender->title }}</strong><br>
                                            <span class="text-muted">{{ $tender->employer }}</span>
                                        </td>
                                        <td> 
                                            @if($status === 'supervision')
                                                مبلغ: <span class="fw-bold">{{ number_format($tender->amount) }}</span><br>
                                                دریافت اسناد: <span>{{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}</span><br>
                                                ارسال اسناد: <span>{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</span><br>
                                            @elseif($status === 'participated')
                                                نوع مناقصه: <span class="fw-bold">{{ ($tender->is_two_stage ?? false) ? 'دو مرحله‌ای' : 'یک مرحله‌ای' }}</span><br>
                                                بازگشایی پاکت: 
                                                <span>
                                                    {{ $tender->envelope_opening_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->envelope_opening_date)->format('Y/m/d') : '-' }}
                                                </span>
                                            @else {{-- approved --}}
                                                 
                                                @php
                                                    $controle = $tender->tenderControle ?? null;
                                                    $controleStatus = '-';
                                                    if ($controle) {
                                                        $controleStatus = $controle->documents_status
                                                            ?? $controle->participation_status
                                                            ?? $controle->final_result
                                                            ?? '-';
                                                    }
                                                @endphp
                                                <span class="fw-bold">{{ $controleStatus }}</span><br>
                                                ارسال اسناد: <span>{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</span><br>
                                                تاریخ بازدید: <span>{{ $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}</span>
                                             @endif
                                         </td>
                                         <td>
                                             <div class="d-flex justify-content-center gap-1 tenders-btn">
                                                 @can('central-office.tender-details.show')
                                                 <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                     <i data-feather="eye"></i>
                                                 </a>
                                                 @endcan
                                                 @can('central-office.tender-details.controle')
                                                     @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                         <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                         class="btn btn-sm btn-outline-success rounded-pill"
                                                         title="کنترل مناقصه">
                                                             <i data-feather="clipboard"></i>
                                                         </a>
                                                     @endif
                                                 @endcan
                                                 @can('central-office.tenders.edit')
                                                 <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                     <i data-feather="edit"></i>
                                                 </a>
                                                 @endcan
                                                 @can('central-office.tenders.delete')
                                                 <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                     onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                     @csrf
                                                     @method('DELETE')
                                                     <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                         <i data-feather="trash-2"></i>
                                                     </button>
                                                 </form>
                                                 @endcan
                                             </div>
                                         </td>
                                     @else
                                         <td class="fw-semibold">{{ $loop->iteration }}</td>
                                         <td>{{ $tender->title }}</td>
                                         <td>{{ $tender->employer }}</td>
                                         <td class="text-center">
                                             {{ number_format($tender->amount) }}<hr class="m-1">
                                             {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                         </td>
                                         <td class="text-center">
                                             {{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
                                         </td>
                                         <td class="tenders-btn">
                                             <div class="d-flex justify-content-center gap-1">
                                                 @can('central-office.tenders.view')
                                                     <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                         <i data-feather="eye"></i>
                                                     </a>
                                                 @endcan
                                                 @can('central-office.tender-details.controle')
                                                     @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                         <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                         class="btn btn-sm btn-outline-success rounded-pill"
                                                         title="کنترل مناقصه">
                                                             <i data-feather="clipboard"></i>
                                                         </a>
                                                     @endif
                                                 @endcan
                                                 @can('central-office.tenders.edit')
                                                     <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                         <i data-feather="edit"></i>
                                                     </a>
                                                 @endcan
                                                 @can('central-office.tenders.delete')
                                                     <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                         onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                         @csrf
                                                         @method('DELETE')
                                                         <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                             <i data-feather="trash-2"></i>
                                                         </button>
                                                     </form>
                                                 @endcan
                                             </div>
                                         </td>
                                     @endif
                                 </tr>

                                {{-- Collapsible Comments --}}
                                <tr class="tender-row" data-bs-target="#comments-{{ $tender->id }}" style="cursor: pointer;">
                                    <td colspan="{{ in_array($status, ['supervision','participated','approved']) ? 4 : 6 }}" class="p-0 border-0">
                                        <div class="comment-wrapper">
                                            <div class="collapse comment-collapse" id="comments-{{ $tender->id }}">
                                                <div class=" bg-light border-top">
                                                    @php
                                                        $latestComments = $tender->tenderComments
                                                            ->groupBy('user_id')
                                                            ->map(fn($comments) => $comments->sortByDesc('updated_at')->first());
                                                    @endphp
                                                    @if($latestComments->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table text-center align-middle compact-user-status-table mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="small">کاربر</th>
                                                                        <th class="small">آخرین نظر</th>
                                                                        <th class="small">تاریخ</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($latestComments as $comment)
                                                                        <tr>
                                                                            <td class="small">
                                                                                @php
                                                                                    // Clean the name by removing known prefixes (and optionally more names)
                                                                                    $rawName = optional($comment->user)->name ?? '';
                                                                                    $cleanName = preg_replace('/^(رسول|مهندس|آقای)\s*/u', '', $rawName);
                                                                                @endphp

                                                                                {{ $cleanName ?: 'نامشخص' }}
                                                                            </td>

                                                                            <td class="text-center small">
                                                                                {{ $comment->approved ? '✅' : '❌' }}
                                                                            </td>
                                                                            <td class="small">{{ \Morilog\Jalali\Jalalian::fromDateTime($comment->updated_at)->format('Y/m/d H:i') }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-muted text-center py-2 small">نظری ثبت نشده است.</div>
                                                    @endif

                                                    @if($uniqueCommentersCount >= 4)
                                                        @can('central-office.tenders.update')
                                                            <div class="d-flex justify-content-center py-3 border-top">
                                                                <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="d-flex gap-3 justify-content-center">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <label class="fw-bold mt-1">شرکت در مناقصه :</label>

                                                                    <button type="submit" name="status" value="approved" class="btn btn-outline-success rounded-pill px-4">
                                                                        ✔
                                                                    </button>

                                                                    <button type="submit" name="status" value="rejected" class="btn btn-outline-danger rounded-pill px-4">
                                                                        ✖
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endcan
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endif

                            {{-- Supervision: Commented later --}}
                            @if($status === 'supervision' && $commented->count() > 0)
                                <tr class="section-divider">
                                    <td colspan="4" class="bg-success bg-opacity-10 fw-bold text-dark py-2">
                                        <i class="bi bi-check-circle me-2"></i> مناقصات بررسی شده توسط شما
                                    </td>
                                </tr>
                                @foreach($commented as $tender)
                                    @php
                                        $userCanComment = auth()->user()->can('tender-comments.create');
                                        $userHasCommented = $tender->tenderComments->where('user_id', $userId)->isNotEmpty();
                                        $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                    @endphp
                                    {{-- Repeat the same row rendering as above --}}
                                <tr class="tender-row"
                                    style="
                                        @can('central-office.tenders.update')
                                            @if($uniqueCommentersCount >= 4)
                                                background-color: #c9ffc9; cursor:pointer;
                                            @elseif($userCanComment && !$userHasCommented)
                                                background-color: #fdff90; cursor:pointer;
                                            @else
                                                cursor:pointer;
                                            @endif
                                        @else
                                            @if($userCanComment && !$userHasCommented)
                                                background-color: #fdff90; cursor:pointer;
                                            @else
                                                cursor:pointer;
                                            @endif
                                        @endcan
                                    "
                                    @can('central-office.tenders.update')
                                        data-bs-toggle="collapse"
                                        data-bs-target="#comments-{{ $tender->id }}"
                                    @endcan
                                >
                                    @if(in_array($status, ['supervision','participated','approved']))
                                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $tender->title }}</strong><br>
                                            <span class="text-muted">{{ $tender->employer }}</span>
                                        </td>
                                        <td>
                                            @if($status === 'supervision')
                                                مبلغ: <span class="fw-bold">{{ number_format($tender->amount) }}</span><br>
                                                دریافت اسناد: <span>{{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}</span><br>
                                                ارسال اسناد: <span>{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</span>
                                            @elseif($status === 'participated')
                                                نوع مناقصه: <span class="fw-bold">{{ ($tender->is_two_stage ?? false) ? 'دو مرحله‌ای' : 'یک مرحله‌ای' }}</span><br>
                                                بازگشایی پاکت:
                                                <span>
                                                    {{ $tender->envelope_opening_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->envelope_opening_date)->format('Y/m/d') : '-' }}
                                                </span>
                                                @else {{-- approved --}}
                                                وضعیت کنترل:
                                                @php
                                                    $controle = $tender->tenderControle ?? null;
                                                    $controleStatus = '-';
                                                    if ($controle) {
                                                        $controleStatus = $controle->documents_status
                                                            ?? $controle->participation_status
                                                            ?? $controle->final_result
                                                            ?? '-';
                                                    }
                                                @endphp
                                                <span class="fw-bold">{{ $controleStatus }}</span><br>
                                                ارسال اسناد: <span>{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</span><br>
                                                تاریخ بازدید: <span>{{ $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-1 tenders-btn">
                                                @can('central-office.tenders.view')
                                                <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                    <i data-feather="eye"></i>
                                                </a>
                                                @endcan
                                                @can('central-office.tender-details.controle')
                                                    @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                        <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                        class="btn btn-sm btn-outline-success rounded-pill"
                                                        title="کنترل مناقصه">
                                                            <i data-feather="clipboard"></i>
                                                        </a>
                                                    @endif
                                                @endcan
                                                @can('central-office.tenders.edit')
                                                <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                @endcan
                                                @can('central-office.tenders.delete')
                                                <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                    onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                        <i data-feather="trash-2"></i>
                                                    </button>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                    @else
                                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $tender->title }}</td>
                                        <td>{{ $tender->employer }}</td>
                                        <td class="text-center">
                                            {{ number_format($tender->amount) }}<hr class="m-1">
                                            {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
                                        </td>
                                        <td class="tenders-btn">
                                            <div class="d-flex justify-content-center gap-1">
                                                @can('central-office.tenders.view')
                                                    <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                @endcan
                                                @can('central-office.tender-details.controle')
                                                    @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                        <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                        class="btn btn-sm btn-outline-success rounded-pill"
                                                        title="کنترل مناقصه">
                                                            <i data-feather="clipboard"></i>
                                                        </a>
                                                    @endif
                                                @endcan
                                                @can('central-office.tenders.edit')
                                                    <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endcan
                                                @can('central-office.tenders.delete')
                                                    <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                        onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                            <i data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                                <tr class="tender-row" data-bs-target="#comments-{{ $tender->id }}" style="cursor: pointer;">
                                    <td colspan="{{ in_array($status, ['supervision','participated','approved']) ? 4 : 6 }}" class="p-0 border-0">
                                        <div class="comment-wrapper">
                                            <div class="collapse comment-collapse" id="comments-{{ $tender->id }}">
                                                <div class=" bg-light border-top">
                                                    @php
                                                        $latestComments = $tender->tenderComments
                                                            ->groupBy('user_id')
                                                            ->map(fn($comments) => $comments->sortByDesc('updated_at')->first());
                                                    @endphp
                                                    @if($latestComments->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table text-center align-middle compact-user-status-table mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="small">کاربر</th>
                                                                        <th class="small">آخرین نظر</th>
                                                                        <th class="small">تاریخ</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($latestComments as $comment)
                                                                        <tr>
                                                                            <td class="small">
                                                                                @php
                                                                                    // Clean the name by removing known prefixes (and optionally more names)
                                                                                    $rawName = optional($comment->user)->name ?? '';
                                                                                    $cleanName = preg_replace('/^(رسول|مهندس|آقای)\s*/u', '', $rawName);
                                                                                @endphp

                                                                                {{ $cleanName ?: 'نامشخص' }}
                                                                            </td>

                                                                            <td class="text-center small">
                                                                                {{ $comment->approved ? '✅' : '❌' }}
                                                                            </td>
                                                                            <td class="small">{{ \Morilog\Jalali\Jalalian::fromDateTime($comment->updated_at)->format('Y/m/d H:i') }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-muted text-center py-2 small">نظری ثبت نشده است.</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endif

                            {{-- Non-supervision statuses: render all tenders normally --}}
                            @if($status !== 'supervision')
                                @foreach($tenders as $tender)
                                    @php
                                        $userCanComment = auth()->user()->can('tender-comments.create');
                                        $userHasCommented = $tender->tenderComments->where('user_id', $userId)->isNotEmpty();
                                        $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                    @endphp
                                    <tr class="tender-row"
                                        style="
                                            @can('central-office.tenders.update')
                                                @if($uniqueCommentersCount >= 4)
                                                    background-color: #c9ffc9; cursor:pointer;
                                                @elseif($userCanComment && !$userHasCommented)
                                                    background-color: #fdff90; cursor:pointer;
                                                @else
                                                    cursor:pointer;
                                                @endif
                                            @else
                                                @if($userCanComment && !$userHasCommented)
                                                    background-color: #fdff90; cursor:pointer;
                                                @else
                                                    cursor:pointer;
                                                @endif
                                            @endcan
                                        "
                                        @can('central-office.tenders.update')
                                            data-bs-toggle="collapse"
                                            data-bs-target="#comments-{{ $tender->id }}"
                                        @endcan
                                    >
                                        @if(in_array($status, ['participated','approved']))
                                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $tender->title }}</strong><br>
                                                <span class="text-muted">{{ $tender->employer }}</span>
                                            </td>
                                            <td>
                                                @if($status === 'participated')
                                                    نوع مناقصه: <span class="fw-bold">{{ ($tender->is_two_stage ?? false) ? 'دو مرحله‌ای' : 'یک مرحله‌ای' }}</span><br>
                                                    بازگشایی پاکت: 
                                                    <span>
                                                        {{ $tender->envelope_opening_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->envelope_opening_date)->format('Y/m/d') : '-' }}
                                                    </span>
                                                @else {{-- approved --}}
                                                    وضعیت کنترل:
                                                    @php
                                                        $controle = $tender->tenderControle ?? null;
                                                        $controleStatus = '-';
                                                        if ($controle) {
                                                            $controleStatus = $controle->documents_status
                                                                ?? $controle->participation_status
                                                                ?? $controle->final_result
                                                                ?? '-';
                                                        }
                                                    @endphp
                                                    <span class="fw-bold">{{ $controleStatus }}</span><br>
                                                ارسال اسناد: <span>{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</span><br>
                                                    تاریخ بازدید: <span>{{ $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1 tenders-btn">
                                                    @can('central-office.tenders.view')
                                                    <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('central-office.tender-details.controle')
                                                        @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                            <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                            class="btn btn-sm btn-outline-success rounded-pill"
                                                            title="کنترل مناقصه">
                                                                <i data-feather="clipboard"></i>
                                                            </a>
                                                        @endif
                                                    @endcan
                                                    @can('central-office.tenders.edit')
                                                    <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                    @endcan
                                                    @can('central-office.tenders.delete')
                                                    <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                        onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                            <i data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        @else
                                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                                            <td>{{ $tender->title }}</td>
                                            <td>{{ $tender->employer }}</td>
                                            <td class="text-center">
                                                {{ number_format($tender->amount) }}<hr class="m-1">
                                                {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
                                            </td>
                                            <td class="tenders-btn">
                                                <div class="d-flex justify-content-center gap-1">
                                                    @can('central-office.tenders.view')
                                                        <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                            <i data-feather="eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('central-office.tender-details.controle')
                                                        @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'not_participated']))
                                                            <a href="{{ route('tender_controles.show', $tender->id) }}"
                                                            class="btn btn-sm btn-outline-success rounded-pill"
                                                            title="کنترل مناقصه">
                                                                <i data-feather="clipboard"></i>
                                                            </a>
                                                        @endif
                                                    @endcan
                                                    @can('central-office.tenders.edit')
                                                        <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                            <i data-feather="edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('central-office.tenders.delete')
                                                        <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                            onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                                <i data-feather="trash-2"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                    <tr class="tender-row" data-bs-target="#comments-{{ $tender->id }}" style="cursor: pointer;">
                                        <td colspan="{{ in_array($status, ['participated','approved']) ? 4 : 6 }}" class="p-0 border-0">
                                            <div class="comment-wrapper">
                                                <div class="collapse comment-collapse" id="comments-{{ $tender->id }}">
                                                    <div class=" bg-light border-top">
                                                        @php
                                                            $latestComments = $tender->tenderComments
                                                                ->groupBy('user_id')
                                                                ->map(fn($comments) => $comments->sortByDesc('updated_at')->first());
                                                        @endphp
                                                        @if($latestComments->count() > 0)
                                                            <div class="table-responsive">
                                                                <table class="table text-center align-middle compact-user-status-table mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th class="small">کاربر</th>
                                                                            <th class="small">آخرین نظر</th>
                                                                            <th class="small">تاریخ</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($latestComments as $comment)
                                                                            <tr>
                                                                                <td class="small">
                                                                                @php
                                                                                    // Clean the name by removing known prefixes (and optionally more names)
                                                                                    $rawName = optional($comment->user)->name ?? '';
                                                                                    $cleanName = preg_replace('/^(رسول|مهندس|آقای)\s*/u', '', $rawName);
                                                                                @endphp

                                                                                {{ $cleanName ?: 'نامشخص' }}
                                                                            </td>

                                                                                <td class="text-center small">
                                                                                    {{ $comment->approved ? '✅' : '❌' }}
                                                                                </td>
                                                                                <td class="small">{{ \Morilog\Jalali\Jalalian::fromDateTime($comment->updated_at)->format('Y/m/d H:i') }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @else
                                                            <div class="text-muted text-center py-2 small">نظری ثبت نشده است.</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
                        <div class="modern-pagination__nav">
                            <a 
                                href="{{ $tenders->previousPageUrl() ?? '#' }}" 
                                class="btn btn-sm btn-outline-primary {{ $tenders->onFirstPage() ? 'disabled' : '' }}"
                            >
                                قبلی
                            </a>

                            <a 
                                href="{{ $tenders->nextPageUrl() ?? '#' }}" 
                                class="btn btn-sm btn-outline-primary {{ !$tenders->hasMorePages() ? 'disabled' : '' }}"
                            >
                                بعدی
                            </a>
                        </div>

                        <div class="modern-pagination__info text-muted small">
                            صفحه {{ $tenders->currentPage() }} از {{ $tenders->lastPage() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.tender-row');

    rows.forEach(row => {
        row.addEventListener('click', function () {
            const targetId = this.dataset.bsTarget || this.getAttribute('data-bs-target');
            const collapseEl = document.querySelector(targetId);
            if (!collapseEl) return;

            if (collapseEl.classList.contains('open')) {
                // close
                collapseEl.style.height = collapseEl.scrollHeight + 'px';
                requestAnimationFrame(() => {
                    collapseEl.style.height = '0px';
                });
                collapseEl.addEventListener('transitionend', () => {
                    collapseEl.classList.remove('open');
                }, { once: true });
            } else {
                // open
                collapseEl.classList.add('open');
                const height = collapseEl.scrollHeight;
                collapseEl.style.height = '0px';
                requestAnimationFrame(() => {
                    collapseEl.style.height = height + 'px';
                });
                collapseEl.addEventListener('transitionend', () => {
                    collapseEl.style.height = 'auto';
                }, { once: true });
            }
        });
    });
});
</script>

@endcomponent

