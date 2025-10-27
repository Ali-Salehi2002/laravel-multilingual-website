@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status])],
    ['label' => $statusLabel],
    ['label' => $tender->title]
]])

@php
use Morilog\Jalali\Jalalian;
@endphp

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">جزئیات مناقصه</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">مشاهده اطلاعات کامل</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @if($tender->pdf_path)
                        <a href="{{ asset('storage/' . $tender->pdf_path) }}" target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            مشاهده PDF
                        </a>
                    @endif
                    <a href="{{ route('tenders.index', ['status' => $tender->status === 'in_progress' ? 'supervision' : $tender->status]) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        بازگشت
                    </a>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>جزئیات مناقصه</span>
                </h2>
            </div>

            <div class="p-3 sm:p-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <!-- General Info -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th colspan="2" class="px-3 py-2 text-xs font-semibold text-gray-700 text-right border-b border-gray-200">اطلاعات کلی</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700 w-1/3">عنوان</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->title }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">کارفرما</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->employer }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">نوع مناقصه</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->is_two_stage ? 'دو مرحله‌ای' : 'تک مرحله‌ای' }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">مدت پیمان</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->contract_duration ?? '-' }}</td>
                            </tr>
                        </tbody>

                        <!-- Financial -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th colspan="2" class="px-3 py-2 text-xs font-semibold text-gray-700 text-right border-b border-gray-200">پرداخت و مالی</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">مبلغ</td>
                                <td class="px-3 py-2 text-gray-600">{{ number_format($tender->amount) }} ریال</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">نحوه پرداخت</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->payment_method ?? '—' }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">تعدیل</td>
                                <td class="px-3 py-2 text-gray-600">{{ is_null($tender->taadil) ? '— نامشخص —' : ($tender->taadil ? 'دارد' : 'ندارد') }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">پیش‌پرداخت</td>
                                <td class="px-3 py-2 text-gray-600">{{ is_null($tender->pish_pardakht) ? '— نامشخص —' : ($tender->pish_pardakht ? 'دارد' : 'ندارد') }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">درصد پیش پرداخت</td>
                                <td class="px-3 py-2 text-gray-600 whitespace-pre-wrap">{{ $tender->pish_pardakht_percent ?? '-' }}</td>
                            </tr>
                        </tbody>

                        <!-- Dates -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th colspan="2" class="px-3 py-2 text-xs font-semibold text-gray-700 text-right border-b border-gray-200">تاریخ‌ها و بازدیدها</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">مهلت دریافت اسناد</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->document_receive_date ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') : '-' }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">مهلت ارسال پاکت‌ها</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->proposal_deadline ? Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') : '-' }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">تاریخ بازدید</td>
                                <td class="px-3 py-2 text-gray-600">{{ $tender->visit_date ? Jalalian::fromDateTime($tender->visit_date)->format('Y/m/d') : '-' }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">بازدید</td>
                                <td class="px-3 py-2 text-gray-600">{{ isset($tender->mandatory_visit) ? ($tender->mandatory_visit ? 'اجباری' : 'اختیاری') : '-' }}</td>
                            </tr>
                            @if($tender->tenderControle && $tender->tenderControle->assigned_inspectors && count($tender->tenderControle->assigned_inspectors) > 0)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-semibold text-gray-700">افراد اعزامی برای بازدید</td>
                                <td class="px-3 py-2 text-gray-600">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($tender->tenderControle->assigned_inspectors as $inspector)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                {{ $inspector }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>

                        <!-- Description -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th colspan="2" class="px-3 py-2 text-xs font-semibold text-gray-700 text-right border-b border-gray-200">توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td colspan="2" class="px-3 py-2 text-gray-600 whitespace-pre-wrap">{{ $tender->description ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        @php
            $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
        @endphp

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    <span>نظرات کاربران و وضعیت</span>
                </h2>
            </div>

            <div class="p-3 sm:p-4">
                @if($groupedComments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-center w-12">#</th>
                                    <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">کاربر</th>
                                    <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-right">پاسخ‌ها</th>
                                    <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-center">آخرین تاریخ</th>
                                    @can('tender-comments.delete')
                                        <th class="px-3 py-2 text-xs font-semibold text-gray-700 text-center">اقدامات</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($groupedComments as $index => $group)
                                    @php 
                                        $latest = $group['latest'];
                                        $older = $group['older'];
                                    @endphp

                                    <tr class="hover:bg-gray-50">
                                        <!-- Row number -->
                                        <td class="px-3 py-2 text-center font-semibold text-gray-700">{{ $loop->iteration }}</td>

                                        <!-- User -->
                                        <td class="px-3 py-2 font-semibold text-gray-800">
                                            {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $latest->user?->name ?? '---') }}
                                        </td>

                                        <!-- Comments -->
                                        <td class="px-3 py-2">
                                            <!-- Latest comment -->
                                            <div class="border border-gray-200 rounded-lg p-2 mb-2 bg-gray-50">
                                                <div class="flex justify-between items-start gap-2">
                                                    <span class="flex items-start gap-1.5">
                                                        @if($latest->approved)
                                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-green-100 text-green-600 flex-shrink-0 mt-0.5">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                                </svg>
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-100 text-red-600 flex-shrink-0 mt-0.5">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                                </svg>
                                                            </span>
                                                        @endif
                                                        <span class="text-gray-700">{{ $latest->explanation }}</span>
                                                    </span>
                                                    <span class="text-xs text-gray-500 whitespace-nowrap">
                                                        {{ Jalalian::fromDateTime($latest->updated_at)->format('Y/m/d') }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Older comments -->
                                            @foreach($older as $old)
                                                <div class="border border-gray-200 rounded-lg p-2 mb-2 opacity-50 line-through">
                                                    <div class="flex justify-between items-start gap-2">
                                                        <span class="flex items-start gap-1.5">
                                                            @if($old->approved)
                                                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-green-100 text-green-600 flex-shrink-0 mt-0.5">
                                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                                    </svg>
                                                                </span>
                                                            @else
                                                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-100 text-red-600 flex-shrink-0 mt-0.5">
                                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                                    </svg>
                                                                </span>
                                                            @endif
                                                            <span class="text-gray-700">{{ $old->explanation }}</span>
                                                        </span>
                                                        <span class="text-xs text-gray-500 whitespace-nowrap">
                                                            {{ Jalalian::fromDateTime($old->updated_at)->format('Y/m/d') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </td>

                                        <!-- Latest comment date -->
                                        <td class="px-3 py-2 text-center text-gray-600">
                                            {{ Jalalian::fromDateTime($latest->updated_at)->format('Y/m/d') }}
                                        </td>

                                        <!-- Actions -->
                                        @can('tender-comments.delete')
                                            <td class="px-3 py-2 text-center">
                                                <form action="{{ route('tender-comments.destroy', $latest->id) }}" method="POST"
                                                    onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-sm text-center py-4">هیچ نظری ثبت نشده است.</p>
                @endif

                <!-- Status Update -->
                @if($uniqueCommentersCount >= 4)
                    @can('tenders.update')
                        <div class="border-t border-gray-200 pt-3 mt-3">
                            <form action="{{ route('tenders.update-status', $tender->id) }}" method="POST" class="flex items-center justify-center gap-3">
                                @csrf
                                @method('PUT')
                                <label class="text-sm font-semibold text-gray-700">شرکت در مناقصه:</label>
                                
                                <button type="submit" name="status" value="approved" 
                                        class="inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm font-medium"
                                        onclick="return confirm('آیا از تایید این مناقصه مطمئن هستید؟')">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    تایید
                                </button>

                                <button type="submit" name="status" value="rejected" 
                                        class="inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors text-sm font-medium"
                                        onclick="return confirm('آیا از رد این مناقصه مطمئن هستید؟')">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    رد
                                </button>
                            </form>
                        </div>
                    @endcan
                @endif 
            </div>
        </div>

        <!-- User Comment Form -->
        @can('tender-comments.create')
            @if($tender->status === 'in_progress')
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3">
                    <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                        <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span>ثبت نظر جدید</span>
                        </h2>
                    </div>

                    <div class="p-3 sm:p-4">
                        @php
                            $hasUserComment = $tender->tenderComments->contains('user_id', auth()->user()->id);
                        @endphp

                        <form action="{{ route('tender-comments.store') }}" method="POST" class="flex flex-col sm:flex-row items-start gap-3">
                            @csrf
                            <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                            <div class="flex-shrink-0">
                                <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2 text-center">پاسخ شما</label>
                                <div class="flex flex-col gap-2">
                                    <!-- Agree -->
                                    <label class="flex items-center justify-center px-4 py-2 border-2 border-green-200 bg-green-50 hover:bg-green-100 rounded-lg cursor-pointer transition-colors">
                                        <input class="ml-2" type="radio" name="approved" value="1" {{ old('approved') == 1 ? 'checked' : '' }}>
                                        <span class="font-semibold text-green-700">موافق هستم</span>
                                    </label>

                                    <!-- Disagree -->
                                    <label class="flex items-center justify-center px-4 py-2 border-2 border-red-200 bg-red-50 hover:bg-red-100 rounded-lg cursor-pointer transition-colors">
                                        <input class="ml-2" type="radio" name="approved" value="0" {{ old('approved') === '0' ? 'checked' : '' }}>
                                        <span class="font-semibold text-red-700">موافق نیستم</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex-grow w-full">
                                <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">
                                    توضیح
                                    @if($hasUserComment)
                                        <span class="text-red-500 text-xs"> (الزامی)</span>
                                    @else
                                        <span class="text-gray-500 text-xs"> (اختیاری)</span>
                                    @endif
                                </label>
                                <input type="text" name="explanation"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="توضیح خود را وارد کنید"
                                       value="{{ old('explanation') }}"
                                       {{ $hasUserComment ? 'required' : '' }}>
                            </div>

                            <div class="flex-shrink-0 self-end">
                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors text-sm font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    ثبت نظر
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endcan

        <!-- Navigation Between Tenders -->
        @php
            $userId = auth()->user()->id;
            $currentStatus = $tender->status;
            
            // Get all tenders with the same status
            $query = \App\Models\Tender::where('status', $currentStatus);
            
            // Apply same ordering as index
            if ($currentStatus === 'approved') {
                $allTenders = $query->orderBy('proposal_deadline', 'asc')->get();
            } elseif ($currentStatus === 'in_progress') {
                // For supervision: uncommented first, then commented
                $allTendersBase = $query->with('tenderComments')->get();
                $uncommented = $allTendersBase->filter(function($t) use ($userId) {
                    return $t->tenderComments->where('user_id', $userId)->isEmpty();
                });
                $commented = $allTendersBase->filter(function($t) use ($userId) {
                    return $t->tenderComments->where('user_id', $userId)->isNotEmpty();
                });
                $allTenders = $uncommented->merge($commented)->values();
            } else {
                $allTenders = $query->orderBy('created_at', 'desc')->get();
            }
            
            // Find current tender index
            $currentIndex = $allTenders->search(function($t) use ($tender) {
                return $t->id === $tender->id;
            });
            
            // Get previous and next
            $previousTender = $currentIndex > 0 ? $allTenders[$currentIndex - 1] : null;
            $nextTender = $currentIndex !== false && $currentIndex < $allTenders->count() - 1 ? $allTenders[$currentIndex + 1] : null;
        @endphp

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                <div class="flex flex-col items-center justify-center gap-3">
                    <!-- Navigation Buttons -->
                    <div class="flex items-center gap-2">
                        <a href="{{ $previousTender ? route('tenders.show', $previousTender->id) : '#' }}" 
                           class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$previousTender ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            قبلی
                        </a>
                        <a href="{{ $nextTender ? route('tenders.show', $nextTender->id) : '#' }}" 
                           class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$nextTender ? 'opacity-50 cursor-not-allowed' : '' }}">
                            بعدی
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <!-- Page Info -->
                    <div class="text-xs sm:text-sm text-gray-600">
                        مناقصه {{ $currentIndex + 1 }} از {{ $allTenders->count() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endcomponent
