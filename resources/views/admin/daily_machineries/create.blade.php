@component('admin.layouts.content')

<div class="row" dir="rtl">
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
        <div class="card">
            <div class="card-header">
                <h3>{{ isset($dailyMachinery) ? 'ویرایش ماشین‌آلات' : 'افزودن ماشین‌آلات' }}</h3>
            </div>

            <form method="POST" 
                action="{{ isset($dailyMachinery) ? route('daily-machineries.update', $dailyMachinery) : route('daily-machineries.store') }}">
                @csrf
                @if(isset($dailyMachinery)) @method('PUT') @endif

                <div class="card-body">
                    <div class="form-group mb-3">
                        <label>گزارش روزانه</label>
                        <select name="daily_report_id" class="form-control" required>
                            @foreach($dailyReports as $report)
                                <option value="{{ $report->id }}"
                                    {{ old('daily_report_id', isset($dailyMachinery) ? $dailyMachinery->daily_report_id : $selectedReport ?? '') == $report->id ? 'selected' : '' }}>
                                    {{ $report->report_date }} - {{ $report->day_of_week }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label>نام ماشین</label>
                        <input type="text" name="machine_name" class="form-control"
                            value="{{ old('machine_name', $dailyMachinery->machine_name ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>واحد</label>
                        <input type="text" name="unit" class="form-control"
                            value="{{ old('unit', $dailyMachinery->unit ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>تعداد</label>
                        <input type="number" name="count" class="form-control"
                            value="{{ old('count', $dailyMachinery->count ?? 0) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="active" class="form-label">فعال</label>
                        <input type="number" class="form-control @error('active') is-invalid @enderror"
                            id="active" name="active" value="{{ old('active', 0) }}" min="0">
                        @error('active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="inactive" class="form-label">غیرفعال</label>
                        <input type="number" class="form-control @error('inactive') is-invalid @enderror"
                            id="inactive" name="inactive" value="{{ old('inactive', 0) }}" min="0">
                        @error('inactive')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
            </div>

                    <div class="form-group mb-3">
                        <label>موقعیت</label>
                        <input type="text" name="location" class="form-control"
                            value="{{ old('location', $dailyMachinery->location ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>مالک</label>
                        <input type="text" name="owner" class="form-control"
                            value="{{ old('owner', $dailyMachinery->owner ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>یادداشت</label>
                        <textarea name="notes" class="form-control">{{ old('notes', $dailyMachinery->notes ?? '') }}</textarea>
                    </div>


                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">
                        {{ isset($dailyMachinery) ? 'بروزرسانی' : 'ثبت' }}
                    </button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
