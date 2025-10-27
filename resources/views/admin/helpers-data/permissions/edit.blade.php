@component('admin.layouts.content', ['title' => 'ویرایش دسترسی', 'breadcrumbs' => [
    ['label' => 'اطلاعات اولیه', 'url' => route('helpers-data.index')],
    ['label' => 'دسترسی‌ها', 'url' => route('permissions.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 mb-3 bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200">
            <div class="flex items-center gap-2">
                <div class="bg-orange-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش دسترسی</h1>
                    <p class="text-xs text-gray-500">{{ $permission->label ?? $permission->name }}</p>
                </div>
            </div>
            <a href="{{ route('permissions.index') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>بازگشت</span>
            </a>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-lg shadow-sm mb-3">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-sm mb-1">خطاهای زیر رخ داده است:</p>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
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
                    <span>فرم ویرایش دسترسی</span>
                </h2>
            </div>

            <form action="{{ route('permissions.update', $permission->id) }}" method="POST" class="p-3 sm:p-4">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    
                    <!-- اطلاعات اصلی -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            اطلاعات اصلی
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    نام دسترسی <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="مثال: users-view" 
                                       value="{{ old('name', $permission->name) }}" required>
                            </div>

                            <div>
                                <label for="label" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    برچسب (نمایشی)
                                </label>
                                <input type="text" name="label" id="label"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="مثال: مشاهده کاربران"
                                       value="{{ old('label', $permission->label) }}">
                            </div>

                            <div>
                                <label for="parent_id" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    والد
                                </label>
                                <select name="parent_id" id="parent_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm">
                                    <option value="">ندارد</option>
                                    @foreach($permissions as $perm)
                                        <option value="{{ $perm->id }}" @if(old('parent_id', $permission->parent_id) == $perm->id) selected @endif>
                                            {{ $perm->label ?? $perm->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="url" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    آدرس (URL)
                                </label>
                                <input type="text" name="url" id="url"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm"
                                       placeholder="/users یا آدرس کامل"
                                       value="{{ old('url', $permission->url) }}">
                            </div>
                        </div>
                    </div>

                    <!-- ظاهر و نمایش -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                            </svg>
                            ظاهر و نمایش
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="iconSelect" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    آیکون (Feather Icon)
                                </label>
                                <select id="iconSelect" name="icon" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors text-sm">
                                    <option value="">بدون آیکون</option>
                                    <option value="home" data-icon="home" {{ old('icon', $permission->icon ?? '') == 'home' ? 'selected' : '' }}>خانه</option>
                                    <option value="users" data-icon="users" {{ old('icon', $permission->icon ?? '') == 'users' ? 'selected' : '' }}>کاربران</option>
                                    <option value="settings" data-icon="settings" {{ old('icon', $permission->icon ?? '') == 'settings' ? 'selected' : '' }}>تنظیمات</option>
                                    <option value="file" data-icon="file" {{ old('icon', $permission->icon ?? '') == 'file' ? 'selected' : '' }}>فایل</option>
                                    <option value="bar-chart-2" data-icon="bar-chart-2" {{ old('icon', $permission->icon ?? '') == 'bar-chart-2' ? 'selected' : '' }}>نمودار</option>
                                    <option value="calendar" data-icon="calendar" {{ old('icon', $permission->icon ?? '') == 'calendar' ? 'selected' : '' }}>تقویم</option>
                                    <option value="shopping-cart" data-icon="shopping-cart" {{ old('icon', $permission->icon ?? '') == 'shopping-cart' ? 'selected' : '' }}>سبد خرید</option>
                                    <option value="activity" data-icon="activity" {{ old('icon', $permission->icon ?? '') == 'activity' ? 'selected' : '' }}>فعالیت</option>
                                    <option value="airplay" data-icon="airplay" {{ old('icon', $permission->icon ?? '') == 'airplay' ? 'selected' : '' }}>ایرپلی</option>
                                    <option value="alert-circle" data-icon="alert-circle" {{ old('icon', $permission->icon ?? '') == 'alert-circle' ? 'selected' : '' }}>هشدار دایره</option>
                                    <option value="anchor" data-icon="anchor" {{ old('icon', $permission->icon ?? '') == 'anchor' ? 'selected' : '' }}>لنگر</option>
                                    <option value="archive" data-icon="archive" {{ old('icon', $permission->icon ?? '') == 'archive' ? 'selected' : '' }}>آرشیو</option>
                                    <option value="bell" data-icon="bell" {{ old('icon', $permission->icon ?? '') == 'bell' ? 'selected' : '' }}>زنگ</option>
                                    <option value="book" data-icon="book" {{ old('icon', $permission->icon ?? '') == 'book' ? 'selected' : '' }}>کتاب</option>
                                    <option value="camera" data-icon="camera" {{ old('icon', $permission->icon ?? '') == 'camera' ? 'selected' : '' }}>دوربین</option>
                                    <option value="cast" data-icon="cast" {{ old('icon', $permission->icon ?? '') == 'cast' ? 'selected' : '' }}>کست</option>
                                    <option value="cloud" data-icon="cloud" {{ old('icon', $permission->icon ?? '') == 'cloud' ? 'selected' : '' }}>ابر</option>
                                    <option value="credit-card" data-icon="credit-card" {{ old('icon', $permission->icon ?? '') == 'credit-card' ? 'selected' : '' }}>کارت اعتباری</option>
                                    <option value="cpu" data-icon="cpu" {{ old('icon', $permission->icon ?? '') == 'cpu' ? 'selected' : '' }}>CPU</option>
                                    <option value="database" data-icon="database" {{ old('icon', $permission->icon ?? '') == 'database' ? 'selected' : '' }}>پایگاه داده</option>
                                    <option value="download" data-icon="download" {{ old('icon', $permission->icon ?? '') == 'download' ? 'selected' : '' }}>دانلود</option>
                                    <option value="edit" data-icon="edit" {{ old('icon', $permission->icon ?? '') == 'edit' ? 'selected' : '' }}>ویرایش</option>
                                    <option value="globe" data-icon="globe" {{ old('icon', $permission->icon ?? '') == 'globe' ? 'selected' : '' }}>جهان</option>
                                    <option value="lock" data-icon="lock" {{ old('icon', $permission->icon ?? '') == 'lock' ? 'selected' : '' }}>قفل</option>
                                    <option value="mail" data-icon="mail" {{ old('icon', $permission->icon ?? '') == 'mail' ? 'selected' : '' }}>ایمیل</option>
                                    <option value="map" data-icon="map" {{ old('icon', $permission->icon ?? '') == 'map' ? 'selected' : '' }}>نقشه</option>
                                    <option value="mic" data-icon="mic" {{ old('icon', $permission->icon ?? '') == 'mic' ? 'selected' : '' }}>میکروفون</option>
                                    <option value="star" data-icon="star" {{ old('icon', $permission->icon ?? '') == 'star' ? 'selected' : '' }}>ستاره</option>
                                    <option value="tool" data-icon="tool" {{ old('icon', $permission->icon ?? '') == 'tool' ? 'selected' : '' }}>ابزار</option>
                                    <option value="upload" data-icon="upload" {{ old('icon', $permission->icon ?? '') == 'upload' ? 'selected' : '' }}>آپلود</option>
                                    <option value="truck" data-icon="truck" {{ old('icon', $permission->icon ?? '') == 'truck' ? 'selected' : '' }}>کامیون</option>
                                    <option value="phone" data-icon="phone" {{ old('icon', $permission->icon ?? '') == 'phone' ? 'selected' : '' }}>تلفن</option>
                                    <option value="rss" data-icon="rss" {{ old('icon', $permission->icon ?? '') == 'rss' ? 'selected' : '' }}>خوراک</option>
                                    <option value="send" data-icon="send" {{ old('icon', $permission->icon ?? '') == 'send' ? 'selected' : '' }}>ارسال</option>
                                    <option value="slack" data-icon="slack" {{ old('icon', $permission->icon ?? '') == 'slack' ? 'selected' : '' }}>اسلک</option>
                                    <option value="speaker" data-icon="speaker" {{ old('icon', $permission->icon ?? '') == 'speaker' ? 'selected' : '' }}>اسپیکر</option>
                                    <option value="sun" data-icon="sun" {{ old('icon', $permission->icon ?? '') == 'sun' ? 'selected' : '' }}>خورشید</option>
                                    <option value="tag" data-icon="tag" {{ old('icon', $permission->icon ?? '') == 'tag' ? 'selected' : '' }}>برچسب</option>
                                    <option value="video" data-icon="video" {{ old('icon', $permission->icon ?? '') == 'video' ? 'selected' : '' }}>ویدئو</option>
                                    <option value="wifi" data-icon="wifi" {{ old('icon', $permission->icon ?? '') == 'wifi' ? 'selected' : '' }}>وای‌فای</option>
                                    <option value="battery" data-icon="battery" {{ old('icon', $permission->icon ?? '') == 'battery' ? 'selected' : '' }}>باتری</option>
                                    <option value="code" data-icon="code" {{ old('icon', $permission->icon ?? '') == 'code' ? 'selected' : '' }}>کد</option>
                                    <option value="download-cloud" data-icon="download-cloud" {{ old('icon', $permission->icon ?? '') == 'download-cloud' ? 'selected' : '' }}>دانلود ابر</option>
                                    <option value="edit-2" data-icon="edit-2" {{ old('icon', $permission->icon ?? '') == 'edit-2' ? 'selected' : '' }}>ویرایش ۲</option>
                                    <option value="flag" data-icon="flag" {{ old('icon', $permission->icon ?? '') == 'flag' ? 'selected' : '' }}>پرچم</option>
                                    <option value="grid" data-icon="grid" {{ old('icon', $permission->icon ?? '') == 'grid' ? 'selected' : '' }}>شبکه</option>
                                    <option value="headphones" data-icon="headphones" {{ old('icon', $permission->icon ?? '') == 'headphones' ? 'selected' : '' }}>هدفون</option>
                                    <option value="package" data-icon="package" {{ old('icon', $permission->icon ?? '') == 'package' ? 'selected' : '' }}>بسته</option>
                                    <option value="printer" data-icon="printer" {{ old('icon', $permission->icon ?? '') == 'printer' ? 'selected' : '' }}>چاپگر</option>
                                    <option value="shield" data-icon="shield" {{ old('icon', $permission->icon ?? '') == 'shield' ? 'selected' : '' }}>سپر</option>
                                </select>
                            </div>

                            <div>
                                <label for="color" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                    رنگ
                                </label>
                                <div class="flex gap-2">
                                    <input type="color" id="color" name="color" 
                                           class="h-10 w-20 border border-gray-300 rounded-lg cursor-pointer" 
                                           value="{{ old('color', $permission->color ?? '#ffffff') }}" title="انتخاب رنگ">
                                    <input type="text" id="color_text" 
                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm" 
                                           value="{{ old('color', $permission->color ?? '#ffffff') }}" placeholder="کد رنگ" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="order-1 sm:order-1 inline-flex items-center justify-center gap-1.5 px-5 sm:px-6 py-2 sm:py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition-colors duration-200 font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>ذخیره تغییرات</span>
                    </button>
                    <a href="{{ route('permissions.index') }}" 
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

<script>
$(document).ready(function() {
    function formatIcon(option) {
        if (!option.id) return option.text;

        let iconName = $(option.element).data('icon');
        if (!iconName) return option.text;

        return `<span style="display:flex;align-items:center;">
                    <i data-feather="${iconName}" style="margin-right:8px;"></i>
                    ${option.text}
                </span>`;
    }

    $('#iconSelect').select2({
        templateResult: formatIcon,
        templateSelection: formatIcon,
        escapeMarkup: function(markup) { return markup; }
    });

    $('#iconSelect').on('select2:open select2:select', function () {
        feather.replace();
    });

    feather.replace();
});

const colorPicker = document.getElementById('color');
const colorText = document.getElementById('color_text');

colorPicker.addEventListener('input', () => {
    colorText.value = colorPicker.value;
});
</script>

@endcomponent
