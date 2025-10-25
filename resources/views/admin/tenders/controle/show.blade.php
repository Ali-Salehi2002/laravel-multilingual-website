@component('admin.layouts.content')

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
                    ];

                    $statusColors = [
                        'approved' => 'bg-amber-500',
                        'participated' => 'bg-blue-500',
                        'won' => 'bg-emerald-500',
                        'lost' => 'bg-rose-500',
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

                    <!-- Control Table -->
                    <div class="overflow-hidden rounded-lg border border-gray-200 mb-4">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-slate-700 text-white">
                                    <th class="px-4 py-3 text-xs font-semibold text-center w-1/4">وضعیت</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-center w-1/4">توضیحات</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-center w-1/6">نتیجه</th>
                                    <th class="px-4 py-3 text-xs font-semibold text-center w-1/3">توضیحات نتیجه</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white hover:bg-slate-50 transition-colors">
                                    <!-- Status -->
                                    <td class="px-4 py-4 border-b border-gray-200">
                                        <select name="status" 
                                            class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-all bg-white">
                                            <option value="documents_received" 
                                                @selected(old('status', $controle?->status) === 'documents_received')>
                                                📥 دریافت اسناد
                                            </option>
                                            <option value="under_review" 
                                                @selected(old('status', $controle?->status) === 'under_review')>
                                                🔍 در حال بررسی
                                            </option>
                                            <option value="estimated" 
                                                @selected(old('status', $controle?->status) === 'estimated')>
                                                ✅ برآورد شده
                                            </option>
                                        </select>
                                        @error('status')
                                            <div class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <!-- Status Description -->
                                    <td class="px-4 py-4 border-b border-gray-200">
                                        <textarea name="documents_explanation" rows="3"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-all resize-none"
                                            placeholder="توضیحات تکمیلی...">{{ old('documents_explanation', $controle?->documents_explanation) }}</textarea>
                                    </td>

                                    <!-- Result -->
                                    <td class="px-4 py-4 border-b border-gray-200">
                                        <div class="flex justify-center items-center gap-3">
                                            <label class="relative inline-flex items-center cursor-pointer group">
                                                <input type="radio" name="won" value="1"
                                                    class="sr-only peer"
                                                    @checked(old('won', $controle?->won) === 1)>
                                                <div class="w-12 h-12 flex items-center justify-center rounded-lg border-2 border-gray-300 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all group-hover:scale-105">
                                                    <svg class="w-6 h-6 text-gray-400 peer-checked:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </div>
                                            </label>
                                            <label class="relative inline-flex items-center cursor-pointer group">
                                                <input type="radio" name="won" value="0"
                                                    class="sr-only peer"
                                                    @checked(old('won', $controle?->won) === 0)>
                                                <div class="w-12 h-12 flex items-center justify-center rounded-lg border-2 border-gray-300 peer-checked:border-rose-500 peer-checked:bg-rose-50 transition-all group-hover:scale-105">
                                                    <svg class="w-6 h-6 text-gray-400 peer-checked:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </div>
                                            </label>
                                        </div>
                                        @error('won')
                                            <div class="text-rose-600 text-xs mt-1 text-center font-medium">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <!-- Result Description -->
                                    <td class="px-4 py-4 border-b border-gray-200">
                                        <textarea name="won_explanation" rows="3"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-all resize-none"
                                            placeholder="دلایل و توضیحات...">{{ old('won_explanation', $controle?->won_explanation) }}</textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($tender->visit_date)
                        <!-- Inspection Assignment -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg border border-blue-200 p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-grow">
                                    <label for="assigned_inspectors" class="block text-sm font-bold text-slate-800 mb-1">
                                        افراد اعزامی برای بازدید
                                    </label>
                                    <p class="text-xs text-slate-600 mb-3">انتخاب اعضای تیم جهت بازدید از محل پروژه</p>
                                    <!-- Hidden input to ensure empty array is sent when all items are removed -->
                                    <input type="hidden" name="assigned_inspectors[]" value="">
                                    <select name="assigned_inspectors[]" id="assigned_inspectors" multiple
                                        class="w-full px-3 py-2.5 text-sm border-2 border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all">
                                        @if($controle && $controle->assigned_inspectors)
                                            @foreach($controle->assigned_inspectors as $inspector)
                                                <option value="{{ $inspector }}" selected>{{ $inspector }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="flex items-center gap-1.5 text-xs text-blue-700 mt-2">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>می‌توانید از لیست انتخاب کنید یا نام جدید وارد نمایید</span>
                                    </div>
                                </div>
                            </div>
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
/* Enhanced Select2 Styling */
.select2-container--default .select2-selection--multiple {
    background: linear-gradient(to bottom, #ffffff, #fafbfc) !important;
    border: 2px solid #bfdbfe !important;
    border-radius: 0.5rem !important;
    padding: 0.5rem !important;
    min-height: 3rem !important;
    transition: all 0.2s ease !important;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

.select2-container--default .select2-selection--multiple:hover {
    border-color: #93c5fd !important;
}

/* Selected Items (Tags) */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
    border: none !important;
    border-radius: 0.375rem !important;
    color: white !important;
    padding: 0.375rem 0.75rem !important;
    margin: 0.125rem !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2) !important;
    transition: all 0.2s ease !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
    box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3) !important;
    transform: translateY(-1px) !important;
}

/* Remove button for tags */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: rgba(255, 255, 255, 0.8) !important;
    font-size: 1.125rem !important;
    font-weight: bold !important;
    margin-left: 0.375rem !important;
    margin-right: 0 !important;
    border: none !important;
    transition: all 0.15s ease !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: white !important;
    background: rgba(255, 255, 255, 0.2) !important;
    border-radius: 50% !important;
}

