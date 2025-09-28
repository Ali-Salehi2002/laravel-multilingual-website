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
                <h3 class="card-title">
                    {{ isset($dailyConcreteSale) ? 'ویرایش فروش بتن' : 'افزودن فروش بتن' }}
                </h3>
            </div>

            <form class="form-horizontal"
                  action="{{ isset($dailyConcreteSale) ? route('daily-concrete-sales.update', $dailyConcreteSale) : route('daily-concrete-sales.store') }}"
                  method="POST">
                @csrf
                @if(isset($dailyConcreteSale)) @method('PUT') @endif

                <div class="card-body">

                    <div class="form-group mb-3">
                        <label for="daily_report_id" class="control-label">گزارش روزانه</label>
                        <select name="daily_report_id" class="form-control" required>
                            @foreach($dailyReports as $report)
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', isset($dailyConcreteSale) ? $dailyConcreteSale->daily_report_id : $selectedReport ?? '') == $report->id ? 'selected' : '' }}>
                                    {{ $report->report_date }} - {{ $report->day_of_week }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="customer_name" class="control-label">نام مشتری</label>
                        <input type="text" name="customer_name" class="form-control"
                               value="{{ old('customer_name', $dailyConcreteSale->customer_name ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="prev_day_plan" class="control-label">برنامه روز قبل</label>
                        <input type="number" step="0.01" name="prev_day_plan" class="form-control"
                               value="{{ old('prev_day_plan', $dailyConcreteSale->prev_day_plan ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="prev_day_sales" class="control-label">فروش روز قبل</label>
                        <input type="number" step="0.01" name="prev_day_sales" class="form-control"
                               value="{{ old('prev_day_sales', $dailyConcreteSale->prev_day_sales ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="deduction" class="control-label">کسورات</label>
                        <input type="number" step="0.01" name="deduction" class="form-control"
                               value="{{ old('deduction', $dailyConcreteSale->deduction ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="today_plan" class="control-label">برنامه امروز</label>
                        <input type="number" step="0.01" name="today_plan" class="form-control"
                               value="{{ old('today_plan', $dailyConcreteSale->today_plan ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description" class="control-label">توضیحات</label>
                        <textarea name="description" class="form-control">{{ old('description', $dailyConcreteSale->description ?? '') }}</textarea>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">
                        {{ isset($dailyConcreteSale) ? 'بروزرسانی' : 'ثبت' }}
                    </button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
