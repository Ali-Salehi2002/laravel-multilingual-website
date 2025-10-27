@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'فروش']
]])

<style>
    /* Hide default Bootstrap dropdown arrow */
    .dropdown-toggle::after {
        display: none !important;
    }
    
    /* Fix dropdown positioning */
    .dropdown {
        position: relative;
    }
    
    .dropdown-menu {
        position: absolute !important;
        z-index: 1050 !important;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        border: 1px solid #e5e7eb;
        background-color: white !important;
    }
    
    .dropdown-menu.show {
        display: block !important;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        background-color: transparent;
    }
    .dropdown-item:hover {
        background-color: #eff6ff !important;
        color: #1e40af;
    }
    .dropdown-divider {
        margin: 0.25rem 0;
    }
    
    /* Allow dropdown to overflow table */
    table tbody tr {
        position: static !important;
    }
    
    table tbody tr td:last-child {
        overflow: visible !important;
    }
</style>

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">فرصت‌های فروش</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">مدیریت و پیگیری فرصت‌های فروش</p>
                    </div>
                </div>
                @can('Create-sales-opportunities')
                    <a href="{{ route('sales.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ایجاد فرصت فروش</span>
                        <span class="sm:hidden">ایجاد</span>
                    </a>
                @endcan
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست فرصت‌ها</span>
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">ثبت کننده</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">نام شرکت</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">مرحله مذاکره</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">تاریخ اقدام بعدی</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-center">اقدامات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($sales as $sale)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700">{{ $sale->user->name ?? 'نامشخص' }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700 font-medium">{{ $sale->company_name }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $sale->followUps->count() === 0 ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $sale->followUps->count() === 0 ? 'مذاکره اولیه' : 'پیگیری ' . $sale->followUps->count() }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700">
                                    @if($sale->next_action_date)
                                        {{ \Morilog\Jalali\Jalalian::fromDateTime($sale->next_action_date)->format('Y/m/d') }}
                                    @else
                                        پیگیری
                                    @endif
                                </td>
                               <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('sales.show', $sale->id) }}" 
                                       class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition-colors">
                                        نمایش
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" 
                                                class="dropdown-toggle inline-flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                                id="dropdownMenuButton{{ $sale->id }}"
                                                data-bs-toggle="dropdown" 
                                                data-bs-auto-close="true"
                                                aria-expanded="false">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                                            </svg>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 12rem;">
                                            @can('Create-sales-opportunities')
                                                <li>
                                                    <a class="dropdown-item hover:bg-blue-50 transition-colors" href="{{ route('followups.create', ['sale' => $sale->id]) }}">
                                                        <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                        افزودن پیگیری
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                            @endcan
                                            @can('final-sales-opportunities')
                                                <li>
                                                    <a href="#" class="dropdown-item hover:bg-blue-50 transition-colors final-result-option" data-value="lost" data-sale-id="{{ $sale->id }}">
                                                        <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        فرصت از دست رفته
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#" class="dropdown-item hover:bg-blue-50 transition-colors final-result-option" data-value="sold" data-sale-id="{{ $sale->id }}">
                                                        <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        منجر به فروش
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                            @endcan
                                            @can('Edit-sales-opportunities')
                                                <li>
                                                    <a class="dropdown-item hover:bg-blue-50 transition-colors" href="{{ route('sales.edit', $sale->id) }}">
                                                        <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                        ویرایش
                                                    </a>
                                                </li>
                                            @endcan
                                            <li>
                                                <a class="dropdown-item hover:bg-blue-50 transition-colors" href="{{ route('letter.show', $sale->id) }}" target="_blank">
                                                    <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    نامه همکاری
                                                </a>
                                            </li>
                                            @can('Eliminate-sales-opportunities')
                                                <li>
                                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این مورد حذف شود؟');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-red-600 hover:bg-red-50 transition-colors w-100 text-end">
                                                            <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                            حذف
                                                        </button>
                                                    </form>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-3 py-3 sm:px-4 sm:py-4 border-t border-gray-200 flex flex-col items-center justify-center gap-3">
                <!-- Navigation Buttons -->
                <div class="flex items-center gap-2">
                    <a 
                        href="{{ $sales->previousPageUrl() ?? '#' }}" 
                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-xs sm:text-sm transition-colors {{ $sales->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ $sales->onFirstPage() ? 'onclick="return false;"' : '' }}
                    >
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        قبلی
                    </a>
                    <a 
                        href="{{ $sales->nextPageUrl() ?? '#' }}" 
                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-xs sm:text-sm transition-colors {{ !$sales->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ !$sales->hasMorePages() ? 'onclick="return false;"' : '' }}
                    >
                        بعدی
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                </div>
                
                <!-- Page Info -->
                <div class="text-xs sm:text-sm text-gray-600">
                    صفحه {{ $sales->currentPage() }} از {{ $sales->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {
    // Check if Bootstrap and Popper are loaded
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded!');
        return;
    }
    
    console.log('Bootstrap loaded successfully');
    console.log('Popper available:', typeof Popper !== 'undefined');
    
    // Manual dropdown toggle as fallback
    $('[data-bs-toggle="dropdown"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const $btn = $(this);
        const $menu = $btn.next('.dropdown-menu');
        
        console.log('Button clicked!');
        console.log('Menu found:', $menu.length);
        
        // Close all other dropdowns
        $('.dropdown-menu').not($menu).removeClass('show');
        
        // Toggle this dropdown
        $menu.toggleClass('show');
        $btn.attr('aria-expanded', $menu.hasClass('show'));
        
        console.log('Menu has show class:', $menu.hasClass('show'));
    });
    
    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.dropdown').length) {
            $('.dropdown-menu').removeClass('show');
            $('[data-bs-toggle="dropdown"]').attr('aria-expanded', 'false');
        }
    });
    
    // Prevent dropdown from closing when clicking inside
    $('.dropdown-menu').on('click', function(e) {
        e.stopPropagation();
    });

    $('.final-result-option').on('click', function(e) {
        e.preventDefault();
        const value = $(this).data('value');
        const saleId = $(this).data('sale-id');
        const updateUrl = `/admin/sales/${saleId}/final`;

        if (value === 'lost') {
            // Prepare the options
            let options = '';
            @foreach($reasons as $reason)
                options += `<option value="{{ $reason }}">{{ $reason }}</option>`;
            @endforeach

            Swal.fire({
                title: 'انتخاب یا وارد کردن دلیل',
                html: `<select id="swal_reason" class="form-control" style="width:100%">
                        <option value="">انتخاب دلیل...</option>
                        ${options}
                       </select>`,
                showCancelButton: true,
                confirmButtonText: 'ثبت',
                cancelButtonText: 'انصراف',
                didOpen: () => {
                    $('#swal_reason').select2({
                        tags: true,
                        placeholder: "انتخاب یا وارد کردن دلیل...",
                        allowClear: true,
                        dropdownParent: $('.swal2-popup')
                    });
                },
                preConfirm: () => {
                    const reason = $('#swal_reason').val();
                    if (!reason) {
                        Swal.showValidationMessage('لطفا یک دلیل انتخاب کنید یا وارد کنید');
                        return false;
                    }
                    return reason;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', {
                        action: updateUrl,
                        method: 'POST'
                    }).append('@csrf')
                      .append($('<input>', { type: 'hidden', name: 'final_result', value: 'lost' }))
                      .append($('<input>', { type: 'hidden', name: 'reason', value: result.value }))
                      .appendTo('body');

                    form.submit();
                }
            });

        } else {
            // Confirm for "sold"
            Swal.fire({
                title: 'تایید',
                text: 'آیا مطمئن هستید که می‌خواهید این فرصت را منجر به فروش کنید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، ثبت کن',
                cancelButtonText: 'لغو'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', {
                        action: updateUrl,
                        method: 'POST'
                    }).append('@csrf')
                      .append($('<input>', { type: 'hidden', name: 'final_result', value: 'sold' }))
                      .appendTo('body');

                    form.submit();
                }
            });
        }
    });

});

</script>
@endcomponent
