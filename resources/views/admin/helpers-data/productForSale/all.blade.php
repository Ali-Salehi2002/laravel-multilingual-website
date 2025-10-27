@component('admin.layouts.content', ['title' => 'محصولات فرصت فروش', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'محصولات فرصت فروش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">محصولات فرصت فروش</h1>
                    </div>
                </div>
                
                @can('Add-sales-opportunity-products')
                    <a href="{{ route('sale.products.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">ایجاد محصول جدید</span>
                        <span class="sm:hidden">جدید</span>
                    </a>
                @endcan
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست محصولات</span>
                    <span class="mr-auto text-xs bg-blue-700 px-2 py-0.5 rounded">{{ method_exists($products, 'count') ? $products->count() : count($products) }} مورد</span>
                </h2>
            </div>

            <!-- Mobile Cards View -->
            <div class="block lg:hidden divide-y divide-gray-200">
                @forelse($products as $index => $product)
                    <div class="p-3 hover:bg-blue-50 transition-colors duration-150">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-600 rounded font-bold text-xs">
                                        {{ $product->id }}
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ number_format($product->price) }} تومان</div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-1.5 pt-2">
                                @can('Editing-daily-customers')
                                    <a href="{{ route('sale.products.edit', $product->id) }}" 
                                       class="flex-1 inline-flex items-center justify-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        ویرایش
                                    </a>
                                @endcan
                                @can('Eliminate-daily-customers')
                                    <form action="{{ route('sale.products.destroy', $product->id) }}" method="POST" class="flex-1"
                                          onsubmit="return confirm('آیا از حذف این محصول اطمینان دارید؟');">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">هیچ محصولی ثبت نشده است</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                آیدی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                <div class="flex items-center justify-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    نام محصول
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                <div class="flex items-center justify-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    قیمت
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                اقدامات
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($products as $product)
                            <tr class="hover:bg-blue-50 transition-colors duration-150 group">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-blue-100 rounded font-bold text-gray-700 group-hover:text-blue-600 text-xs">
                                        {{ $product->id }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ $product->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-100 text-green-800 font-semibold text-xs">
                                        {{ number_format($product->price) }} تومان
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                    <div class="flex justify-center gap-1.5">
                                        @can('Editing-daily-customers')
                                            <a href="{{ route('sale.products.edit', $product->id) }}" 
                                               class="inline-flex items-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                ویرایش
                                            </a>
                                        @endcan

                                        @can('Eliminate-daily-customers')
                                            <form action="{{ route('sale.products.destroy', $product->id) }}" 
                                                  method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('آیا از حذف این محصول اطمینان دارید؟');">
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
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="bg-gray-100 rounded-full p-3 mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">هیچ محصولی ثبت نشده است</p>
                                        <p class="text-xs text-gray-400 mt-1">برای شروع، یک محصول جدید ایجاد کنید</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endcomponent
