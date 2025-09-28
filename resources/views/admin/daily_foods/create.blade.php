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
                <h3 class="card-title">{{ isset($dailyFood) ? 'ویرایش غذا' : 'افزودن غذا' }}</h3>
            </div>

            <form name="theForm" class="form-horizontal"
                  action="{{ isset($dailyFood) ? route('daily-foods.update', $dailyFood) : route('daily-foods.store') }}"
                  method="POST">
                @csrf
                @if(isset($dailyFood)) @method('PUT') @endif

                <div class="card-body">

                    <div class="form-group mb-3">
                        <label for="daily_report_id" class="control-label">گزارش روزانه</label>
                        <select name="daily_report_id" class="form-control" required>
                            @foreach($dailyReports as $report)
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', isset($dailyFood) ? $dailyFood->daily_report_id : $selectedReport ?? '') == $report->id ? 'selected' : '' }}>
                                    {{ $report->report_date }} - {{ $report->day_of_week }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="meal_type" class="control-label">نوع وعده</label>
                        <select name="meal_type" class="form-control" required>
                            @foreach(['صبحانه','ناهار','شام'] as $meal)
                                <option value="{{ $meal }}"
                                    {{ old('meal_type', $dailyFood->meal_type ?? '') == $meal ? 'selected' : '' }}>
                                    {{ $meal }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="menu_description" class="control-label">شرح منو</label>
                        <textarea name="menu_description" class="form-control" required>{{ old('menu_description', $dailyFood->menu_description ?? '') }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="portions_count" class="control-label">تعداد وعده</label>
                        <input type="number" name="portions_count" class="form-control" 
                               value="{{ old('portions_count', $dailyFood->portions_count ?? 0) }}" required>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ isset($dailyFood) ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
