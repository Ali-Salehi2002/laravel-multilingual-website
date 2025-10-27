@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'سفارشات مشتری', 'url' => route('client-orders.index')],
    ['label' => 'جزئیات']
]])

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
<!-- Page Header -->
<div class="mb-8" dir="rtl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">جزئیات سفارش مشتری</h1>
            <p class="mt-1 text-sm text-gray-600">اطلاعات کامل سفارش شماره #{{ $client_order->id }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('client_orders.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                </svg>
                بازگشت به لیست
            </a>
            @can('delete-client_orders')
                <form action="{{ route('client_orders.destroy', $client_order->id) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟')"
                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors duration-150">
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        حذف سفارش
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" dir="rtl">
    <!-- Main Information Card -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Card Header -->
            <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    اطلاعات مشتری
                </h3>
            </div>

            <!-- Card Body -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Name -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-1">نام مشتری</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $client_order->name }}</p>
                        </div>
                    </div>

                    <!-- Company Name -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-1">نام شرکت</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $client_order->company_name ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-1">شماره تلفن</p>
                            <p class="text-sm font-semibold text-gray-900 direction-ltr text-right">{{ $client_order->phone_number }}</p>
                        </div>
                    </div>

                    <!-- Product Name -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-1">نام محصول</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $client_order->product_name }}</p> 
                        </div>
                    </div>
                </div>

                <!-- Volume -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-1">مقدار / حجم</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $client_order->volume ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                @if($client_order->description)
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                        </div>
                        <div class="mr-3 flex-1">
                            <p class="text-xs text-gray-500 font-medium mb-2">توضیحات</p>
                            <p class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg">{{ $client_order->description }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar - Order Metadata -->
    <div class="lg:col-span-1">
        <!-- Order Status Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-indigo-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 ml-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    اطلاعات سفارش
                </h3>
            </div>
            
            <div class="p-6 space-y-4">
                <!-- Order ID -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">شماره سفارش</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold bg-blue-100 text-blue-700">
                        #{{ $client_order->id }}
                    </span>
                </div>

                <!-- Created Date -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <span class="text-sm text-gray-600">تاریخ ثبت</span>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-gray-900">
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->created_at)->format('Y/m/d') }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->created_at)->format('H:i') }}
                        </div>
                    </div>
                </div>

                <!-- Updated Date -->
                @if($client_order->updated_at && $client_order->updated_at != $client_order->created_at)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">آخرین بروزرسانی</span>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-gray-900">
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->updated_at)->format('Y/m/d') }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->updated_at)->format('H:i') }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 ml-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    اقدامات سریع
                </h3>
            </div>
            
            <div class="p-6 space-y-3">
                <a href="tel:{{ $client_order->phone_number }}" 
                   class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    تماس با مشتری
                </a>
            </div>
        </div>
    </div>
</div>
</div>

@endcomponent
