@component('admin.layouts.content', ['title' => 'دسترسی‌ها', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'دسترسی‌ها']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-purple-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">همه دسترسی‌ها</h1>
            </div>
            <a href="{{ route('permissions.create') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>دسترسی جدید</span>
            </a>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Tabs Header -->
            <div class="bg-purple-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <span>دسته‌بندی دسترسی‌ها</span>
                </h2>
            </div>

            <!-- Tabs Navigation -->
            <div class="border-b border-gray-200 bg-gray-50">
                <div class="flex overflow-x-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                    <ul class="flex gap-1 px-3 py-2" id="permissionTabs" role="tablist">
                        @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                            <li class="flex-shrink-0" role="presentation">
                                <button
                                    class="permission-tab px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 {{ $index === 0 ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 hover:bg-purple-50 hover:text-purple-600' }}"
                                    id="tab-{{ $topPermission->id }}"
                                    data-tab-target="#permission-{{ $topPermission->id }}"
                                    data-edit-url="{{ route('permissions.edit', $topPermission->id) }}"
                                    type="button"
                                    role="tab">
                                    {{ $topPermission->label ?? $topPermission->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Tabs Content -->
            <div class="p-3 sm:p-4" id="permissionTabsContent">
                @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
                    <div
                        class="tab-content-pane {{ $index === 0 ? '' : 'hidden' }}"
                        id="permission-{{ $topPermission->id }}"
                        role="tabpanel"
                        aria-labelledby="tab-{{ $topPermission->id }}">

                        @if($topPermission->children->count())
                            <div class="permissions-root space-y-2">
                                @foreach($topPermission->children as $child)
                                    @include('admin.helpers-data.permissions.partials.permission-item', [
                                        'permission' => $child,
                                        'level' => 0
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
        let timer = null;

        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = document.querySelector(this.getAttribute('data-tab-target'));
            const editUrl = this.dataset.editUrl;

            if (timer) {
                // Double click detected
                clearTimeout(timer);
                timer = null;
                window.location.href = editUrl;
            } else {
                // Single click: switch tab
                timer = setTimeout(() => {
                    timer = null;
                    
                    // Remove active class from all tabs
                    tabs.forEach(t => {
                        t.classList.remove('bg-purple-600', 'text-white');
                        t.classList.add('bg-white', 'text-gray-700', 'hover:bg-purple-50', 'hover:text-purple-600');
                    });
                    
                    // Add active class to current tab
                    this.classList.remove('bg-white', 'text-gray-700', 'hover:bg-purple-50', 'hover:text-purple-600');
                    this.classList.add('bg-purple-600', 'text-white');
                    
                    // Hide all tab contents
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });
                    
                    // Show current tab content
                    target.classList.remove('hidden');
                }, 250); // 250ms threshold
            }
        });
    });
});
</script>

@endcomponent
