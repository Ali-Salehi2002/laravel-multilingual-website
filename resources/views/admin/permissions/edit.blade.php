@component('admin.layouts.content' , ['title' => 'ویرایش دسترسی'])
<div class="container" dir="rtl">
    <h3>ویرایش دسترسی</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">نام دسترسی</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">برچسب (اختیاری)</label>
            <input type="text" name="label" class="form-control" value="{{ old('label', $permission->label) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">والد (اختیاری)</label>
            <select name="parent_id" class="form-control">
                <option value="">ندارد</option>
                @foreach($permissions as $perm)
                    <option value="{{ $perm->id }}" @if(old('parent_id', $permission->parent_id) == $perm->id) selected @endif>
                        {{ $perm->label ?? $perm->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>آدرس (اختیاری)</label>
            <input type="text" name="url" class="form-control" value="{{ old('url', $permission->url) }}">
        </div>

        <div class="mb-3">
        <label>آیکون (Feather Icon)</label>
        <select id="iconSelect" name="icon" style="width: 100%;">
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

        <div class="mb-3">
            <label for="color" class="form-label">رنگ (اختیاری)</label>
            <div class="input-group">
                <input type="color" id="color" name="color" class="form-control form-control-color" value="{{ old('color', $permission->color ?? '#ffffff') }}" title="انتخاب رنگ">
                <input type="text" id="color_text" class="form-control" value="{{ old('color', $permission->color ?? '#ffffff') }}" placeholder="کد رنگ" readonly>
            </div>
        </div>

        <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
<script>
$(document).ready(function() {
    function formatIcon(option) {
        if (!option.id) return option.text; // placeholder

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

    // Feather icons need to be rendered when Select2 opens or changes
    $('#iconSelect').on('select2:open select2:select', function () {
        feather.replace();
    });

    feather.replace();
});
</script>
<script>
    const colorPicker = document.getElementById('color');
    const colorText = document.getElementById('color_text');

    colorPicker.addEventListener('input', () => {
        colorText.value = colorPicker.value;
    });
</script>

@endcomponent
