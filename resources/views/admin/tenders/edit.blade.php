@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status])],
    ['label' => $tender->title, 'url' => route('tenders.show', $tender->id)],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش مناقصه</h1>
            </div>
            <a href="{{ route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status]) }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span>بازگشت به لیست</span>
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

        <form action="{{ route('tenders.update', $tender->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- General Info Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>اطلاعات کلی</span>
                    </h2>
                </div>

                <div class="p-3 sm:p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <!-- عنوان مناقصه -->
                        <div>
                            <label for="title" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                </svg>
                                عنوان مناقصه <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                   value="{{ old('title', $tender->title) }}">
                        </div>

                        <!-- کارفرما -->
                        <div>
                            <label for="employer" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                کارفرما <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="employer" id="employer" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                   value="{{ old('employer', $tender->employer) }}">
                        </div>

                        <!-- نوع مناقصه -->
                        <div>
                            <label for="is_two_stage" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                نوع مناقصه
                            </label>
                            <select name="is_two_stage" id="is_two_stage"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                <option value="0" {{ old('is_two_stage', $tender->is_two_stage) == 0 ? 'selected' : '' }}>تک مرحله‌ای</option>
                                <option value="1" {{ old('is_two_stage', $tender->is_two_stage) == 1 ? 'selected' : '' }}>دو مرحله‌ای</option>
                            </select>
                        </div>

                        <!-- مدت پیمان -->
                        <div>
                            <label for="contract_duration" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                مدت پیمان
                            </label>
                            <input type="text" name="contract_duration" id="contract_duration"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                   value="{{ old('contract_duration', $tender->contract_duration ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>پرداخت و مالی</span>
                    </h2>
                </div>

                <div class="p-3 sm:p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <!-- مبلغ -->
                        <div>
                            <label for="amount" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                مبلغ (ریال)
                            </label>
                            <input type="text" name="amount" id="amount"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center"
                                   value="{{ old('amount', number_format($tender->amount)) }}">
                        </div>

                        <!-- تعدیل -->
                        <div>
                            <label for="taadil" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                تعدیل
                            </label>
                            <select name="taadil" id="taadil"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                <option value="" {{ old('taadil', $tender->taadil ?? '') === '' || old('taadil', $tender->taadil ?? '') === null ? 'selected' : '' }}>— نامشخص —</option>
                                <option value="1" {{ old('taadil', $tender->taadil ?? '') === 1 ? 'selected' : '' }}>دارد</option>
                                <option value="0" {{ old('taadil', $tender->taadil ?? '') === 0 ? 'selected' : '' }}>ندارد</option>
                            </select>
                        </div>

                        <!-- پیش‌پرداخت -->
                        <div>
                            <label for="pish_pardakht" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                                پیش‌پرداخت
                            </label>
                            <select name="pish_pardakht" id="pish_pardakht"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                <option value="" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === '' || old('pish_pardakht', $tender->pish_pardakht ?? '') === null ? 'selected' : '' }}>— نامشخص —</option>
                                <option value="1" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === 1 ? 'selected' : '' }}>دارد</option>
                                <option value="0" {{ old('pish_pardakht', $tender->pish_pardakht ?? '') === 0 ? 'selected' : '' }}>ندارد</option>
                            </select>
                        </div>

                        <!-- نحوه پرداخت -->
                        <div>
                            <label for="payment_method" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                نحوه پرداخت کارفرما
                            </label>
                            <select name="payment_method" id="payment_method"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                <option value="">انتخاب یا وارد کنید...</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ old('payment_method', $tender->payment_method ?? '') == $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- درصد پیش پرداخت -->
                        <div class="sm:col-span-2">
                            <label for="pish_pardakht_percent" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                درصد پیش پرداخت
                            </label>
                            <textarea name="pish_pardakht_percent" id="pish_pardakht_percent" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">{{ old('pish_pardakht_percent', $tender->pish_pardakht_percent ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dates Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>تاریخ‌ها و بازدیدها</span>
                    </h2>
                </div>

                <div class="p-3 sm:p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <!-- مهلت دریافت اسناد -->
                        <div>
                            <label for="document_receive_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                مهلت دریافت اسناد
                            </label>
                            <input type="text" name="document_receive_date" id="document_receive_date" data-jdp
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center bg-gray-50 hover:bg-white"
                                   value="{{ old('document_receive_date', $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '') }}">
                        </div>

                        <!-- مهلت ارسال پیشنهاد -->
                        <div>
                            <label for="proposal_deadline" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                مهلت ارسال پیشنهاد
                            </label>
                            <input type="text" name="proposal_deadline" id="proposal_deadline" data-jdp
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center bg-gray-50 hover:bg-white"
                                   value="{{ old('proposal_deadline', $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '') }}">
                        </div>

                        <!-- تاریخ بازدید -->
                        <div>
                            <label for="visit_date" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                تاریخ بازدید
                            </label>
                            <input type="text" name="visit_date" id="visit_date" data-jdp
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center bg-gray-50 hover:bg-white"
                                   value="{{ old('visit_date', $tender->visit_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '') }}">
                        </div>

                        <!-- بازدید -->
                        <div>
                            <label for="mandatory_visit" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                بازدید
                            </label>
                            <select name="mandatory_visit" id="mandatory_visit"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                                <option value="" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') === '' || old('mandatory_visit', $tender->mandatory_visit ?? '') === null ? 'selected' : '' }}>— نامشخص —</option>
                                <option value="1" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') === 1 ? 'selected' : '' }}>اجباری</option>
                                <option value="0" {{ old('mandatory_visit', $tender->mandatory_visit ?? '') === 0 ? 'selected' : '' }}>اختیاری</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Files & Notes Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
                <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                    <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span>فایل‌ها و توضیحات</span>
                    </h2>
                </div>

                <div class="p-3 sm:p-4">
                    <div class="grid grid-cols-1 gap-3 sm:gap-4">
                        <!-- فایل PDF -->
                        <div>
                            <label for="pdf_path" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                فایل PDF مناقصه
                            </label>
                            @if($tender->pdf_path)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $tender->pdf_path) }}" target="_blank" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg transition-colors text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        مشاهده فایل موجود
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="pdf_path" id="pdf_path" accept="application/pdf"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">
                            <p class="text-xs text-gray-500 mt-1">در صورت عدم انتخاب فایل جدید، فایل قبلی حفظ می‌شود</p>
                        </div>

                        <!-- توضیحات -->
                        <div>
                            <label for="description" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                </svg>
                                توضیحات
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm">{{ old('description', $tender->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row justify-between gap-2 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>به‌روزرسانی</span>
                </button>
                <a href="{{ route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status]) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 font-medium text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span>انصراف</span>
                </a>
            </div>
        </form>

    </div>
</div>

<script>
// Jalali Datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}

// Amount formatting
const amountInput = document.getElementById('amount');
if (amountInput) {
    amountInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/,/g, '');
        if (!isNaN(value) && value !== '') {
            e.target.value = Number(value).toLocaleString('en-US');
        }
    });
}

// Payment method select2
if (typeof $ !== 'undefined' && $.fn.select2) {
    $(document).ready(function() {
        $('#payment_method').select2({
            tags: true,
            placeholder: "انتخاب یا وارد کنید...",
            allowClear: true,
            width: '100%'
        });
    });
}

// Prevent Enter key submission except in textarea
document.addEventListener("keydown", function (event) {
    if (event.key === "Enter" && event.target.tagName.toLowerCase() !== "textarea") {
        event.preventDefault();
    }
});
</script>

@endcomponent
