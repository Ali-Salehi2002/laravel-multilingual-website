@component('admin.layouts.content', ['title' => 'ویرایش مشتری', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'مشتریان روزانه', 'url' => route('daily-customers.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-orange-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش مشتری</h1>
            </div>
            <a href="{{ route('daily-customers.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <span>لیست مشتریان</span>
            </a>
        </div>

        <!-- Error & Success Alerts -->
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

        @if(session('success'))
            <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-xl shadow-sm mb-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Main Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-orange-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>فرم ویرایش</span>
                </h2>
            </div>

            <form action="{{ route('daily-customers.update', $customer->id) }}" method="POST" class="p-3 sm:p-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    
                    <!-- ID -->
                    <div>
                        <label for="id" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            کد تفضیلی <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="id" id="id" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm bg-gray-50"
                               placeholder="شناسه مشتری"
                               value="{{ old('id', $customer->id) }}" required>
                    </div>

                    <!-- Company Name -->
                    <div>
                        <label for="company_name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            مشتری
                        </label>
                        <input type="text" name="company_name" id="company_name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                               placeholder="نام شرکت"
                               value="{{ old('company_name', $customer->company_name) }}">
                    </div>

                    <!-- Responsible Name -->
                    <div>
                        <label for="name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            نام مسئول <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                               placeholder="نام را وارد کنید" required
                               value="{{ old('name', $customer->name) }}">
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
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                               placeholder="شماره تلفن"
                               value="{{ old('phone', $customer->phone) }}">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>بروزرسانی</span>
                    </button>
                    <a href="{{ route('daily-customers.index') }}" 
                       class="order-2 sm:order-2 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>بازگشت</span>
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

@endcomponent
