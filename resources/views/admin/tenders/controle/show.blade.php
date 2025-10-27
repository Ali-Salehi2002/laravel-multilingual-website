@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index')],
    ['label' => 'کنترل مناقصه']
]])

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-slate-100 py-4 px-3" dir="rtl">
    <div class="max-w-6xl mx-auto">

        <!-- Compact Header Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-4 overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-slate-700 to-slate-800">
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-white">کنترل مناقصه</h1>
                        <p class="text-xs text-slate-300 mt-0.5">{{ Str::limit($tender->title, 50) }}</p>
                    </div>
                </div>

                @php
                    $statusLabels = [
                        'approved' => 'تایید شده',
                        'participated' => 'شرکت کرده',
                        'won' => 'برنده',
                        'lost' => 'ناموفق',
                        'didnt_participate' => 'شرکت نکرده',
                    ];

                    $statusColors = [
                        'approved' => 'bg-amber-500',
                        'participated' => 'bg-blue-500',
                        'won' => 'bg-emerald-500',
                        'lost' => 'bg-rose-500',
                        'didnt_participate' => 'bg-gray-500',
                    ];

                    $statusText = $statusLabels[$tender->status] ?? 'نامشخص';
                    $statusColor = $statusColors[$tender->status] ?? 'bg-gray-500';
                @endphp

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-white {{ $statusColor }}">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                        {{ $statusText }}
                    </span>
                    <a href="{{ route('tenders.index', ['status' => $tender->status]) }}" 
                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all text-xs font-medium backdrop-blur-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        بازگشت
                    </a>
                </div>
            </div>
        </div>

        @can('tenders.controle')
            <!-- Main Control Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50 px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-6 bg-slate-700 rounded-full"></div>
                        <h2 class="text-sm font-bold text-slate-800">اطلاعات کنترل</h2>
                        <span class="text-xs text-slate-500 font-normal">/ تکمیل فرم ارزیابی</span>
                    </div>
                </div>

                <form action="{{ $controle && $controle->exists 
                                ? route('tender_controles.update', $controle->id) 
                                : route('tender_controles.store') }}" 
                      method="POST" 
                      novalidate 
                      class="p-4">
                    @csrf
                    @if($controle && $controle->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                    <!-- Professional Compact Design -->
                    <div class="bg-white rounded-lg border border-gray-300 overflow-hidden shadow-sm mb-4">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-l from-slate-700 to-slate-800">
                                    <th class="px-5 py-3.5 text-sm font-semibold text-white text-right w-1/5">مرحله</th>
                                    <th class="px-5 py-3.5 text-sm font-semibold text-white text-center w-2/5">انتخاب وضعیت</th>
                                    <th class="px-5 py-3.5 text-sm font-semibold text-white text-right w-2/5">توضیحات تکمیلی</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <!-- Stage 1: Documents Received / Under Review -->
                                @php
                                    // Determine stage 1 value: if status is 'estimated', default to 'under_review'
                                    $stage1Status = old('status', $controle?->status);
                                    if ($stage1Status === 'estimated') {
                                        $stage1Status = 'under_review';
                                    }
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">۱</span>
                                            <span class="text-sm font-medium text-gray-800">دریافت اسناد</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-6">
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="status" value="documents_received" 
                                                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-2 focus:ring-blue-500"
                                                    @checked($stage1Status === 'documents_received')>
                                                <span class="text-sm text-gray-700 group-hover:text-blue-700 font-medium"> دریافت اسناد </span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="status" value="under_review" 
                                                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-2 focus:ring-blue-500"
                                                    @checked($stage1Status === 'under_review')>
                                                <span class="text-sm text-gray-700 group-hover:text-blue-700 font-medium">در حال بررسی</span>
                                            </label>
                                        </div>
                                        @error('status')
                                            <p class="text-red-600 text-xs mt-1.5 text-center">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="px-5 py-4">
                                        <textarea name="documents_explanation" rows="2"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none transition-shadow"
                                            placeholder="توضیحات مربوط به اسناد...">{{ old('documents_explanation', $controle?->documents_explanation) }}</textarea>
                                    </td>
                                </tr>

                                <!-- Stage 2: Estimated or Didn't Participate -->
                                @php
                                    // Determine stage 2 state
                                    $currentStatus = old('status', $controle?->status);
                                    $currentResult = old('result', $controle?->result);
                                    
                                    $isEstimated = $currentStatus === 'estimated' && $currentResult !== 'didnt_participate';
                                    $isDidntParticipate = $currentResult === 'didnt_participate';
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-700 text-xs font-bold">۲</span>
                                            <span class="text-sm font-medium text-gray-800">تصمیم برآورد</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-6">
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="stage2_decision" value="estimated" 
                                                    class="w-4 h-4 text-green-600 border-gray-300 focus:ring-2 focus:ring-green-500 stage2-radio"
                                                    @checked($isEstimated)>
                                                <span class="text-sm text-gray-700 group-hover:text-green-700 font-medium">برآورد شده</span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="stage2_decision" value="didnt_participate" 
                                                    class="w-4 h-4 text-gray-600 border-gray-300 focus:ring-2 focus:ring-gray-500 stage2-radio"
                                                    @checked($isDidntParticipate)>
                                                <span class="text-sm text-gray-700 group-hover:text-gray-800 font-medium">شرکت نکرده</span>
                                            </label>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1.5 text-center">برای لغو انتخاب، مجدداً کلیک کنید</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="text-xs text-gray-500 leading-relaxed">
                                            انتخاب کنید که آیا برآورد قیمت انجام شده یا تصمیم به عدم شرکت گرفته شده است
                                        </div>
                                    </td>
                                </tr>

                                <!-- Stage 3: Result (Only if estimated) -->
                                @php
                                    // Show stage 3 only if stage 2 is 'estimated'
                                    $showStage3 = $isEstimated;
                                @endphp
                                <tr id="result-row" class="bg-amber-50/50 hover:bg-amber-50 transition-colors" 
                                    style="display: {{ $showStage3 ? 'table-row' : 'none' }}">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">۳</span>
                                            <span class="text-sm font-medium text-gray-800">نتیجه نهایی</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-6">
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="result" value="won" 
                                                    class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-2 focus:ring-emerald-500 stage3-radio"
                                                    @checked($currentResult === 'won')>
                                                <span class="text-sm text-gray-700 group-hover:text-emerald-700 font-medium">برنده شده</span>
                                            </label>
                                            <label class="inline-flex items-center gap-2 cursor-pointer group">
                                                <input type="radio" name="result" value="lost" 
                                                    class="w-4 h-4 text-red-600 border-gray-300 focus:ring-2 focus:ring-red-500 stage3-radio"
                                                    @checked($currentResult === 'lost')>
                                                <span class="text-sm text-gray-700 group-hover:text-red-700 font-medium">برنده نشده</span>
                                            </label>
                                        </div>
                                        @error('result')
                                            <p class="text-red-600 text-xs mt-1.5 text-center">{{ $message }}</p>
                                        @enderror
                                        <p class="text-xs text-gray-500 mt-1.5 text-center">برای لغو انتخاب، مجدداً کلیک کنید</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <textarea name="result_explanation" rows="2"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-amber-500 focus:border-amber-500 resize-none transition-shadow"
                                            placeholder="دلایل و توضیحات نتیجه...">{{ old('result_explanation', $controle?->result_explanation) }}</textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($tender->visit_date)
                        <!-- Inspection Assignment -->
                        <div class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 mb-4">
                            <div class="flex items-center gap-2 mb-4">
                                <div class="flex items-center justify-center w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                    </svg>
                                </div>
                                <label for="assigned_inspectors" class="text-sm font-semibold text-gray-800">
                                    افراد اعزامی برای بازدید
                                </label>
                            </div>
                            
                            <!-- Hidden input to ensure empty array is sent when all items are removed -->
                            <input type="hidden" name="assigned_inspectors[]" value="">
                            <select name="assigned_inspectors[]" id="assigned_inspectors" multiple
                                class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                @if($controle && $controle->assigned_inspectors)
                                    @foreach($controle->assigned_inspectors as $inspector)
                                        <option value="{{ $inspector }}" selected>{{ $inspector }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <p class="text-xs text-gray-500 mt-2">می‌توانید از لیست انتخاب کنید یا نام جدید وارد نمایید</p>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="text-xs text-slate-500 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            آخرین بروزرسانی: {{ $controle && $controle->updated_at ? $controle->updated_at->diffForHumans() : 'جدید' }}
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('tenders.show', $tender->id) }}" 
                               class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all font-medium text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                انصراف
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center gap-1.5 px-6 py-2.5 bg-gradient-to-r from-slate-700 to-slate-800 hover:from-slate-800 hover:to-slate-900 text-white rounded-lg transition-all font-semibold text-sm shadow-lg shadow-slate-500/30 hover:shadow-xl">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ $controle && $controle->exists ? 'بروزرسانی' : 'ثبت اطلاعات' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endcan

    </div>
