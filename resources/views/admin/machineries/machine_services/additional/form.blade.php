@component('admin.layouts.content', ['title' => 'اطلاعات تکمیلی ماشین آلات', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'اطلاعات تکمیلی']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">اطلاعات تکمیلی</h1>
                    <p class="text-xs text-gray-500">{{ $machinery->name }}</p>
                </div>
            </div>
            <a href="{{ route('machineries.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>لیست ماشین‌آلات</span>
            </a>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Card Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>فرم اطلاعات تکمیلی</span>
                </h2>
            </div>

            <form action="{{ route('additional-info.save', $machinery->id) }}" method="POST" class="p-3 sm:p-4">
                @csrf

                <div class="space-y-4">
                    
                    <!-- اطلاعات عمومی -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            اطلاعات عمومی
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="system" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    سیستم
                                </label>
                                <select name="system" id="system"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                    <option value="خودرو" {{ old('system', $additionalInfo->system) == 'خودرو' ? 'selected' : '' }}>خودرو</option>
                                    <option value="تجهیزات" {{ old('system', $additionalInfo->system) == 'تجهیزات' ? 'selected' : '' }}>تجهیزات</option>
                                </select>
                            </div>

                            <div>
                                <label for="model" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    مدل
                                </label>
                                <input type="text" name="model" id="model"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="مدل را وارد کنید"
                                       value="{{ old('model', $additionalInfo->model) }}">
                            </div>

                            <div>
                                <label for="capacity" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    ظرفیت
                                </label>
                                <input type="text" name="capacity" id="capacity"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="ظرفیت را وارد کنید"
                                       value="{{ old('capacity', $additionalInfo->capacity) }}">
                            </div>

                            <div>
                                <label for="fuel_type" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    نوع سوخت
                                </label>
                                <input type="text" name="fuel_type" id="fuel_type"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="نوع سوخت را وارد کنید"
                                       value="{{ old('fuel_type', $additionalInfo->fuel_type) }}">
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات خودرو -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            اطلاعات خودرو
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div>
                                <label for="city_plate" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    شهر پلاک
                                </label>
                                <input type="text" name="city_plate" id="city_plate"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="شهر پلاک"
                                       value="{{ old('city_plate', $additionalInfo->city_plate) }}">
                            </div>

                            <div>
                                <label for="serial_plate" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    سریال پلاک
                                </label>
                                <input type="text" name="serial_plate" id="serial_plate"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="سریال پلاک"
                                       value="{{ old('serial_plate', $additionalInfo->serial_plate) }}">
                            </div>

                            <div>
                                <label for="engine_number" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    شماره موتور
                                </label>
                                <input type="text" name="engine_number" id="engine_number"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="شماره موتور"
                                       value="{{ old('engine_number', $additionalInfo->engine_number) }}">
                            </div>

                            <div>
                                <label for="chassis_number" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    شماره شاسی
                                </label>
                                <input type="text" name="chassis_number" id="chassis_number"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="شماره شاسی"
                                       value="{{ old('chassis_number', $additionalInfo->chassis_number) }}">
                            </div>

                            <div>
                                <label for="vin" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    VIN
                                </label>
                                <input type="text" name="vin" id="vin"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="VIN"
                                       value="{{ old('vin', $additionalInfo->vin) }}">
                            </div>

                            <div>
                                <label for="car_color" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    رنگ خودرو
                                </label>
                                <input type="text" name="car_color" id="car_color"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="رنگ خودرو"
                                       value="{{ old('car_color', $additionalInfo->car_color) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ $additionalInfo->exists ? 'بروزرسانی' : 'ذخیره' }}</span>
                    </button>
                    <a href="{{ route('machineries.index') }}" 
                       class="order-2 sm:order-2 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>انصراف</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endcomponent
