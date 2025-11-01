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
                            <select name="machinery_id" id="machinery_id" class="form-control" required>
                                <option value="">انتخاب کنید...</option>
                                @foreach($machineries as $machinery)
                                    <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                        {{ $machinery->name ?? ('ماشین #' . $machinery->id) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jalali Date -->
                        <div class="col-md-6 mb-3">
                            <label for="inspection_date" class="form-label">تاریخ بازرسی</label>
                            <div class="group-sale w-100">
                                <input data-jdp
                                       data-jdp-max-date="today"
                                       name="inspection_date"
                                       id="inspection_date"
                                       required
                                       value="{{ old('inspection_date') }}">
                                <label for="inspection_date">تاریخ بازرسی</label>
                            </div>
                        </div>
                    </div>

                    <!-- Checklist items -->
                    <div class="mt-4">
                        <h5 class="fw-bold text-primary mb-2">موارد بررسی</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>عنوان مورد</th>
                                        <th>تایید</th>
                                        <th>توضیحات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>{{ $item->item_number }}</td>
                                            <td class="text-start">{{ $item->item_title }}</td>
                                            <td>
                                                <input type="hidden" name="items[{{ $item->id }}][is_checked]" value="0">
                                                <input type="checkbox" name="items[{{ $item->id }}][is_checked]" value="1">
                                            </td>
                                            <td>
                                                <textarea name="items[{{ $item->id }}][description]" class="form-control" rows="1" placeholder="توضیحات (اختیاری)">{{ old('items.' . $item->id . '.description') }}</textarea>
                                            </td>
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

<script>
    // Initialize Jalali datepicker
    jalaliDatepicker.startWatch({
        minDate: "attr",
        maxDate: "attr",
    });
</script>

@endcomponent