</div>

@endcomponent

<style>
/* Professional Select2 Styling */
.select2-container--default .select2-selection--multiple {
    background: #ffffff !important;
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    padding: 0.375rem !important;
    min-height: 2.5rem !important;
    transition: all 0.15s ease !important;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
    outline: none !important;
}

.select2-container--default .select2-selection--multiple:hover {
    border-color: #9ca3af !important;
}

/* Selected Items (Tags) */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: #6366f1 !important;
    border: none !important;
    border-radius: 0.25rem !important;
    color: white !important;
    padding: 0.25rem 0.5rem !important;
    margin: 0.125rem !important;
    font-size: 0.813rem !important;
    font-weight: 500 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.375rem !important;
    transition: all 0.15s ease !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
    background: #4f46e5 !important;
}

/* Remove button for tags */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: rgba(255, 255, 255, 0.85) !important;
    font-size: 0.875rem !important;
    font-weight: 600 !important;
    margin-left: 0.25rem !important;
    margin-right: 0 !important;
    border: none !important;
    transition: color 0.15s ease !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: white !important;
}

/* Search Input */
.select2-container--default .select2-search--inline .select2-search__field {
    padding: 0.25rem !important;
    font-size: 0.813rem !important;
    color: #111827 !important;
    min-width: 120px !important;
}

