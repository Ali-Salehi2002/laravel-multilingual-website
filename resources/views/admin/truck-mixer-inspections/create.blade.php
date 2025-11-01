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
                <h3 class="modern-card__title">ثبت چک‌لیست بازرسی جدید</h3>
            </div>

            <form action="{{ route('truck-mixer-inspections.store') }}" method="POST">
                @csrf

                <div class="modern-card__body p-4">
                    <div class="row">
                        <!-- Machinery -->
                        <div class="col-md-6 mb-3">
                            <label for="machinery_id" class="form-label">ماشین مورد بازرسی</label>
                            <select name="machinery_id" id="machinery_id" class="form-control">
                                <option value="">انتخاب کنید...</option>
                                @foreach($machineries as $machinery)
                                    <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                        {{ $machinery->name ?? ('ماشین #' . $machinery->id) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Inspection Date -->
                        <div class="col-md-6 mb-3">
                            <label for="inspection_date" class="form-label">تاریخ بازرسی</label>
                            <input type="date" name="inspection_date" id="inspection_date" class="form-control"
                                   value="{{ old('inspection_date', now()->toDateString()) }}">
                        </div>
                    </div>

                    <!-- Optional: Preview of active checklist items -->
                    <div class="mt-4">
                        <h5 class="fw-bold text-primary mb-2">موارد بررسی فعال</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>عنوان مورد</th>
                                        <th>وضعیت</th>
                                        <th>توضیحات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>{{ $item->item_number }}</td>
                                            <td class="text-start">{{ $item->item_title }}</td>
                                            <td>
                                                <input type="checkbox" disabled>
                                            </td>
                                            <td class="text-muted">—</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="modern-card__footer d-flex justify-content-end p-3 border-top">
                    <button type="submit" class="btn btn-success btn-modern px-4">ثبت بازرسی</button>
                    <a href="{{ route('truck-mixer-inspections.index') }}" class="btn btn-secondary btn-modern mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
