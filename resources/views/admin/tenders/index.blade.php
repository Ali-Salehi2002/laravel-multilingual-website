@component('admin.layouts.content', ['title' => 'لیست مناقصات'])
<div class="min-h-screen bg-gray-50" dir="rtl">
    <div class="flex flex-col lg:flex-row gap-6 p-6"> 

        <!-- Sidebar / Filter Section --> 
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-fit">
                <div class="p-6">
                    <h6 class="font-bold text-lg text-gray-900 mb-4">فیلتر بر اساس وضعیت</h6>
                
                    <div class="space-y-2">
                        {{-- Supervision / صندوق نظارت --}}
                        @if($hasInProgress)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => 'supervision'])) }}"
                            class="flex items-center justify-between px-4 py-3 text-sm rounded-lg transition-colors {{ $status === 'supervision' ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'text-gray-700 hover:bg-gray-50' }}">
                                <span>صندوق ورودی</span>
                                <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-xs">{{ $statusCounts['supervision'] ?? 0 }}</span>
                            </a>
                        @endif

                        {{-- مشاهده نظرات --}}
                        <a href="{{ route('tenders.reviewed') }}"
                        class="flex items-center justify-between px-4 py-3 text-sm rounded-lg transition-colors {{ request()->routeIs('tenders.reviewed') ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'text-gray-700 hover:bg-gray-50' }}">
                            <span>مشاهده نظرات</span>
                        </a>

                        {{-- DB statuses --}}
                        @foreach($dbStatuses as $key => $label)
                            <a href="{{ route('tenders.index', array_merge(request()->only('sort','direction'), ['status' => $key])) }}"
                            class="flex items-center justify-between px-4 py-3 text-sm rounded-lg transition-colors {{ $status === $key ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'text-gray-700 hover:bg-gray-50' }}">
                                <span>{{ $label }}</span>
                                <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-xs">{{ $statusCounts[$key] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>


        <!-- Main Content -->
        <div class="flex-1">

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <!-- Title -->
                    <h5 class="text-xl font-bold text-gray-900">لیست مناقصات</h5>

                    <!-- Right controls: search + buttons -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full lg:w-auto">

                        <!-- Search form -->
                        <form method="GET" class="flex flex-1 lg:flex-none gap-2" action="{{ route('tenders.index') }}">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                            <input type="hidden" name="direction" value="{{ request('direction') }}">
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                class="flex-1 lg:w-64 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="جستجو در عنوان و کارفرما">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors flex items-center gap-2">
                                <i data-feather="search" class="w-4 h-4"></i>
                                <span class="hidden sm:inline">جستجو</span>
                            </button>
                        </form>

                        <!-- Action buttons -->
                        @can('tenders.create')
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('tenders.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                                    <i data-feather="plus" class="w-4 h-4 ml-2"></i>
                                    افزودن
                                </a>
                                <a href="{{ route('tenders.export.html', ['status' => $status]) }}"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors" target="_blank">
                                    <i data-feather="file-text" class="w-4 h-4 ml-2"></i>
                                    خروجی PDF
                                </a>
                            </div>
                        @endcan

                    </div>
                </div>
            </div>
        </div>


            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr> 
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'title', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                    class="flex items-center gap-1 text-gray-500 hover:text-gray-700">
                                        عنوان
                                        @if(request('sort') === 'title')
                                            <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4"></i>
                                        @else
                                            <i data-feather="chevron-up" class="w-4 h-4 opacity-25"></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'employer', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                    class="flex items-center gap-1 text-gray-500 hover:text-gray-700">
                                        کارفرما
                                        @if(request('sort') === 'employer')
                                            <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4"></i>
                                        @else
                                            <i data-feather="chevron-up" class="w-4 h-4 opacity-25"></i>
                                        @endif
                                    </a>
                                </th>
                                @if(!in_array(request('status'), ['supervision']))
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        مبلغ (ریال)<br>
                                        مهلت دریافت اسناد
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مهلت ارسال پاکت‌های پیشنهاد</th>
                                @else
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'amount', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="flex items-center gap-1 text-gray-500 hover:text-gray-700">
                                            مبلغ (ریال)
                                            @if(request('sort') === 'amount')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4"></i>
                                            @else
                                                <i data-feather="chevron-up" class="w-4 h-4 opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ route('tenders.index', array_merge(request()->only('status'), ['sort' => 'document_receive_date', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}"
                                        class="flex items-center gap-1 text-gray-500 hover:text-gray-700">
                                            مهلت دریافت اسناد
                                            @if(request('sort') === 'document_receive_date')
                                                <i data-feather="{{ request('direction') === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4"></i>
                                            @else
                                                <i data-feather="chevron-up" class="w-4 h-4 opacity-25"></i>
                                            @endif
                                        </a>
                                    </th>
                                @endif
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                            </tr>
                        </thead>


                        <tbody class="bg-white divide-y divide-gray-200">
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
                                <tr class="bg-yellow-50">
                                    <td colspan="7" class="px-6 py-3 text-sm font-semibold text-yellow-800">
                                        <div class="flex items-center">
                                            <i data-feather="alert-circle" class="w-4 h-4 ml-2"></i>
                                            مناقصات نیازمند بررسی شما
                                        </div>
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
                                    class="tender-row hover:bg-gray-50 transition-colors cursor-pointer
                                        @can('tenders.update')
                                            @if($uniqueCommentersCount >= 4)
                                                bg-green-50 hover:bg-green-100
                                            @elseif($userCanComment && !$userHasCommented)
                                                bg-yellow-50 hover:bg-yellow-100
                                            @endif
                                        @else
                                            @if($userCanComment && !$userHasCommented)
                                                bg-yellow-50 hover:bg-yellow-100
                                            @endif
                                        @endcan
                                    "
                                    @can('tenders.update')
                                        data-bs-toggle="collapse"
                                        data-bs-target="#comments-{{ $tender->id }}"
                                    @endcan
                                >

                                    {{-- Row number --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $tender->title }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $tender->employer }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900 text-center">
                                        @if(!in_array(request('status'), ['supervision']))
                                            <div>{{ number_format($tender->amount) }}</div>
                                            <hr class="my-1">
                                            <div class="text-xs text-gray-500">{{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}</div>
                                        @else
                                            {{ number_format($tender->amount) }}
                                        @endif
                                    </td>

                                    @if(!in_array(request('status'), ['supervision']))
                                        <td class="px-6 py-4 text-sm text-gray-900 text-center">
                                            {{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}
                                        </td>
                                    @else
                                        <td class="px-6 py-4 text-sm text-gray-900 text-center">
                                            {{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}
                                        </td> 
                                    @endif 

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex justify-center gap-2">
                                            @can('tenders.view')
                                                <a href="{{ route('tenders.show', $tender->id) }}" class="inline-flex items-center px-3 py-1 border border-blue-300 text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                                    <i data-feather="eye" class="w-4 h-4"></i>
                                                </a>
                                            @endcan

                                            @can('tenders.controle')
                                                @if(in_array($tender->status, ['approved', 'participated', 'won']))
                                                    <a href="{{ route('tender_controles.show', $tender->id) }}" 
                                                    class="inline-flex items-center px-3 py-1 border border-green-300 text-green-700 bg-green-50 rounded-lg hover:bg-green-100 transition-colors" 
                                                    title="کنترل مناقصه">
                                                        <i data-feather="clipboard" class="w-4 h-4"></i>
                                                    </a>
                                                @endif
                                            @endcan

                                            @can('tenders.edit')
                                                <a href="{{ route('tenders.edit', $tender->id) }}" class="inline-flex items-center px-3 py-1 border border-blue-300 text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                                    <i data-feather="edit" class="w-4 h-4"></i>
                                                </a>
                                            @endcan

                                            @can('tenders.delete')
                                                <form action="{{ route('tenders.destroy', $tender->id) }}" method="POST"
                                                    onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-1 border border-red-300 text-red-700 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                                        <i data-feather="trash-2" class="w-4 h-4"></i>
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
                                                <div class="bg-gray-50 border-t border-gray-200">
                                                    {{-- Compact User Status Table --}}
                                                    @php
                                                        $latestComments = $tender->tenderComments
                                                            ->groupBy('user_id')
                                                            ->map(fn($comments) => $comments->sortByDesc('updated_at')->first());
                                                    @endphp
                                                    
                                                    @if($latestComments->count() > 0)
                                                        <div class="overflow-x-auto">
                                                            <table class="min-w-full divide-y divide-gray-200">
                                                                <thead class="bg-gray-100">
                                                                    <tr>
                                                                        @foreach($latestComments as $comment)
                                                                            <th class="px-4 py-2 text-sm font-medium text-gray-700 text-center">
                                                                                {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $comment->user?->name ?? '---') }}
                                                                            </th>
                                                                        @endforeach
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="bg-white divide-y divide-gray-200">
                                                                    <tr>
                                                                        @foreach($latestComments as $comment)
                                                                            <td class="px-4 py-2 text-center">
                                                                                @if($comment->approved)
                                                                                    <span class="text-green-600 text-xl">✔</span>
                                                                                @else
                                                                                    <span class="text-red-600 text-xl">✖</span>
                                                                                @endif
                                                                            </td>
                                                                        @endforeach
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <p class="text-center text-gray-500 py-4">هیچ نظری ثبت نشده است</p>
                                                    @endif

                                                    
                                                    {{-- Approve/Reject buttons --}}
                                                    @can('tenders.update')
                                                        @php
                                                            $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                                                        @endphp
                                                        @if($uniqueCommentersCount >= 4)
                                                            <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="flex gap-2 items-center justify-start p-4">
                                                                @csrf
                                                                @method('PUT')

                                                                <label class="text-sm font-medium text-gray-700 ml-2">شرکت در مناقصه:</label>

                                                                <button type="submit" name="status" value="approved" class="inline-flex items-center px-4 py-2 border border-green-300 text-green-700 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                                                                    <i data-feather="check" class="w-4 h-4 ml-1"></i>
                                                                    تایید
                                                                </button>

                                                                <button type="submit" name="status" value="rejected" class="inline-flex items-center px-4 py-2 border border-red-300 text-red-700 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                                                    <i data-feather="x" class="w-4 h-4 ml-1"></i>
                                                                    رد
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
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <i data-feather="inbox" class="w-12 h-12 text-gray-400 mb-4"></i>
                                            <p class="text-lg font-medium">هیچ مناقصه‌ای ثبت نشده است</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="flex justify-between items-center mt-6 px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex gap-2">
                            <a 
                                href="{{ $tenders->previousPageUrl() ?? '#' }}" 
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-50 transition-colors {{ $tenders->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                            >
                                <i data-feather="chevron-right" class="w-4 h-4 ml-1"></i>
                                قبلی
                            </a>

                            <a 
                                href="{{ $tenders->nextPageUrl() ?? '#' }}" 
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-50 transition-colors {{ !$tenders->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}"
                            >
                                بعدی
                                <i data-feather="chevron-left" class="w-4 h-4 mr-1"></i>
                            </a>
                        </div>

                        <div class="text-sm text-gray-500">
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
        // Initialize Feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
        
        // Collapsible rows functionality
        const rows = document.querySelectorAll('.tender-row');

        rows.forEach(row => {
            row.addEventListener('click', function () {
                const targetId = this.dataset.bsTarget || this.getAttribute('data-bs-target');
                const collapseEl = document.querySelector(targetId);
                if (!collapseEl) return;

                if (collapseEl.classList.contains('show')) {
                    // close
                    collapseEl.classList.remove('show');
                    collapseEl.style.maxHeight = '0px';
                } else {
                    // open
                    collapseEl.classList.add('show');
                    collapseEl.style.maxHeight = collapseEl.scrollHeight + 'px';
                }
            });
        });
    });
</script>

@endcomponent

