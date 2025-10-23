@component('admin.layouts.content', ['title' => 'داشبورد'])
<div class="min-h-screen bg-gray-50" dir="rtl">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-8">
        <div class="px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-900">پنل مدیریت</h1>
            <p class="text-gray-600 mt-1">خوش آمدید به پنل مدیریت سیستم</p>
        </div>
    </div>

    <!-- Content -->
    <div class="px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- User Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">اطلاعات کاربر</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">آیدی کاربر:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $user->id }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-500">نام کاربری:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $user->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">وضعیت سیستم</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full ml-3"></div>
                            <span class="text-sm text-gray-700">سیستم فعال است</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full ml-3"></div>
                            <span class="text-sm text-gray-700">اتصال به پایگاه داده برقرار است</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endcomponent
