@component('admin.layouts.content')
<div class="container" dir="rtl">
    <h1 class="mb-4">{{ isset($dailyMachineryBreakdown) ? 'ویرایش خرابی ماشین' : 'افزودن خرابی ماشین' }}</h1>

    <form action="{{ isset($dailyMachineryBreakdown) ? route('daily-machinery-breakdowns.update', $dailyMachineryBreakdown) : route('daily-machinery-breakdowns.store') }}" method="POST">
        @csrf
        @if(isset($dailyMachineryBreakdown))
            @method('PUT')
        @endif

          <div class="form-group mb-3">
            <label for="daily_report_id" class="control-label">گزارش روزانه</label>
            <select name="daily_report_id" class="form-control" required>
                @foreach($dailyReports as $report)
                    <option value="{{ $report->id }}"
                        {{ old('daily_report_id', $dailyPersonnel->daily_report_id ?? '') == $report->id ? 'selected' : '' }}>
                        {{ $report->report_date }} - {{ $report->day_of_week }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label class="control-label">نام ماشین</label>
            <input type="text" name="machine_name" class="form-control" 
                   value="{{ old('machine_name', $dailyMachineryBreakdown->machine_name ?? '') }}" required>
        </div>

        <div class="form-group mb-3">
            <label class="control-label">شماره پلاک</label>
            <input type="text" name="plate_number" class="form-control" 
                   value="{{ old('plate_number', $dailyMachineryBreakdown->plate_number ?? '') }}" required>
        </div>

        <div class="form-group mb-3">
            <label class="control-label">راننده</label>
            <input type="text" name="driver" class="form-control" 
                   value="{{ old('driver', $dailyMachineryBreakdown->driver ?? '') }}" required>
        </div>

        <div class="form-group mb-3">
            <label class="control-label">علت خرابی</label>
            <textarea name="breakdown_reason" class="form-control" required>{{ old('breakdown_reason', $dailyMachineryBreakdown->breakdown_reason ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">ذخیره</button>
        <a href="{{ route('daily-reports.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
@endcomponent
