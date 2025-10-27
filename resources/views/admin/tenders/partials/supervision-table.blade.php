{{-- Uncommented Tenders Section --}}
@if($uncommentedTenders->isNotEmpty())
    <div class="px-2 py-2 sm:px-4 sm:py-3 border-b border-slate-200 bg-rose-50">
        <h3 class="text-xs sm:text-sm font-bold text-rose-700 flex items-center gap-1.5 sm:gap-2">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            مناقصات بدون نظر شما
        </h3>
    </div>
    @include('admin.tenders.partials.table-rows', ['tendersList' => $uncommentedTenders, 'idPrefix' => 'uncommented'])
@endif

{{-- Commented Tenders Section --}}
@if($commentedTenders->isNotEmpty())
    <div class="px-2 py-2 sm:px-4 sm:py-3 border-b border-slate-200 bg-emerald-50">
        <h3 class="text-xs sm:text-sm font-bold text-emerald-700 flex items-center gap-1.5 sm:gap-2">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            مناقصات با نظر شما
        </h3>
    </div>
    @include('admin.tenders.partials.table-rows', ['tendersList' => $commentedTenders, 'idPrefix' => ''])
@endif

