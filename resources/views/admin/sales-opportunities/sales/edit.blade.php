@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرصت های فروش', 'url' => route('sales-opportunities.index')],
    ['label' => 'فروش', 'url' => route('sales.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش فرصت فروش</h1>
            </div>
            <a href="{{ route('sales.index') }}" 
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:px-4 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all duration-200 text-sm sm:text-sm font-semibold shadow-md hover:shadow-lg border-2 border-blue-700">
                <svg class="w-4 h-4 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <span>لیست فرصت‌های فروش</span>
            </a>
        </div>

        <!-- Error Alerts -->
            @if ($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-xl shadow-sm mb-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <ul class="text-sm list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                </div>
            @endif

        <!-- Step Indicator -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-3">
            <div class="flex items-center justify-between">
                <!-- Step 1 -->
                <div class="flex items-center gap-2 step-indicator" data-step="1">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm sm:text-base step-circle transition-all duration-300">
                            1
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-blue-600 mt-2 step-label">شرکت</span>
                    </div>
                </div>
                <div class="flex-1 h-1 bg-gray-300 mx-2 rounded step-line"></div>
                
                <!-- Step 2 -->
                <div class="flex items-center gap-2 step-indicator" data-step="2">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-sm sm:text-base step-circle transition-all duration-300">
                            2
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-gray-500 mt-2 step-label">محصولات</span>
                    </div>
                </div>
                <div class="flex-1 h-1 bg-gray-300 mx-2 rounded step-line"></div>
                
                <!-- Step 3 -->
                <div class="flex items-center gap-2 step-indicator" data-step="3">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-sm sm:text-base step-circle transition-all duration-300">
                            3
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-gray-500 mt-2 step-label">مذاکره</span>
                    </div>
    </div>
                <div class="flex-1 h-1 bg-gray-300 mx-2 rounded step-line"></div>
                
                <!-- Step 4 -->
                <div class="flex items-center gap-2 step-indicator" data-step="4">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-sm sm:text-base step-circle transition-all duration-300">
                            4
                        </div>
                        <span class="text-xs sm:text-sm font-medium text-gray-500 mt-2 step-label">پیگیری</span>
                    </div>
                </div>
            </div>
            </div>

        <form action="{{ route('sales.update', $sale->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

            <!-- Step 1: Company & Responsibles -->
            <div class="step-content" id="step-1">
                <!-- Company Info -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span>اطلاعات شرکت</span>
                        </h2>
                    </div>

                    <div class="p-3 sm:p-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <!-- نام شرکت -->
                            <div>
                                <label for="company_name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    نام شرکت
                                </label>
                                <input type="text" readonly name="company_name" id="company_name"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm"
                                       value="{{ old('company_name', $sale->company_name) }}">
                        </div>

                        <!-- آدرس -->
                            <div>
                                <label for="address" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    آدرس
                                </label>
                                <input type="text" name="address" id="address"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="آدرس شرکت"
                                       value="{{ old('address', $sale->address) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Responsibles -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 flex justify-between items-center">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>مسئولین ارتباطی</span>
                        </h2>
                        <button type="button" id="add-responsible" 
                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-white text-blue-600 hover:bg-blue-50 rounded-lg transition-colors text-xs font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="hidden sm:inline">افزودن</span>
                        </button>
                        </div>

                    <div class="p-3 sm:p-4" id="responsibles-wrapper">
                            @php $responsibleIndex = 0; @endphp
                            @foreach(old('responsibles', $sale->responsibles) as $responsible)
                        <div class="responsible-item mb-2.5 p-2.5 sm:p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
                                <div class="lg:col-span-5">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        نام مسئول <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="responsibles[{{ $responsibleIndex }}][responsible_name]" 
                                           value="{{ $responsible['responsible_name'] }}" required
                                           class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm"
                                           placeholder="نام و نام خانوادگی">
                                    </div>
                                <div class="lg:col-span-5">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                        شماره تماس <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="responsibles[{{ $responsibleIndex }}][phone]" 
                                           value="{{ $responsible['phone'] }}" dir="rtl" required
                                           class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm"
                                           placeholder="09123456789">
                                    </div>
                                <div class="lg:col-span-2">
                                    <button type="button" class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors text-xs font-medium border border-red-200 hover:border-red-300 remove-responsible">
                                        <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        <span class="hidden sm:inline mr-1">حذف</span>
                                    </button>
                                </div>
                            </div>
                                </div>
                                @php $responsibleIndex++; @endphp
                            @endforeach
                    </div>
                </div>
                        </div>

            <!-- Step 2: Products -->
            <div class="step-content hidden" id="step-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5 flex justify-between items-center">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span>محصولات درخواستی</span>
                        </h2>
                        <button type="button" id="addProductBtn" 
                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-white text-blue-600 hover:bg-blue-50 rounded-lg transition-colors text-xs font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="hidden sm:inline">محصول جدید</span>
                            <span class="sm:hidden">جدید</span>
                        </button>
                </div>

                    <div class="p-3 sm:p-4">
                        <div class="space-y-2.5" id="productFormsContainer">
                                    @if($sale->products && $sale->products->count())
                                        @foreach($sale->products as $i => $p)
                                <div class="product-form bg-blue-50 border border-blue-200 rounded-lg p-2.5 sm:p-3">
                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
                                        <div class="lg:col-span-4">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                                محصول
                                            </label>
                                            <select name="requested_products[]" class="form-select product-select w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm">
                                                        <option value="">انتخاب محصول...</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                                                {{ (int)$product->id === (int)$p->requested_product ? 'selected' : '' }}>
                                                                {{ $product->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                        </div>
                                        <div class="lg:col-span-3">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                                </svg>
                                                مقدار
                                            </label>
                                            <input type="number" name="volume[]" class="volume-input w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" 
                                                   value="{{ $p->volume }}" placeholder="500">
                                        </div>
                                        <div class="lg:col-span-3">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                قیمت واحد
                                            </label>
                                            <input type="number" name="unit_price[]" class="unit-price w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm bg-gray-100" 
                                                        value="{{ $p->unit_price }}" placeholder="0">
                                        </div>
                                        <div class="lg:col-span-2">
                                            <button type="button" class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors text-xs font-medium border border-red-200 hover:border-red-300 removeProductBtn">
                                                <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                <span class="hidden sm:inline mr-1">حذف</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                        @endforeach
                                    @else
                                <div class="product-form bg-blue-50 border border-blue-200 rounded-lg p-2.5 sm:p-3">
                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
                                        <div class="lg:col-span-4">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                                محصول
                                            </label>
                                            <select name="requested_products[]" class="form-select product-select w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm">
                                                    <option value="">انتخاب محصول...</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                            {{ $product->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                        </div>
                                        <div class="lg:col-span-3">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                                </svg>
                                                مقدار
                                            </label>
                                            <input type="number" name="volume[]" class="volume-input w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" 
                                                   placeholder="500">
                                        </div>
                                        <div class="lg:col-span-3">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                قیمت واحد
                                            </label>
                                            <input type="number" name="unit_price[]" class="unit-price w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm bg-gray-100" 
                                                   placeholder="0">
                                        </div>
                                        <div class="lg:col-span-2">
                                            <button type="button" class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors text-xs font-medium border border-red-200 hover:border-red-300 removeProductBtn">
                                                <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                <span class="hidden sm:inline mr-1">حذف</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                    @endif
                        </div>

                        <!-- Total Price -->
                        <div class="mt-3 pt-3 border-t border-blue-200 flex justify-between items-center">
                            <span class="text-sm font-bold text-gray-700">جمع کل:</span>
                            <span id="grandTotal" class="text-lg font-bold text-blue-600">{{ number_format($sale->total_price ?? 0) }} تومان</span>
                        </div>
                        <input type="hidden" name="total_price" id="totalPriceInput" value="{{ old('total_price', $sale->total_price ?? 0) }}">
                    </div>
                    </div>
                </div>

            <!-- Step 3: Negotiation -->
            <div class="step-content hidden" id="step-3">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                            </svg>
                            <span>اطلاعات مذاکره</span>
                        </h2>
                    </div>

                    <div class="p-3 sm:p-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <!-- نحوه شروع مذاکره -->
                            <div>
                                <label for="negotiation_start" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                    نحوه شروع مذاکره
                                </label>
                                <select name="negotiation_start" id="negotiation_start"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                        <option value="">انتخاب کنید...</option>
                                        <option value="تماس ورودی" {{ old('negotiation_start', $sale->negotiation_start) == 'تماس ورودی' ? 'selected' : '' }}>تماس ورودی</option>
                                        <option value="تماس خروجی" {{ old('negotiation_start', $sale->negotiation_start) == 'تماس خروجی' ? 'selected' : '' }}>تماس خروجی</option>
                                        <option value="حضوری" {{ old('negotiation_start', $sale->negotiation_start) == 'حضوری' ? 'selected' : '' }}>حضوری</option>
                                        <option value="سایت" {{ old('negotiation_start', $sale->negotiation_start) == 'سایت' ? 'selected' : '' }}>سایت</option>
                                        <option value="سایر" {{ old('negotiation_start', $sale->negotiation_start) == 'سایر' ? 'selected' : '' }}>سایر</option>
                                    </select>
                            </div>

                            <!-- خلاصه مذاکره -->
                            <div>
                                <label for="main_negotiation" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    خلاصه مذاکره
                                </label>
                                <input type="text" name="main_negotiation" id="main_negotiation"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="خلاصه‌ای از مذاکره..."
                                        value="{{ old('main_negotiation', $sale->main_negotiation) }}">
                            </div>

                            @php
                                $editNextNegotiationDate = old('next_negotiation_date',
                                    $sale->next_negotiation_date
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d')
                                        : ''
                                );

                                if ($editNextNegotiationDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $editNextNegotiationDate)) {
                                    try {
                                        $editNextNegotiationDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($editNextNegotiationDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {}
                                }
                            @endphp

                            <!-- تاریخ پیگیری بعدی -->
                            <div class="sm:col-span-2">
                                <label for="next_negotiation_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    تاریخ پیگیری بعدی
                                </label>
                                    <input data-jdp
                                        data-jdp-min-date="{{ \Morilog\Jalali\Jalalian::now()->subDays(2)->format('Y/m/d') }}"
                                        name="next_negotiation_date" id="next_negotiation_date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50 hover:bg-white text-sm"
                                        value="{{ $editNextNegotiationDate }}">
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

            <!-- Step 4: Follow-ups -->
            <div class="step-content hidden" id="step-4">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <span>پیگیری‌های ثبت شده</span>
                        </h2>
                    </div>

                    <div class="p-3 sm:p-4">
                        @forelse($sale->followups as $i => $f)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3">
                            <input type="hidden" name="existing_followups[{{ $i }}][id]" value="{{ $f->id }}">
                            
                                <h5 class="text-sm font-bold text-blue-600 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    پیگیری {{ $i + 1 }}
                                </h5>

                                @php
                                $oldNextFollowupDate = old("existing_followups.$i.next_followup_date",
                                    $f->next_followup_date
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d')
                                        : ''
                                );

                                if ($oldNextFollowupDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $oldNextFollowupDate)) {
                                    try {
                                        $oldNextFollowupDate = \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($oldNextFollowupDate)
                                        )->format('Y/m/d');
                                    } catch (\Exception $e) {}
                                }
                            @endphp

                                <div class="grid grid-cols-1 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            تاریخ پیگیری بعدی
                                        </label>
                                        <input data-jdp
                                    name="existing_followups[{{ $i }}][next_followup_date]"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white text-sm"
                                    value="{{ $oldNextFollowupDate }}">
                            </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            یادداشت پیگیری
                                        </label>
                                        <textarea name="existing_followups[{{ $i }}][followup_text]" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" 
                                                  rows="3">{{ old("existing_followups.$i.followup_text", $f->followup_text) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center text-gray-600 text-sm">
                                <svg class="w-12 h-12 mx-auto text-blue-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                هیچ پیگیری‌ای ثبت نشده است
                            </div>
                        @endforelse
                    </div>
                </div>
                    </div>

            <!-- Navigation Buttons -->
            <div class="flex flex-col sm:flex-row justify-between gap-2 sm:gap-3 pt-2">
                <div class="flex flex-col xs:flex-row gap-2 w-full sm:w-auto">
                    <button type="button" id="prevBtn"
                            class="flex-1 xs:flex-none inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span>قبلی</span>
                    </button>
                    <button type="button" id="nextBtn"
                            class="flex-1 xs:flex-none inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2.5 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <span>بعدی</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex flex-col xs:flex-row gap-2 w-full sm:w-auto">
                    <a href="{{ route('sales.index') }}" 
                       id="cancelBtn"
                       class="flex-1 xs:flex-none inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>انصراف</span>
                    </a>
                    <button type="submit" id="submitBtn" class="flex-1 xs:flex-none hidden items-center justify-center gap-1.5 px-4 sm:px-5 py-2.5 sm:py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ذخیره تغییرات</span>
                    </button>
                </div>
            </div>
            </form>

    </div>
</div>

<!-- Template for new product row -->
<template id="productFormTemplate">
    <div class="product-form bg-blue-50 border border-blue-200 rounded-lg p-2.5 sm:p-3">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
            <div class="lg:col-span-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    محصول
                </label>
                <select name="requested_products[]" class="form-select product-select w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm">
                    <option value="">انتخاب محصول...</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                        {{ $product->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                    </svg>
                    مقدار
                </label>
                <input type="number" name="volume[]" class="volume-input w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" 
                       placeholder="500">
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    قیمت واحد
                </label>
                <input type="number" name="unit_price[]" class="unit-price w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-500 focus:border-transparent text-xs sm:text-sm bg-gray-100" 
                       placeholder="0">
            </div>
            <div class="lg:col-span-2">
                <button type="button" class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors text-xs font-medium border border-red-200 hover:border-red-300 removeProductBtn">
                    <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span class="hidden sm:inline mr-1">حذف</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
// Multi-step Navigation
    let currentStep = 1;
    const totalSteps = 4;

    function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));
    // Show current step
    document.getElementById('step-' + step).classList.remove('hidden');
    
    // Update step indicators
    document.querySelectorAll('.step-indicator').forEach((stepEl) => {
        const stepNumber = parseInt(stepEl.dataset.step);
        const circle = stepEl.querySelector('.step-circle');
        const label = stepEl.querySelector('.step-label');
        
        if (stepNumber < step) {
            // Completed
            circle.classList.remove('bg-gray-300', 'text-gray-600', 'bg-blue-600');
            circle.classList.add('bg-blue-700', 'text-white');
            label.classList.remove('text-gray-500', 'text-blue-600');
            label.classList.add('text-blue-700');
        } else if (stepNumber === step) {
            // Active
            circle.classList.remove('bg-gray-300', 'text-gray-600', 'bg-blue-700');
            circle.classList.add('bg-blue-600', 'text-white');
            label.classList.remove('text-gray-500', 'text-blue-700');
            label.classList.add('text-blue-600');
            } else {
            // Future
            circle.classList.remove('bg-blue-600', 'text-white', 'bg-blue-700');
            circle.classList.add('bg-gray-300', 'text-gray-600');
            label.classList.remove('text-blue-600', 'text-blue-700');
            label.classList.add('text-gray-500');
        }
    });
    
    // Control buttons
    document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-flex';
    document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'inline-flex';
    document.getElementById('submitBtn').style.display = step === totalSteps ? 'inline-flex' : 'none';
}

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

showStep(currentStep);

// Responsible Management
    let responsibleIndex = {{ $responsibleIndex ?? 0 }};

    document.getElementById('add-responsible').addEventListener('click', function () {
        const wrapper = document.getElementById('responsibles-wrapper');
        const newItem = document.createElement('div');
    newItem.className = 'responsible-item mb-2.5 p-2.5 sm:p-3 bg-blue-50 border border-blue-200 rounded-lg';
        newItem.innerHTML = `
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
            <div class="lg:col-span-5">
                <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    نام مسئول <span class="text-red-500">*</span>
                </label>
                <input type="text" name="responsibles[${responsibleIndex}][responsible_name]" required
                       class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm"
                       placeholder="نام و نام خانوادگی">
            </div>
            <div class="lg:col-span-5">
                <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1">
                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    شماره تماس <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="responsibles[${responsibleIndex}][phone]" dir="rtl" required
                       class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm"
                       placeholder="09123456789">
            </div>
            <div class="lg:col-span-2">
                <button type="button" class="w-full px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors text-xs font-medium border border-red-200 hover:border-red-300 remove-responsible">
                    <svg class="w-3.5 h-3.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span class="hidden sm:inline mr-1">حذف</span>
                </button>
            </div>
        </div>
        `;
        wrapper.appendChild(newItem);
        responsibleIndex++;
    });

    document.getElementById('responsibles-wrapper').addEventListener('click', function (e) {
    if (e.target.closest('.remove-responsible')) {
        const items = document.querySelectorAll('.responsible-item');
            if (items.length > 1) {
                e.target.closest('.responsible-item').remove();
            } else {
                alert('حداقل یک مسئول باید وجود داشته باشد');
            }
        }
    });

// Product Management
function calculateTotalPrice() {
    let total = 0;
    document.querySelectorAll('.product-form').forEach(form => {
        const volume = parseFloat(form.querySelector('[name="volume[]"]').value) || 0;
        const price = parseFloat(form.querySelector('[name="unit_price[]"]').value) || 0;
        total += volume * price;
    });
    document.getElementById('grandTotal').textContent = total.toLocaleString() + ' تومان';
    document.getElementById('totalPriceInput').value = total;
}

document.addEventListener('input', function (e) {
    if (e.target.matches('[name="volume[]"], [name="unit_price[]"]')) {
        calculateTotalPrice();
    }
});

document.addEventListener('change', function(e) {
    if (e.target.matches('.product-select')) {
        const select = e.target;
        const selectedOption = select.options[select.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || 0;
        select.closest('.product-form').querySelector('.unit-price').value = price;
        calculateTotalPrice();
    }
});

document.getElementById('addProductBtn').addEventListener('click', function() {
    const template = document.getElementById('productFormTemplate').content.cloneNode(true);
    document.getElementById('productFormsContainer').appendChild(template);
    calculateTotalPrice();
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.removeProductBtn')) {
        const productForms = document.querySelectorAll('.product-form');
        if (productForms.length > 1) {
            e.target.closest('.product-form').remove();
            calculateTotalPrice();
        } else {
            alert('حداقل یک محصول باید وجود داشته باشد');
        }
    }
});

calculateTotalPrice();

// Jalali Datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}

// Prevent Enter key submission except in textarea
document.addEventListener("keydown", function (event) {
    if (event.key === "Enter" && event.target.tagName.toLowerCase() !== "textarea") {
        event.preventDefault();
    }
});

// Cancel button confirmation
document.getElementById('cancelBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: 'انصراف از ویرایش',
        text: 'آیا مطمئن هستید که می‌خواهید انصراف دهید؟ تغییرات ذخیره نشده از دست خواهد رفت.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'بله، انصراف',
        cancelButtonText: 'خیر، ادامه می‌دهم',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ route("sales.index") }}';
        }
    });
});
</script>

@endcomponent
