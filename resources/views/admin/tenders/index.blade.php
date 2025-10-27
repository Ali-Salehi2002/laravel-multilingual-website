@component('admin.layouts.content', ['title' => 'مدیریت مناقصات', 'breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index', ['status' => $status])],
    ['label' => $statusLabels[$status] ?? 'همه مناقصات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 mb-3 sm:mb-4 overflow-hidden">
            <div class="flex items-center justify-between px-2 py-2 sm:px-4 sm:py-3 bg-gradient-to-r from-slate-700 to-slate-800">
                <div class="flex items-center gap-1.5 sm:gap-3">
                    <div class="bg-white/10 backdrop-blur-sm rounded-md sm:rounded-lg p-1 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-sm sm:text-base font-bold text-white">مدیریت مناقصات</h1>
                        <p class="text-xs text-slate-300 mt-0.5 hidden sm:block">پیگیری و کنترل مناقصات</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('tenders.export.html', ['status' => $status]) }}" 
                       target="_blank"
                       class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1.5 sm:px-3 sm:py-2 border border-white/30 hover:border-white/60 hover:bg-white/10 text-white rounded-md sm:rounded-lg transition-all text-xs font-medium backdrop-blur-sm">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span class="hidden sm:inline">خروجی PDF</span>
                    </a>
                    
                    @can('tenders.create')
                        <a href="{{ route('tenders.create') }}" 
                           class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1.5 sm:px-3 sm:py-2 bg-white/10 hover:bg-white/20 text-white rounded-md sm:rounded-lg transition-all text-xs font-medium backdrop-blur-sm border border-white/20">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="hidden md:inline">افزودن مناقصه</span>
                            <span class="md:hidden text-[10px]">افزودن</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 sm:mb-4">
            <form method="GET" action="{{ route('tenders.index') }}" class="p-2 sm:p-3">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex gap-1 sm:gap-2">
                    <input type="text" 
                           name="search" 
                           class="flex-1 px-2 py-1.5 sm:px-3 sm:py-2 border border-gray-300 rounded-md sm:rounded-lg text-xs sm:text-sm focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-all" 
                           placeholder="جستجو..."
                           value="{{ $search ?? '' }}">
                    <button type="submit" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 sm:px-4 sm:py-2 border border-slate-700 sm:border-2 hover:bg-slate-700 text-slate-700 hover:text-white rounded-md sm:rounded-lg transition-all font-medium text-xs sm:text-sm whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="hidden sm:inline">جستجو</span>
                    </button>
                    @if($search)
                        <a href="{{ route('tenders.index', ['status' => $status]) }}" 
                           class="inline-flex items-center justify-center px-2 py-1.5 sm:px-3 sm:py-2 border border-gray-300 sm:border-2 hover:border-gray-400 hover:bg-gray-50 text-gray-700 rounded-md sm:rounded-lg transition-all"
                           title="پاک کردن جستجو">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50 px-2 py-2 sm:px-4 sm:py-3">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <div class="w-0.5 sm:w-1 h-4 sm:h-6 bg-slate-700 rounded-full"></div>
                            <h2 class="text-xs sm:text-sm font-bold text-slate-800">فیلتر وضعیت</h2>
                        </div>
                    </div>
                    
                    <div class="p-1.5 sm:p-2 space-y-1">
                        <!-- صندوق ورودی -->
                        <a href="{{ route('tenders.index', ['status' => 'supervision', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'supervision' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">صندوق ورودی</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'supervision' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['supervision'] ?? 0 }}
                            </span>
                        </a>

                        <!-- مشاهده نظرات -->
                        <a href="{{ route('tenders.reviewed') }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm hover:bg-gray-50 text-gray-700 transition-all">
                            <span class="font-medium">مشاهده نظرات</span>
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>

                        <!-- تایید جهت برآورد -->
                        <a href="{{ route('tenders.index', ['status' => 'approved', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'approved' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">تایید جهت برآورد</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'approved' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['approved'] ?? 0 }}
                            </span>
                        </a>

                        <!-- تایید نشده -->
                        <a href="{{ route('tenders.index', ['status' => 'rejected', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'rejected' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">تایید نشده</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'rejected' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['rejected'] ?? 0 }}
                            </span>
                        </a>

                        <!-- برآورد شده -->
                        <a href="{{ route('tenders.index', ['status' => 'participated', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'participated' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">برآورد شده</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'participated' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['participated'] ?? 0 }}
                            </span>
                        </a>

                        <!-- برنده شده -->
                        <a href="{{ route('tenders.index', ['status' => 'won', 'search' => $search]) }}" 
                           class="flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'won' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">برنده شده</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'won' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['won'] ?? 0 }}
                            </span>
                        </a>
                        
                        <div class="border-t border-gray-200 my-1"></div>
                        
                        <!-- باخته - Hidden on Mobile, Visible on Desktop -->
                        <a href="{{ route('tenders.index', ['status' => 'lost', 'search' => $search]) }}" 
                           class="hidden lg:flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'lost' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">برنده نشده</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'lost' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['lost'] ?? 0 }}
                            </span>
                        </a>

                        <!-- شرکت نکرده - Hidden on Mobile, Visible on Desktop -->
                        <a href="{{ route('tenders.index', ['status' => 'didnt_participate', 'search' => $search]) }}" 
                           class="hidden lg:flex items-center justify-between px-2 py-2 sm:px-3 sm:py-2.5 rounded-md sm:rounded-lg text-xs sm:text-sm transition-all {{ $status === 'didnt_participate' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="font-medium">شرکت نکرده / برآورد نشده</span>
                            <span class="px-1.5 py-0.5 sm:px-2 rounded-full text-[10px] sm:text-xs font-semibold {{ $status === 'didnt_participate' ? 'bg-white text-slate-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $statusCounts['didnt_participate'] ?? 0 }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-4 py-3">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <div class="bg-gradient-to-r from-slate-50 to-gray-50 px-4 py-3 border-t border-slate-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                                    <!-- Page Info -->
                                    <div class="text-xs sm:text-sm text-slate-700 font-medium">
                                        صفحه <span class="font-bold text-slate-800">{{ $tenders->currentPage() }}</span> از <span class="font-bold text-slate-800">{{ $tenders->lastPage() }}</span>
                                    </div>
                                    
                                    <!-- Navigation Buttons -->
                                    <div class="flex items-center gap-2">
                                        <a href="{{ $tenders->previousPageUrl() ?? '#' }}" 
                                           class="inline-flex items-center px-4 py-2 border-2 border-slate-300 text-xs sm:text-sm font-medium rounded-lg text-slate-700 bg-white hover:border-slate-700 hover:bg-slate-700 hover:text-white transition-all {{ $tenders->onFirstPage() ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                            قبلی
                                        </a>
                                        <a href="{{ $tenders->nextPageUrl() ?? '#' }}" 
                                           class="inline-flex items-center px-4 py-2 border-2 border-slate-300 text-xs sm:text-sm font-medium rounded-lg text-slate-700 bg-white hover:border-slate-700 hover:bg-slate-700 hover:text-white transition-all {{ !$tenders->hasMorePages() ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                                            بعدی
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                        </a>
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
