@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 mb-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">{{ isset($dailyInputIngredient) ? 'ویرایش مواد اولیه' : 'افزودن مواد اولیه' }}</h3>
            </div>

            <form class="form-horizontal"
                  action="{{ isset($dailyInputIngredient) ? route('daily-input-ingredients.update', $dailyInputIngredient) : route('daily-input-ingredients.store') }}"
                  method="POST">
                @csrf
                @if(isset($dailyInputIngredient)) @method('PUT') @endif

                <div class="card-body">

                    <div class="form-group mb-3">
                        <label for="daily_report_id" class="control-label">گزارش روزانه</label>
                        <select name="daily_report_id" class="form-control" required>
                            @foreach($dailyReports as $report)
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', isset($dailyInputIngredient) ? $dailyInputIngredient->daily_report_id : $selectedReport ?? '') == $report->id ? 'selected' : '' }}>
                                    {{ $report->report_date }} - {{ $report->day_of_week }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="item_name" class="control-label"> شرح کالا </label>
                        <input type="text" name="item_name" class="form-control"
                               value="{{ old('item_name', $dailyInputIngredient->item_name ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="unit" class="control-label">واحد</label>
                        <input type="text" name="unit" class="form-control"
                               value="{{ old('unit', $dailyInputIngredient->unit ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="quantity" class="control-label">تعداد سرویس</label>
                        <input type="number" step="0.01" name="quantity" class="form-control"
                               value="{{ old('quantity', $dailyInputIngredient->quantity ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="nakhl_taqi_qty" class="control-label">نخل تقی</label>
                        <input type="number" step="0.01" name="nakhl_taqi_qty" class="form-control"
                               value="{{ old('nakhl_taqi_qty', $dailyInputIngredient->nakhl_taqi_qty ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="shirino_qty" class="control-label">شیرینو</label>
                        <input type="number" step="0.01" name="shirino_qty" class="form-control"
                               value="{{ old('shirino_qty', $dailyInputIngredient->shirino_qty ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="tanker_usage" class="control-label">استفاده تانکر</label>
                        <input type="number" step="0.01" name="tanker_usage" class="form-control"
                               value="{{ old('tanker_usage', $dailyInputIngredient->tanker_usage ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="transport_percent_company" class="control-label">درصد حمل شرکت</label>
                        <input type="number" step="0.01" name="transport_percent_company" class="form-control"
                               value="{{ old('transport_percent_company', $dailyInputIngredient->transport_percent_company ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="transport_percent_customer" class="control-label">درصد حمل مشتری</label>
                        <input type="number" step="0.01" name="transport_percent_customer" class="form-control"
                               value="{{ old('transport_percent_customer', $dailyInputIngredient->transport_percent_customer ?? 0) }}" required>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ isset($dailyInputIngredient) ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
