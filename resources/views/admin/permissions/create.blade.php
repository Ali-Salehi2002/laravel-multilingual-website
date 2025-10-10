@component('admin.layouts.content' , ['title' => 'دسترسی ها'])

<div class="container" dir="rtl">
    <h3>افزودن دسترسی جدید</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>نام دسترسی</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>برچسب (اختیاری)</label>
            <input type="text" name="label" class="form-control">
        </div>
 
        <div class="mb-3">
            <label>والد (اختیاری)</label>
            <select name="parent_id" class="form-control">
                <option value="">ندارد</option>
                @foreach($permissions as $perm)
                    <option value="{{ $perm->id }}">{{ $perm->label ?? $perm->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>آدرس (اختیاری)</label>
            <input type="text" name="url" class="form-control" placeholder="/users or full URL">
        </div>

        <div class="mb-3">
                <label>آیکون (Feather Icon)</label>
                <label>آیکون (Feather Icon)</label>
                <select id="iconSelect" name="icon" style="width: 100%;">
                    <option value="">بدون آیکون</option>
                    <option value="home" data-icon="home">خانه</option>
                    <option value="users" data-icon="users">کاربران</option>
                    <option value="settings" data-icon="settings">تنظیمات</option>
                    <option value="file" data-icon="file">فایل</option>
                    <option value="bar-chart-2" data-icon="bar-chart-2">نمودار</option>
                    <option value="calendar" data-icon="calendar">تقویم</option>
                    <option value="shopping-cart" data-icon="shopping-cart">سبد خرید</option>
                    <option value="activity" data-icon="activity">فعالیت</option>
                    <option value="airplay" data-icon="airplay">ایرپلی</option>
                    <option value="alert-circle" data-icon="alert-circle">هشدار دایره</option>
                    <option value="anchor" data-icon="anchor">لنگر</option>
                    <option value="archive" data-icon="archive">آرشیو</option>
                    <option value="bell" data-icon="bell">زنگ</option>
                    <option value="book" data-icon="book">کتاب</option>
                    <option value="camera" data-icon="camera">دوربین</option>
                    <option value="cast" data-icon="cast">کست</option>
                    <option value="cloud" data-icon="cloud">ابر</option>
                    <option value="credit-card" data-icon="credit-card">کارت اعتباری</option>
                    <option value="cpu" data-icon="cpu">CPU</option>
                    <option value="database" data-icon="database">پایگاه داده</option>
                    <option value="download" data-icon="download">دانلود</option>
                    <option value="edit" data-icon="edit">ویرایش</option>
                    <option value="globe" data-icon="globe">جهان</option>
                    <option value="lock" data-icon="lock">قفل</option>
                    <option value="mail" data-icon="mail">ایمیل</option>
                    <option value="map" data-icon="map">نقشه</option>
                    <option value="mic" data-icon="mic">میکروفون</option>
                    <option value="star" data-icon="star">ستاره</option>
                    <option value="tool" data-icon="tool">ابزار</option>
                    <option value="upload" data-icon="upload">آپلود</option>
                    <!-- New icons -->
                    <option value="truck" data-icon="truck">کامیون</option>
                    <option value="phone" data-icon="phone">تلفن</option>
                    <option value="rss" data-icon="rss">خوراک</option>
                    <option value="send" data-icon="send">ارسال</option>
                    <option value="slack" data-icon="slack">اسلک</option>
                    <option value="speaker" data-icon="speaker">اسپیکر</option>
                    <option value="sun" data-icon="sun">خورشید</option>
                    <option value="tag" data-icon="tag">برچسب</option>
                    <option value="video" data-icon="video">ویدئو</option>
                    <option value="wifi" data-icon="wifi">وای‌فای</option>
                    <option value="battery" data-icon="battery">باتری</option>
                    <option value="code" data-icon="code">کد</option>
                    <option value="download-cloud" data-icon="download-cloud">دانلود ابر</option>
                    <option value="edit-2" data-icon="edit-2">ویرایش ۲</option>
                    <option value="flag" data-icon="flag">پرچم</option>
                    <option value="grid" data-icon="grid">شبکه</option>
                    <option value="headphones" data-icon="headphones">هدفون</option>
                    <option value="package" data-icon="package">بسته</option>
                    <option value="printer" data-icon="printer">چاپگر</option>
                    <option value="shield" data-icon="shield">سپر</option>
                </select>

        </div>

        <div class="mb-3">
            <label for="color" class="form-label">رنگ (اختیاری)</label>
            <div class="input-group">
                <input type="color" id="color" name="color" class="form-control form-control-color" value="#ffffff" title="انتخاب رنگ">
                <input type="text" name="color_text" id="color_text" class="form-control" value="#ffffff" placeholder="کد رنگ" readonly>
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">ثبت</button>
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
