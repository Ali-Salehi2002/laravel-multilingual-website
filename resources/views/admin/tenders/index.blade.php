@component('admin.layouts.content', ['title' => 'لیست مناقصات'])

<div class="container-fluid py-3" dir="rtl">
    <div class="row g-3"> 

        <!-- Sidebar / Filter Section --> 
        <div class="col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body py-3 px-3">
                    <h6 class="fw-bold mb-3 text-primary">فیلتر بر اساس وضعیت</h6>
                
                    <div class="list-group small">
                        {{-- Supervision / صندوق نظارت --}}
                        @if($hasInProgress)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => 'supervision'])) }}"
                            class="list-group-item list-group-item-action rounded-pill mb-2 {{ $status === 'supervision' ? 'active' : '' }}">
                                صندوق ورودی ({{ $statusCounts['supervision'] ?? 0 }})
                            </a>
                        @endif

                        {{-- مشاهده نظرات --}}
                        <a href="{{ route('tenders.reviewed') }}"
                        class="list-group-item list-group-item-action rounded-pill mb-2 {{ request()->routeIs('tenders.reviewed') ? 'active' : '' }}">
                            مشاهده نظرات
                        </a>

                        {{-- DB statuses --}}
                        @foreach($dbStatuses as $key => $label)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => $key])) }}"
                            class="list-group-item list-group-item-action rounded-pill mb-2 {{ $status === $key ? 'active' : '' }}">
                                {{ $label }} ({{ $statusCounts[$key] ?? 0 }})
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
                <h5 class="fw-bold text-primary m-0">لیست مناقصات</h5>

                <!-- Right controls: search + buttons -->
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 w-100 w-md-auto">

                    <!-- Search form -->
                    <form method="GET" class="d-flex flex-grow-1 flex-md-grow-0 gap-1" action="{{ route('tenders.index') }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        <input type="text" name="search" value="{{ $search ?? '' }}"
                            class="form-control form-control-sm rounded-pill text-center flex-grow-1"
                            placeholder="جستجو در عنوان و کارفرما">
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill d-flex align-items-center gap-1">
                            <i data-feather="search"></i>
                        </button>
                    </form>

                    <!-- Action buttons -->
                    @can('tenders.create')
                        <div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('tenders.create') }}" class="btn btn-success btn-sm rounded-pill px-3 d-flex align-items-center gap-1">
                                <i class="bi bi-plus-circle"></i> افزودن
                            </a>
                            <a href="{{ route('tenders.export.html', ['status' => $status]) }}"
                                class="btn btn-outline-danger btn-sm rounded-pill px-3 d-flex align-items-center gap-1" target="_blank">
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
                                @if(!in_array(request('status'), ['supervision']))
                                    <th>
                                        مبلغ (ریال)<br>
                                        مهلت دریافت اسناد
                                    </th>
                                    <th>مهلت ارسال پاکت‌های پیشنهاد</th>
                                @else
                                    <th>
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'amount', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                            مبلغ (ریال)
                                            @if(request('sort') === 'amount')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="icon-sort"></i>
                                            @else
                                                <i data-feather="chevron-up" class="icon-sort text-muted opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'document_receive_date', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                            مهلت دریافت اسناد
                                            @if(request('sort') === 'document_receive_date')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="icon-sort"></i>
                                            @else
                                                <i data-feather="chevron-up" class="icon-sort text-muted opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                @endif
                                <th>
                                    تاریخ بازدید
                                </th>
                                <th>عملیات</th>
                            </tr>
                        </thead>


                        <tbody>
                            @php
                                $userId = auth()->user()->id;
                                $currentPageTenders = $tenders->items();
                                $hasUncommented = false;
                                $hasCommented = false;
                                
                                // Check if we have both types on current page
                                foreach ($currentPageTenders as $tender) {
                                    if ($tender->tenderComments->where('user_id', $userId)->isEmpty()) {
                                        $hasUncommented = true;
                                    } else {
                                        $hasCommented = true;
                                    }
                                }
                                
                                // Initialize flags for tracking section headers
                                $uncommentedHeaderShown = false;
                                $commentedHeaderShown = false;
                            @endphp

                            @if($status === 'supervision' && $hasUncommented)
                                <!-- Un-commented Section Header -->
                                <tr class="section-divider">
                                    <td colspan="7" class="bg-warning bg-opacity-10 fw-bold text-dark py-2">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        مناقصات نیازمند بررسی شما
                                    </td>
                                </tr>
                                @php $uncommentedHeaderShown = true; @endphp
                            @endif

                            @forelse($tenders as $tender)
                                @php
                                    $userCanComment = auth()->user()->can('tender-comments.create');
                                    $userHasCommented = $tender->tenderComments->where('user_id', $userId)->isNotEmpty();
                                    $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                    
                                    // Check if we need to show commented section header
                                    $showCommentedHeader = false;
                                    if ($status === 'supervision' && $userHasCommented && !$commentedHeaderShown && $uncommentedHeaderShown) {
                                        $showCommentedHeader = true;
                                        $commentedHeaderShown = true;
                                    }
                                @endphp

                                <!-- Commented Section Header -->
                                @if($showCommentedHeader)
                                    <tr class="section-divider">
                                        <td colspan="7" class="bg-success bg-opacity-10 fw-bold text-dark py-2">
                                            <i class="bi bi-check-circle me-2"></i>
                                            مناقصات بررسی شده توسط شما
                                        </td>
                                    </tr>
                                @endif

                                <tr 
                                    class="tender-row"
                                    style="
                                        @can('tenders.update')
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
                                    @can('tenders.update')
                                        data-bs-toggle="collapse"
                                        data-bs-target="#comments-{{ $tender->id }}"
                                    @endcan
                                >

                                    {{-- Row number --}}
                                    <td class="fw-semibold">{{ $loop->iteration }}</td>
                                    <td>{{ $tender->title }}</td>
                                    <td>{{ $tender->employer }}</td>
                                    <td class="text-center">
                                        @if(!in_array(request('status'), ['supervision']))
                                            {{ number_format($tender->amount) }}<hr class="m-1">
                                            {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                        @else
                                            {{ number_format($tender->amount) }}
                                        @endif
                                    </td>

                                    @if(!in_array(request('status'), ['supervision']))
                                        <td class="text-center">
                                            {{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
                                        </td>
                                    @else
                                        <td class="text-center">
                                            {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                        </td> 
                                    @endif 

                                    <td class="text-center">
                                        {{ $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}
                                        <hr class="m-1">
                                        {{ isset($tender->mandatory_visit) 
                                            ? ($tender->mandatory_visit ? 'اجباری' : 'اختیاری') 
                                            : '-' 
                                        }}
                                    </td>

                                    <td class="tenders-btn">
                                        <div class="d-flex justify-content-center gap-1">
                                            @can('tenders.view')
                                                <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                                    <i data-feather="eye"></i>
                                                </a>
                                            @endcan

                                            @can('tenders.controle')
                                                @if(in_array($tender->status, ['approved', 'participated', 'won']))
                                                    <a href="{{ route('tender_controles.show', $tender->id) }}" 
                                                    class="btn btn-sm btn-outline-success rounded-pill" 
                                                    title="کنترل مناقصه">
                                                        <i data-feather="clipboard"></i>
                                                    </a>
                                                @endif
                                            @endcan

                                            @can('tenders.edit')
                                                <a href="{{ route('tenders.edit', $tender->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                    <i data-feather="edit"></i>
                                                </a>
                                            @endcan

                                            @can('tenders.delete')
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
                                </tr> 

                                {{-- Collapsible Comments --}}
                                <tr class="tender-row" data-bs-target="#comments-{{ $tender->id }}" style="cursor: pointer;">
                                    <td colspan="7" class="p-0 border-0">
                                        <div class="comment-wrapper">
                                            <div class="collapse comment-collapse" id="comments-{{ $tender->id }}">
                                                <div class=" bg-light border-top">
                                                    {{-- Compact User Status Table --}}
                                                    @php
                                                        $latestComments = $tender->tenderComments
                                                            ->groupBy('user_id')
                                                            ->map(fn($comments) => $comments->sortByDesc('updated_at')->first());
                                                    @endphp
                                                    
                                                    @if($latestComments->count() > 0)
                                                        <div class="table-responsive ">
                                                            <table class="table text-center align-middle compact-user-status-table">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        @foreach($latestComments as $comment)
                                                                            <th>
                                                                                {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $comment->user?->name ?? '---') }}
                                                                            </th>
                                                                        @endforeach
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        @foreach($latestComments as $comment)
                                                                            <td>
                                                                                @if($comment->approved)
                                                                                    <span class="text-success fs-4">✔</span>
                                                                                @else
                                                                                    <span class="text-danger fs-4">✖</span>
                                                                                @endif
                                                                            </td>
                                                                        @endforeach
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <p class="text-center text-muted">هیچ نظری ثبت نشده است</p>
                                                    @endif

                                                    
                                                    {{-- Approve/Reject buttons --}}
                                                    @can('tenders.update')
                                                        @php
                                                            $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                                        @endphp
                                                        @if($uniqueCommentersCount >= 4)
                                                            <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="d-flex gap-2 justify-content-start pb-1">
                                                                @csrf
                                                                @method('PUT')

                                                                <label class="me-2">شرکت در مناقصه :</label>

                                                                <button type="submit" name="status" value="approved" class="btn btn-outline-success rounded-pill px-3">
                                                                    ✔
                                                                </button>

                                                                <button type="submit" name="status" value="rejected" class="btn btn-outline-danger rounded-pill px-3">
                                                                    ✖
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted py-3">هیچ مناقصه‌ای ثبت نشده است.</td>
                                </tr>
                            @endforelse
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

