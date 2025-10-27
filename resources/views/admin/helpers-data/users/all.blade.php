@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'کاربران']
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
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">مدیریت کاربران</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">مدیریت و ویرایش کاربران سیستم</p>
                    </div>
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    <form action="" method="GET" class="flex-1 sm:flex-initial">
                        <div class="relative">
                            <input type="text" name="search" 
                                   class="w-full sm:w-48 px-3 py-1.5 sm:py-2 pr-9 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-xs sm:text-sm" 
                                   placeholder="جستجو..."
                                   value="{{ request('search') }}">
                            <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                    <a href="{{ route('users.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ایجاد کاربر</span>
                        <span class="sm:hidden">ایجاد</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست کاربران</span>
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">شناسه</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">نام کاربر</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right">ایمیل</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-right hidden sm:table-cell">وضعیت</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs font-semibold text-gray-700 text-center">اقدامات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700 font-medium">#{{ $user->id }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-xs">
                                            {{ mb_substr($user->name, 0, 2) }}
                                        </div>
                                        <span class="font-medium">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700">{{ $user->email }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 hidden sm:table-cell">
                                    @if($user->is_staff)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                            ادمین
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            کاربر
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('users.edit', $user->id) }}" 
                                           class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5 sm:ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            <span class="hidden sm:inline">ویرایش</span>
                                        </a>
                                        <div class="dropdown">
                                            <button type="button" 
                                                    class="dropdown-toggle inline-flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                                    id="dropdownMenuButton{{ $user->id }}"
                                                    data-bs-toggle="dropdown" 
                                                    data-bs-auto-close="true"
                                                    aria-expanded="false">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                                                </svg>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 12rem;">
                                                <li>
                                                    <a class="dropdown-item hover:bg-blue-50 transition-colors" href="{{ route('users.permissions.edit', ['user' => $user->id]) }}">
                                                        <svg class="w-4 h-4 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                                        </svg>
                                                        مدیریت دسترسی‌ها
                                                    </a>
                                                </li>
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
            <div class="px-3 py-3 sm:px-4 sm:py-4 border-t border-gray-200 flex items-center justify-center">
                <div class="flex flex-col items-center justify-center gap-3">
                    <!-- Navigation Buttons -->
                    <div class="flex items-center gap-2">
                        <a 
                            href="{{ $users->previousPageUrl() ?? '#' }}" 
                            class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-xs sm:text-sm transition-colors {{ $users->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $users->onFirstPage() ? 'onclick="return false;"' : '' }}
                        >
                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            قبلی
                        </a>
                        <a 
                            href="{{ $users->nextPageUrl() ?? '#' }}" 
                            class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 text-xs sm:text-sm transition-colors {{ !$users->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ !$users->hasMorePages() ? 'onclick="return false;"' : '' }}
                        >
                            بعدی
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <!-- Page Info -->
                    <div class="text-xs sm:text-sm text-gray-600">
                        صفحه {{ $users->currentPage() }} از {{ $users->lastPage() }}
                    </div>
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
});
</script>

@endcomponent