/* Search Input */
.select2-container--default .select2-search--inline .select2-search__field {
    padding: 0.375rem !important;
    font-size: 0.875rem !important;
    color: #1e293b !important;
    min-width: 150px !important;
}

.select2-container--default .select2-search--inline .select2-search__field::placeholder {
    color: #94a3b8 !important;
    font-weight: 400 !important;
}

/* Dropdown */
.select2-dropdown {
    border: 2px solid #bfdbfe !important;
    border-radius: 0.5rem !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    overflow: hidden !important;
    margin-top: 0.25rem !important;
}

/* Search Box in Dropdown */
.select2-container--default .select2-search--dropdown .select2-search__field {
    border: 2px solid #e5e7eb !important;
    border-radius: 0.5rem !important;
    padding: 0.75rem !important;
    font-size: 0.875rem !important;
    margin: 0.75rem !important;
    width: calc(100% - 1.5rem) !important;
    transition: all 0.2s ease !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    border-color: #3b82f6 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

/* Dropdown Results */
.select2-container--default .select2-results__option {
    padding: 0.75rem 1rem !important;
    font-size: 0.875rem !important;
    transition: all 0.15s ease !important;
    color: #334155 !important;
}

.select2-container--default .select2-results__option--highlighted {
    background: linear-gradient(to right, #dbeafe, #bfdbfe) !important;
    color: #1e40af !important;
    font-weight: 500 !important;
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background: #f0f9ff !important;
    color: #1e40af !important;
    font-weight: 500 !important;
    position: relative !important;
    padding-right: 2.5rem !important;
}

.select2-container--default .select2-results__option[aria-selected=true]::before {
    content: "✓" !important;
    position: absolute !important;
    right: 1rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #3b82f6 !important;
    font-weight: bold !important;
    font-size: 1.125rem !important;
}

/* No Results Message */
.select2-container--default .select2-results__option--nodata {
    padding: 1rem !important;
    text-align: center !important;
    color: #64748b !important;
    font-size: 0.875rem !important;
}

/* Loading State */
.select2-container--default .select2-results__option--loading {
    padding: 1rem !important;
    text-align: center !important;
    color: #3b82f6 !important;
    font-size: 0.875rem !important;
}

/* Clear Button */
.select2-container--default .select2-selection--multiple .select2-selection__clear {
    color: #64748b !important;
    font-size: 1.25rem !important;
    margin-top: 0.25rem !important;
    transition: all 0.15s ease !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__clear:hover {
    color: #ef4444 !important;
}

/* Arrow Indicator */
.select2-container--default .select2-selection--multiple .select2-selection__arrow {
    display: none !important;
}

/* RTL Support */
.select2-container[dir="rtl"] .select2-selection--multiple .select2-selection__choice {
    margin-right: 0.125rem !important;
    margin-left: 0.125rem !important;
}

.select2-container[dir="rtl"] .select2-selection--multiple .select2-selection__choice__remove {
    margin-right: 0.375rem !important;
    margin-left: 0 !important;
}

/* Animation for dropdown */
@keyframes select2FadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.select2-dropdown {
    animation: select2FadeIn 0.2s ease-out !important;
}

/* Scrollbar Styling */
.select2-results__options::-webkit-scrollbar {
    width: 8px !important;
}

.select2-results__options::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 4px !important;
}

.select2-results__options::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 4px !important;
}

.select2-results__options::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}
</style>

<script>
// Initialize Select2 with professional settings
if (typeof $ !== 'undefined' && $.fn.select2) {
    $(document).ready(function() {
        $('#assigned_inspectors').select2({
            tags: true,
            placeholder: "🔍 انتخاب یا وارد کردن نام افراد...",
            allowClear: true,
            width: '100%',
            dir: 'rtl',
            theme: 'default',
            language: {
                noResults: function() {
                    return "❌ نتیجه‌ای یافت نشد";
                },
                searching: function() {
                    return "⏳ در حال جستجو...";
                },
                inputTooShort: function() {
                    return "لطفا حداقل یک کاراکتر وارد کنید";
                },
                maximumSelected: function(args) {
                    return "شما فقط می‌توانید " + args.maximum + " مورد انتخاب کنید";
                },
                removeAllItems: function() {
                    return "حذف همه موارد";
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
            },
            templateSelection: function(data) {
                if (data.id === '') {
                    return data.text;
                }
                return $('<span>👤 ' + data.text + '</span>');
            },
            escapeMarkup: function(markup) {
                return markup;
            }
        });

        // Add subtle animation on selection change
        $('#assigned_inspectors').on('select2:select select2:unselect', function(e) {
            $(this).next('.select2-container').find('.select2-selection').addClass('pulse');
            setTimeout(function() {
                $('#assigned_inspectors').next('.select2-container').find('.select2-selection').removeClass('pulse');
            }, 300);
        });
    });
}
</script>
