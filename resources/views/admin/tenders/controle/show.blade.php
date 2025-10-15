@component('admin.layouts.content')

<div class="container py-4" dir="rtl">

    <h4 class="mb-4">کنترل مناقصه: {{ $tender->title }}</h4>

    @can('tenders.edit')
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <form action="{{ route('tenders.controle.store', $tender->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">آیا اسناد ارسال شد؟</label>
                    <select name="documents_sent" class="form-select">
                        <option value="1" {{ ($controle?->documents_sent ?? old('documents_sent')) == 1 ? 'selected' : '' }}>✔</option>
                        <option value="0" {{ ($controle?->documents_sent ?? old('documents_sent')) == 0 ? 'selected' : '' }}>✖</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">توضیح ارسال اسناد</label>
                    <textarea name="documents_explanation" class="form-control" rows="3">{{ $controle?->documents_explanation ?? old('documents_explanation') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">آیا برنده شدیم؟</label>
                    <select name="won" class="form-select">
                        <option value="1" {{ ($controle?->won ?? old('won')) == 1 ? 'selected' : '' }}>✔</option>
                        <option value="0" {{ ($controle?->won ?? old('won')) == 0 ? 'selected' : '' }}>✖</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">توضیح برنده شدن</label>
                    <textarea name="won_explanation" class="form-control" rows="3">{{ $controle?->won_explanation ?? old('won_explanation') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4">
                    ذخیره
                </button>
            </form>
        </div>
    @endcan

</div>
@endcomponent
