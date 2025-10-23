@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="min-h-screen bg-gray-50" dir="rtl">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-8">
        <div class="px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-900">دسترسی‌های من</h1>
            <p class="text-gray-600 mt-1">مدیریت دسترسی‌ها و امکانات سیستم</p>
        </div>
    </div>

    <!-- Permissions Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6 px-6">
        @forelse($userPermissions as $permission)
            <div class="group">
                <a href="{{ route($permission->url) }}" class="block">
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200 p-6 text-center group-hover:scale-105 transform">
                        <!-- Icon Container -->
                        <div class="relative inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 mx-auto" 
                             style="background-color: {{ $permission->color ?? '#3b82f6' }};">
                            <i data-feather="{{ $permission->icon ?? 'grid' }}" class="w-8 h-8 text-white"></i>
                            
                            {{-- Badge for tender-comments.create --}}
                            @if($permission->name === 'tenders.view' && $uncommentedTendersCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center font-bold">
                                    {{ $uncommentedTendersCount }}
                                </span>
                            @endif
                        </div>

                        <!-- Label -->
                        <h3 class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition-colors">
                            {{ $permission->label ?? $permission->name }}
                        </h3>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="lock" class="w-8 h-8 text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">هیچ دسترسی فعالی یافت نشد</h3>
                    <p class="text-gray-500">لطفاً با مدیر سیستم تماس بگیرید</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endcomponent
