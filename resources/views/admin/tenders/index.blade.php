@component('admin.layouts.content', ['title' => 'مدیریت مناقصات', 'breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index', ['status' => $status])],
    ['label' => $statusLabels[$status] ?? 'همه مناقصات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">مدیریت مناقصات</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">پیگیری و کنترل مناقصات</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('tenders.export.html', ['status' => $status]) }}" 
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span class="hidden sm:inline">خروجی PDF</span>
                    </a>
                    
                    @can('tenders.create')
                        <a href="{{ route('tenders.create') }}" 
                           class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="hidden sm:inline">افزودن مناقصه</span>
                            <span class="sm:hidden">افزودن</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <form method="GET" action="{{ route('tenders.index') }}" class="px-2 py-2 sm:px-4 sm:py-3">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex gap-1.5 sm:gap-2">
                    <input type="text" 
                           name="search" 
                           class="flex-1 px-2 py-1.5 sm:px-4 sm:py-2 border border-gray-300 rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="جستجو..."
                           value="{{ $search ?? '' }}">
                    <button type="submit" class="inline-flex items-center justify-center px-2 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium">
                        <svg class="w-4 h-4 sm:w-4 sm:h-4 sm:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="hidden sm:inline text-xs sm:text-sm">جستجو</span>
                    </button>
                    @if($search)
                        <a href="{{ route('tenders.index', ['status' => $status]) }}" 
                           class="inline-flex items-center justify-center px-2 py-1.5 sm:px-4 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors"
                           title="پاک کردن جستجو">
                            <svg class="w-4 h-4 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-3">
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
                    <h2 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        فیلتر وضعیت
                    </h2>
                    
                    <div class="space-y-1.5">
                        <!-- صندوق ورودی -->
                        <a href="{{ route('tenders.index', ['status' => 'supervision', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'supervision' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>صندوق ورودی</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'supervision' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['supervision'] ?? 0 }}
                            </span>
                        </a>

                        <!-- مشاهده نظرات -->
                        <a href="{{ route('tenders.reviewed') }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm bg-gray-50 hover:bg-gray-100 text-gray-700 transition-colors">
                            <span>مشاهده نظرات</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>

                        <!-- تایید جهت برآورد -->
                        <a href="{{ route('tenders.index', ['status' => 'approved', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'approved' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>تایید جهت برآورد</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'approved' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['approved'] ?? 0 }}
                            </span>
                        </a>

                        <!-- تایید نشده -->
                        <a href="{{ route('tenders.index', ['status' => 'rejected', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'rejected' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>تایید نشده</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'rejected' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['rejected'] ?? 0 }}
                            </span>
                        </a>

                        <!-- برآورد شده -->
                        <a href="{{ route('tenders.index', ['status' => 'participated', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'participated' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>برآورد شده</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'participated' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['participated'] ?? 0 }}
                            </span>
                        </a>

                        <!-- برنده شده -->
                        <a href="{{ route('tenders.index', ['status' => 'won', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'won' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>برنده شده</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'won' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['won'] ?? 0 }}
                            </span>
                        </a>
                        
                        <hr>
                        <!-- باخته - Hidden on Mobile, Visible on Desktop -->
                        <a href="{{ route('tenders.index', ['status' => 'lost', 'search' => $search]) }}" 
                           class="hidden lg:flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'lost' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>برنده نشده</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'lost' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['lost'] ?? 0 }}
                            </span>
                        </a>

                        <!-- شرکت نکرده - Hidden on Mobile, Visible on Desktop -->
                        <a href="{{ route('tenders.index', ['status' => 'didnt_participate', 'search' => $search]) }}" 
                           class="hidden lg:flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $status === 'didnt_participate' ? 'bg-blue-600 text-white' : 'bg-gray-50 hover:bg-gray-100 text-gray-700' }}">
                            <span>شرکت نکرده / برآورد نشده</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $status === 'didnt_participate' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                {{ $statusCounts['didnt_participate'] ?? 0 }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 rounded-t-lg">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            <span>لیست مناقصات</span>
                        </h2>
                    </div>
                    
                    @if($tenders->isEmpty())
                        <div class="px-4 py-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="mt-3 text-gray-500 text-sm">هیچ مناقصه‌ای یافت نشد</p>
                        </div>
                    @else
                        @if($status === 'supervision')
                            @include('admin.tenders.partials.supervision-table')
                        @elseif($status === 'approved')
                            @include('admin.tenders.partials.approved-table')
                        @elseif($status === 'rejected')
                            @include('admin.tenders.partials.rejected-table')
                        @elseif($status === 'participated')
                            @include('admin.tenders.partials.participated-table')
                        @elseif($status === 'won')
                            @include('admin.tenders.partials.won-table')
                        @elseif($status === 'lost')
                            @include('admin.tenders.partials.lost-table')
                        @elseif($status === 'didnt_participate')
                            @include('admin.tenders.partials.didnt-participate-table')
                        @endif

                        <!-- Pagination -->
                        @if($tenders->hasPages())
                            <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <!-- Navigation Buttons -->
                                    <div class="flex items-center gap-2">
                                        <a href="{{ $tenders->previousPageUrl() ?? '#' }}" 
                                           class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $tenders->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                            قبلی
                                        </a>
                                        <a href="{{ $tenders->nextPageUrl() ?? '#' }}" 
                                           class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$tenders->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                            بعدی
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    
                                    <!-- Page Info -->
                                    <div class="text-xs sm:text-sm text-gray-600">
                                        صفحه {{ $tenders->currentPage() }} از {{ $tenders->lastPage() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    window.addEventListener('load', function() {
        const rows = document.querySelectorAll('.tenders-index-clickable-row');
        
        rows.forEach(function(row) {
            row.removeAttribute('data-bs-toggle');
            
            row.addEventListener('click', function(e) {
                if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON' || 
                    e.target.tagName === 'INPUT' || e.target.closest('a') || 
                    e.target.closest('button') || e.target.closest('form')) {
                    return;
                }
                
                e.preventDefault();
                e.stopPropagation();
                
                const targetId = this.getAttribute('data-bs-target');
                if (!targetId) return;
                
                const collapse = document.querySelector(targetId);
                if (!collapse) return;
                
                const isShown = collapse.classList.contains('show');
                
                if (isShown) {
                    collapse.classList.remove('show');
                    collapse.style.display = 'none';
                    this.classList.remove('tenders-index-row-expanded');
                } else {
                    collapse.classList.add('show');
                    collapse.style.display = 'table-row';
                    this.classList.add('tenders-index-row-expanded');
                    
                    setTimeout(function() {
                        if (collapse.style.display !== 'table-row') {
                            collapse.style.display = 'table-row';
                        }
                    }, 10);
                }
            }, true);
        });
        
        if (typeof feather !== 'undefined') {
            setTimeout(function() {
                feather.replace();
            }, 100);
        }
    });
})();
</script>

@endcomponent
