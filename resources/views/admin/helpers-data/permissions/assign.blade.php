@component('admin.layouts.content', ['title' => 'اختصاص دسترسی‌ها به کاربر', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'دسترسی‌ها', 'url' => route('permissions.index')],
    ['label' => 'اختصاص دسترسی']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">اختصاص دسترسی‌ها</h1>
                    <p class="text-xs text-gray-500">کاربر: {{ $user->name }}</p>
                </div>
            </div>
            <a href="{{ route('users.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>لیست کاربران</span>
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-lg shadow-sm mb-3">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Main Content Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>تنظیم دسترسی‌های کاربر</span>
                </h2>
            </div>

            <form action="{{ route('users.permissions.update', $user->id) }}" method="POST" class="p-3 sm:p-4">
                @csrf

                <!-- Tabs Navigation -->
                <div class="border-b border-gray-200 bg-gray-50 rounded-t-lg -mt-3 -mx-3 sm:-mt-4 sm:-mx-4 mb-4">
                    <div class="flex overflow-x-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100" dir="rtl">
                        <ul class="flex gap-1 px-3 py-2 flex-row-reverse" id="permissionTabs" role="tablist">
                            @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                                <li class="flex-shrink-0" role="presentation">
                                    <button
                                        class="permission-tab px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 {{ $index === 0 ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}"
                                        id="tab-{{ $topPermission->id }}"
                                        data-tab-target="#permission-{{ $topPermission->id }}"
                                        type="button"
                                        role="tab"
                                        aria-controls="permission-{{ $topPermission->id }}">
                                        {{ $topPermission->label ?? $topPermission->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Tabs Content -->
                <div id="permissionTabsContent">
                    @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                        <div
                            class="tab-content-pane {{ $index === 0 ? '' : 'hidden' }}"
                            id="permission-{{ $topPermission->id }}"
                            role="tabpanel"
                            aria-labelledby="tab-{{ $topPermission->id }}">

                            @if($topPermission->children->count())
                                <div class="permissions-root space-y-2">
                                    @foreach($topPermission->children as $child)
                                        @include('admin.helpers-data.permissions.partials.permission-checkbox', [
                                            'permission' => $child,
                                            'level' => 0,
                                            'userPermissions' => $userPermissions
                                        ])
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-yellow-50 border-r-4 border-yellow-500 text-yellow-700 px-4 py-3 rounded-lg">
                                    <div class="flex items-start gap-2">
                                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p class="text-sm">هیچ زیرمجموعه‌ای وجود ندارد.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Form Actions -->
                <div class="flex justify-start gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ذخیره تغییرات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle children function for collapsible permissions
function toggleChildren(event, targetId) {
    event.preventDefault();
    const button = event.currentTarget;
    const target = document.getElementById(targetId);
    const icon = button.querySelector('svg');
    
    if (target.classList.contains('hidden')) {
        target.classList.remove('hidden');
        button.setAttribute('aria-expanded', 'true');
        icon.style.transform = 'rotate(180deg)';
    } else {
        target.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
        icon.style.transform = 'rotate(0deg)';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('[data-tab-target]');
    const tabContents = document.querySelectorAll('.tab-content-pane');

    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = document.querySelector(this.getAttribute('data-tab-target'));
            
            // Remove active class from all tabs
            tabs.forEach(t => {
                t.classList.remove('bg-blue-600', 'text-white');
                t.classList.add('bg-white', 'text-gray-700', 'hover:bg-blue-50', 'hover:text-blue-600');
            });
            
            // Add active class to current tab
            this.classList.remove('bg-white', 'text-gray-700', 'hover:bg-blue-50', 'hover:text-blue-600');
            this.classList.add('bg-blue-600', 'text-white');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Show current tab content
            target.classList.remove('hidden');
        });
    });
});
</script>

@endcomponent
