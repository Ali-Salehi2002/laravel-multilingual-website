@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-12">
        @if ($errors->any())
            <div class="alert alert-danger rounded mb-4 text-end">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-12">
        <div class="card shadow-sm rounded-4">
            <div class="card-header text-center bg-primary  py-3">
                <h3 class="mb-0 text-white">ثبت چک‌لیست بازرسی جدید</h3>
            </div>

            <form action="{{ route('truck-mixer-inspections.store') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="row g-3">
                        <!-- Machinery -->
                        <div class="col-md-6">
                            <label for="machinery_id" class="form-label fw-bold text-end d-block">ماشین مورد بازرسی</label>
                            <select name="machinery_id" id="machinery_id" class="form-select text-end" required>
                                <option value="">انتخاب کنید...</option>
                                @foreach($machineries as $machinery)
                                    <option value="{{ $machinery->id }}" {{ old('machinery_id') == $machinery->id ? 'selected' : '' }}>
                                        {{ $machinery->name ?? ('ماشین #' . $machinery->id) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jalali Date -->
                        <div class="col-md-6">
                            <label for="inspection_date" class="form-label fw-bold text-end d-block">تاریخ بازرسی</label>
                            <input data-jdp
                                   data-jdp-max-date="today"
                                   name="inspection_date"
                                   id="inspection_date"
                                   class="form-control text-end"
                                   value="{{ old('inspection_date') }}"
                                   required>
                        </div>
                    </div>

                    <!-- Checklist items -->
                    <div class="mt-4">
                        <h5 class="fw-bold text-primary mb-3 text-end">موارد بررسی</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th class="text-end">عنوان مورد</th>
                                        <th>تایید</th>
                                        <th class="text-end">توضیحات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>{{ $item->item_number }}</td>
                                            <td class="text-end">{{ $item->item_title }}</td>
                                            <td>
                                                <label class="w-100 h-100 d-flex justify-content-center align-items-center mb-0" style="cursor:pointer">
                                                    <input type="hidden" name="items[{{ $item->id }}][is_checked]" value="0">
                                                    <input type="checkbox" name="items[{{ $item->id }}][is_checked]" value="1"
                                                           class="form-check-input">
                                                </label>
                                            </td>
                                            <td>
                                                <textarea name="items[{{ $item->id }}][description]" class="form-control form-control-sm text-end" rows="1" placeholder="توضیحات (اختیاری)">{{ old('items.' . $item->id . '.description') }}</textarea>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-start gap-2">
                    <a href="{{ route('truck-mixer-inspections.index') }}" class="btn btn-secondary px-4">بازگشت</a>
                    <button type="submit" class="btn btn-success px-4">ثبت بازرسی</button>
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
