@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-lg-12">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 rounded mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="modern-card">
            <div class="modern-card__header text-center">
                <h3 class="modern-card__title">ویرایش مورد چک‌لیست</h3>
            </div>

            <form action="{{ route('inspection-checklist-items.update', $inspectionChecklistItem->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modern-card__body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="item_number" class="form-label">شماره مورد</label>
                            <input type="number" name="item_number" id="item_number" class="form-control" value="{{ old('item_number', $inspectionChecklistItem->item_number) }}">
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="item_title" class="form-label">عنوان مورد</label>
                            <input type="text" name="item_title" id="item_title" class="form-control" value="{{ old('item_title', $inspectionChecklistItem->item_title) }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ $inspectionChecklistItem->is_active ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label">فعال باشد</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card__footer d-flex justify-content-end p-3 border-top">
                    <button type="submit" class="btn btn-success btn-modern px-4">ذخیره تغییرات</button>
                    <a href="{{ route('inspection-checklist-items.index') }}" class="btn btn-secondary btn-modern mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