.select2-container--default .select2-search--inline .select2-search__field::placeholder {
    color: #9ca3af !important;
}

/* Dropdown */
.select2-dropdown {
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
    overflow: hidden !important;
    margin-top: 0.25rem !important;
}

/* Search Box in Dropdown */
.select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid #d1d5db !important;
    border-radius: 0.375rem !important;
    padding: 0.5rem !important;
    font-size: 0.813rem !important;
    margin: 0.5rem !important;
    width: calc(100% - 1rem) !important;
    transition: border-color 0.15s ease !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    border-color: #6366f1 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}

/* Dropdown Results */
.select2-container--default .select2-results__option {
    padding: 0.5rem 0.75rem !important;
    font-size: 0.813rem !important;
    transition: background-color 0.15s ease !important;
    color: #374151 !important;
}

.select2-container--default .select2-results__option--highlighted {
    background: #eef2ff !important;
    color: #4338ca !important;
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background: #f3f4f6 !important;
    color: #111827 !important;
    font-weight: 500 !important;
}

/* No Results Message */
.select2-container--default .select2-results__option--nodata {
    padding: 0.75rem !important;
    text-align: center !important;
    color: #6b7280 !important;
    font-size: 0.813rem !important;
}

/* Loading State */
.select2-container--default .select2-results__option--loading {
    padding: 0.75rem !important;
    text-align: center !important;
    color: #6366f1 !important;
    font-size: 0.813rem !important;
}

/* RTL Support */
.select2-container[dir="rtl"] .select2-selection--multiple .select2-selection__choice {
    margin-right: 0.125rem !important;
    margin-left: 0.125rem !important;
}

.select2-container[dir="rtl"] .select2-selection--multiple .select2-selection__choice__remove {
    margin-right: 0.25rem !important;
    margin-left: 0 !important;
}

/* Scrollbar Styling */
.select2-results__options::-webkit-scrollbar {
    width: 6px !important;
}

.select2-results__options::-webkit-scrollbar-track {
    background: #f9fafb !important;
}

.select2-results__options::-webkit-scrollbar-thumb {
    background: #d1d5db !important;
    border-radius: 3px !important;
}

.select2-results__options::-webkit-scrollbar-thumb:hover {
    background: #9ca3af !important;
}
</style>

<script>
// Handle stage 2 and stage 3 radio buttons with click-to-uncheck functionality
document.addEventListener('DOMContentLoaded', function() {
    const stage2Radios = document.querySelectorAll('.stage2-radio');
    const stage3Radios = document.querySelectorAll('.stage3-radio');
    const resultRow = document.getElementById('result-row');
    
    // Handle stage 2 decision change (show/hide stage 3)
    function updateResultRow() {
        const estimatedChecked = document.querySelector('input[name="stage2_decision"][value="estimated"]:checked');
        
        if (estimatedChecked) {
            resultRow.style.display = 'table-row';
        } else {
            resultRow.style.display = 'none';
        }
    }
    
    // Generic function to add click-to-uncheck functionality
    function makeRadiosUncheckable(radios, callback) {
        radios.forEach(radio => {
            radio.addEventListener('click', function(e) {
                // Check if this radio was already checked
                if (this.dataset.wasChecked === 'true') {
                    // Uncheck it
                    this.checked = false;
                    this.dataset.wasChecked = 'false';
                    if (callback) callback();
                } else {
                    // Clear all other radios' data in this group
                    radios.forEach(r => r.dataset.wasChecked = 'false');
                    // Mark this one as checked
                    this.dataset.wasChecked = 'true';
                    if (callback) callback();
                }
            });
        });
        
        // Initialize data attributes based on current state
        radios.forEach(radio => {
            radio.dataset.wasChecked = radio.checked ? 'true' : 'false';
        });
    }
    
    // Apply to stage 2 radios
    makeRadiosUncheckable(stage2Radios, updateResultRow);
    
    // Apply to stage 3 radios
    makeRadiosUncheckable(stage3Radios);
    
    // Initial state
    updateResultRow();
});

// Initialize Select2 with professional settings
if (typeof $ !== 'undefined' && $.fn.select2) {
    $(document).ready(function() {
        $('#assigned_inspectors').select2({
            tags: true,
            placeholder: "انتخاب یا وارد کردن نام افراد...",
            allowClear: false,
            width: '100%',
            dir: 'rtl',
            theme: 'default',
            language: {
                noResults: function() {
                    return "نتیجه‌ای یافت نشد";
                },
                searching: function() {
                    return "در حال جستجو...";
                },
                inputTooShort: function() {
                    return "لطفا حداقل یک کاراکتر وارد کنید";
                }
            },
            ajax: {
                url: '{{ route('tender_controles.inspectors') }}',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data.map(function(item) {
                            return {
                                id: item,
                                text: item
                            };
                        })
                    };
                },
                cache: true
            }
        });
    });
}
</script>
