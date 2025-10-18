@component('admin.layouts.content', ['title' => 'مناقصات اظهار نظر شده'])

<div class="container-fluid py-3" dir="rtl">

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body table-responsive p-2">
                    
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center m-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-semibold">  نظرات </h5>
                </div>

                <a href="{{ route('tenders.index', ['status' => 'not_reviewed']) }}" 
                class="btn btn-outline-secondary rounded-pill px-4">
                    بازگشت به لیست مناقصات
                </a>
            </div>

            <table class="table table-sm align-middle text-center m-0">
                <thead class="table-light small">
                    <tr>
                        <th>عنوان مناقصه</th>

                        @php
                            // جمع‌آوری نام تمام کاربران یکتا که نظر داده‌اند
                            $allUsers = collect();
                            foreach($tenders as $t) {
                                $allUsers = $allUsers->merge($t->tenderComments->pluck('user.name'));
                            }
                            $allUsers = $allUsers->unique()->values();
                        @endphp

                        @foreach($allUsers as $username)
                            <th>
                                {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $username ?? '---') }}
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse($tenders as $tender)
                        <tr>
                            <td class="fw-semibold">{{ $tender->title }}</td>

                            @foreach($allUsers as $username)
                                @php
                                    // پیدا کردن آخرین نظر کاربر برای این مناقصه
                                    $comment = $tender->tenderComments
                                        ->where('user.name', $username)
                                        ->sortByDesc('created_at')
                                        ->first();
                                @endphp

                                <td class="text-center">
                                    @if($comment)
                                        @if($comment->approved)
                                            <span class="badge bg-success d-inline-flex align-items-center gap-1">
                                                <i data-feather="check" class="small"></i> 
                                            </span>
                                        @else
                                            <span class="badge bg-danger d-inline-flex align-items-center gap-1">
                                                <i data-feather="x" class="small"></i> 
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ $allUsers->count() + 1 }}" class="text-muted py-3">
                                هیچ مناقصه‌ای ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
                <div class="modern-pagination__nav">
                    <a href="{{ $tenders->previousPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary {{ $tenders->onFirstPage() ? 'disabled' : '' }}">
                        قبلی
                    </a>
                    <a href="{{ $tenders->nextPageUrl() ?? '#' }}" 
                       class="btn btn-sm btn-outline-primary {{ !$tenders->hasMorePages() ? 'disabled' : '' }}">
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

@endcomponent
