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
                <h3 class="card-title">{{ isset($dailyInventory) ? 'ویرایش موجودی' : 'افزودن موجودی' }}</h3>
            </div>

            <form class="form-horizontal"
                  action="{{ isset($dailyInventory) ? route('daily-inventories.update', $dailyInventory) : route('daily-inventories.store') }}"
                  method="POST">
                @csrf
                @if(isset($dailyInventory)) @method('PUT') @endif

                <div class="card-body">

                    <div class="form-group mb-3">
                        <label for="daily_report_id" class="control-label">گزارش روزانه</label>
                        <select name="daily_report_id" class="form-control" required>
                            @foreach($dailyReports as $report)
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', isset($dailyInventory) ? $dailyInventory->daily_report_id : $selectedReport ?? '') == $report->id ? 'selected' : '' }}>
                                    {{ $report->report_date }} - {{ $report->day_of_week }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="item_name" class="control-label"> شرح کالا </label>
                        <input type="text" name="item_name" class="form-control"
                               value="{{ old('item_name', $dailyInventory->item_name ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="unit" class="control-label">واحد</label>
                        <input type="text" name="unit" class="form-control"
                               value="{{ old('unit', $dailyInventory->unit ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="nakhl_taqi_qty" class="control-label">نخل تقی</label>
                        <input type="number" name="nakhl_taqi_qty" class="form-control"
                               value="{{ old('nakhl_taqi_qty', $dailyInventory->nakhl_taqi_qty ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="shirino_1_qty" class="control-label">شیرینو 1</label>
                        <input type="number" name="shirino_1_qty" class="form-control"
                               value="{{ old('shirino_1_qty', $dailyInventory->shirino_1_qty ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="shirino_1_5_qty" class="control-label">شیرینو 1.5</label>
                        <input type="number" name="shirino_1_5_qty" class="form-control"
                               value="{{ old('shirino_1_5_qty', $dailyInventory->shirino_1_5_qty ?? 0) }}" required>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ isset($dailyInventory) ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
