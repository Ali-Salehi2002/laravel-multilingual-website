@component('admin.layouts.content', ['title' => 'مناقصات اظهار نظر شده'])

<div class="container-fluid py-3" dir="rtl">

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body table-responsive p-2">
            <table class="table table-sm align-middle text-center m-0">
                <thead class="table-light small">
                    <tr>
                        <th>عنوان مناقصه</th>
                        @php
                            // Collect all unique usernames who have commented
                            $allUsers = collect();
                            foreach($tenders as $t) {
                                $allUsers = $allUsers->merge($t->comments->pluck('user.name'));
                            }
                            $allUsers = $allUsers->unique();
                        @endphp
                        @foreach($allUsers as $username)
                            <th>{{ $username }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenders as $tender)
                        <tr>
                            <td>{{ $tender->title }}</td>
                            @foreach($allUsers as $username)
                                @php
                                    $comment = $tender->comments->firstWhere('user.name', $username);
                                @endphp
                                <td class="text-center">
                                    @if($comment)
                                        @if($comment->approved)
                                            <span class="badge bg-success"><i data-feather="check"></i></span>
                                        @else
                                            <span class="badge bg-danger"><i data-feather="x"></i></span>
                                        @endif
                                    @else
                                        —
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
