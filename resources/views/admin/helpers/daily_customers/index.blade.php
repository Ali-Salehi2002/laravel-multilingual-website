@component('admin.layouts.content', ['title' => 'مشتریان روزانه'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-green-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">مشتریان روزانه</h1>
                    </div>
                </div>
                
                @can('Adding-customers-daily')
                    <button id="toggleCreateForm" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ایجاد مشتری جدید</span>
                        <span class="sm:hidden">جدید</span>
                    </button>
                @endcan
            </div>
        </div>

        <!-- Create Form (hidden by default) -->
        <div id="createForm" style="display:none;" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
            <div class="bg-green-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    <span>ایجاد مشتری جدید</span>
                </h2>
            </div>

            <form action="{{ route('daily-customers.store') }}" method="POST" class="p-3 sm:p-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <!-- ID -->
                    <div>
                        <label for="id" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            کد تفضیلی
                        </label>
                        <input type="number" name="id" id="id" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors text-sm"
                               placeholder="شناسه مشتری (اختیاری)">
                    </div>

                    <!-- Company Name -->
                    <div>
                        <label for="company_name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            مشتری <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="company_name" id="company_name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors text-sm"
                               placeholder="نام شرکت" required>
                    </div>

                    <!-- Responsible Name -->
                    <div>
                        <label for="name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            نام مسئول
                        </label>
                        <input type="text" name="name" id="name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors text-sm"
                               placeholder="نام را وارد کنید">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            تلفن
                        </label>
                        <input type="text" name="phone" id="phone" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors text-sm"
                               placeholder="شماره تلفن">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ثبت مشتری</span>
                    </button>
                    <button type="button" id="cancelCreate" 
                            class="inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>لغو</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Search Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
            <div class="bg-gray-50 px-3 py-2 sm:px-4 sm:py-2.5 border-b border-gray-200">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>جستجو</span>
                </h2>
            </div>
            <form action="{{ route('daily-customers.index') }}" method="GET" class="p-3 sm:p-4">
                <div class="flex gap-2">
                    <input type="text" name="search" id="search" 
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                           value="{{ request('search') }}" 
                           placeholder="نام یا نام شرکت را وارد کنید">
                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="hidden sm:inline">جستجو</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="bg-green-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست مشتریان</span>
                    <span class="mr-auto text-xs bg-green-700 px-2 py-0.5 rounded">{{ method_exists($customers, 'total') ? $customers->total() : $customers->count() }} مورد</span>
                </h2>
            </div>

            <!-- Mobile Cards View -->
            <div class="block lg:hidden divide-y divide-gray-200">
                @forelse($customers as $index => $customer)
                    <div class="p-3 hover:bg-green-50 transition-colors duration-150">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded font-bold text-xs">
                                        {{ method_exists($customers, 'firstItem') ? ($customers->firstItem() + $index) : ($index + 1) }}
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $customer->company_name ?: '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $customer->name }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-xs text-gray-600">
                                <svg class="w-3.5 h-3.5 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ $customer->phone ?: 'ندارد' }}
                            </div>
                            <div class="flex gap-1.5 pt-2">
                                @can('Editing-daily-customers')
                                    <a href="{{ route('daily-customers.edit', $customer->id) }}" 
                                       class="flex-1 inline-flex items-center justify-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        ویرایش
                                    </a>
                                @endcan
                                @can('Remove-sales-opportunity-products')
                                    <form action="{{ route('daily-customers.destroy', $customer->id) }}" method="POST" class="flex-1"
                                          onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این مشتری را حذف کنید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex items-center justify-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            حذف
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full mb-3">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">هیچ مشتری‌ای ثبت نشده است</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                کد تفضیلی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                <div class="flex items-center justify-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    مشتری
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                نام مسئول
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                <div class="flex items-center justify-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    تلفن
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                اقدامات
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($customers as $index => $customer)
                            <tr class="hover:bg-green-50 transition-colors duration-150 group">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-green-100 rounded font-bold text-gray-700 group-hover:text-green-600 text-xs">
                                        {{ method_exists($customers, 'firstItem') ? ($customers->firstItem() + $index) : ($index + 1) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ $customer->company_name ?: '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $customer->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $customer->phone ?: '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                    <div class="flex justify-center gap-1.5">
                                        @can('Editing-daily-customers')
                                            <a href="{{ route('daily-customers.edit', $customer->id) }}" 
                                               class="inline-flex items-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                ویرایش
                                            </a>
                                        @endcan

                                        @can('Remove-sales-opportunity-products')
                                            <form action="{{ route('daily-customers.destroy', $customer->id) }}" 
                                                  method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این مشتری را حذف کنید؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    حذف
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="bg-gray-100 rounded-full p-3 mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">هیچ مشتری‌ای ثبت نشده است</p>
                                        <p class="text-xs text-gray-400 mt-1">برای شروع، یک مشتری جدید ایجاد کنید</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($customers, 'hasPages') && $customers->hasPages())
                <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                        <!-- Mobile Pagination -->
                        <div class="flex w-full sm:hidden gap-2">
                            <a href="{{ $customers->previousPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $customers->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                قبلی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                            <a href="{{ $customers->nextPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$customers->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                بعدی
                            </a>
                        </div>
                        
                        <!-- Desktop Pagination -->
                        <div class="hidden sm:flex items-center justify-between w-full">
                            <div class="flex items-center gap-2">
                                <span class="text-xs sm:text-sm text-gray-600">
                                    صفحه <span class="font-bold text-green-600">{{ $customers->currentPage() }}</span> از <span class="font-bold">{{ $customers->lastPage() }}</span>
                                </span>
                                <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                    {{ $customers->total() }} مورد
                                </span>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ $customers->previousPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-green-50 hover:border-green-400 transition-colors {{ $customers->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $customers->nextPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-green-50 hover:border-green-400 transition-colors {{ !$customers->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleCreateForm');
    const createForm = document.getElementById('createForm');
    const cancelBtn = document.getElementById('cancelCreate');

    if (toggleBtn && createForm) {
        toggleBtn.addEventListener('click', function() {
            if (createForm.style.display === 'none') {
                createForm.style.display = 'block';
                createForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                createForm.style.display = 'none';
            }
        });
    }

    if (cancelBtn && createForm) {
        cancelBtn.addEventListener('click', function() {
            createForm.style.display = 'none';
        });
    }
});
</script>

@endcomponent
