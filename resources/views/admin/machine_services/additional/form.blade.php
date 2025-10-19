@component('admin.layouts.content', ['title' => 'اطلاعات تکمیلی ماشین آلات'])

<div class="container py-4">

    <h4>{{ $machinery->name }}</h4>

    <form action="{{ route('additional-info.save', $machinery->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">سیستم</label>
            <input type="text" name="system" class="form-control" value="{{ old('system', $additionalInfo->system) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">مدل</label>
            <input type="text" name="model" class="form-control" value="{{ old('model', $additionalInfo->model) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">ظرفیت</label>
            <input type="text" name="capacity" class="form-control" value="{{ old('capacity', $additionalInfo->capacity) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">نوع سوخت</label>
            <input type="text" name="fuel_type" class="form-control" value="{{ old('fuel_type', $additionalInfo->fuel_type) }}">
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $additionalInfo->exists ? 'بروزرسانی' : 'ذخیره' }}
        </button>
    </form>

</div>
@endcomponent
