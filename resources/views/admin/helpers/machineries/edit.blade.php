@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])
<div class="container py-4" dir="rtl">
    <h4 class="mb-4">ویرایش ماشین آلات و تجهیزات</h4>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('machineries.update', $machinery->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3 text-end">
                    <label class="form-label">نوع وسیله</label>
                    <select name="type" class="form-control select2" required>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ old('type', $machinery->type ?? '') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 text-end">
                    <label class="form-label">نام</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $machinery->name) }}" required>
                </div>
                <div class="mb-3 text-end">
                    <label class="form-label">پلاک</label>
                    <input type="text" name="plate" class="form-control" value="{{ old('plate', $machinery->plate) }}">
                </div>

                <div class="mb-3 text-end form-check">
                    <!-- Hidden input ensures 0 is sent if checkbox is unchecked -->
                    <input type="hidden" name="active" value="0">
                    
                    <input type="checkbox" name="active" class="form-check-input" value="1" {{ old('active', $machinery->active) ? 'checked' : '' }}>
                    <label class="form-check-label">فعال</label>
                </div>



                <button class="btn btn-success">به‌روزرسانی</button>
                <a href="{{ route('machineries.index') }}" class="btn btn-secondary">بازگشت</a>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            tags: true,
            placeholder: "انتخاب یا افزودن نوع وسیله",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endcomponent
