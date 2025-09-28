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
                <h3 class="card-title">{{ isset($dailyPersonnel) ? 'ویرایش پرسنل' : 'ایجاد پرسنل' }}</h3>
            </div>

            <form name="theForm" class="form-horizontal"
                  action="{{ isset($dailyPersonnel) ? route('daily-personnels.update', $dailyPersonnel) : route('daily-personnels.store') }}"
                  method="POST">
                @csrf
                @if(isset($dailyPersonnel)) @method('PUT') @endif

                <div class="card-body">

                @php
                    use Morilog\Jalali\Jalalian;

                    $todayReport = $dailyReports
                        ->where('report_date', now()->toDateString())
                        ->first();

                    $jalaliDate = $todayReport
                        ? Jalalian::fromCarbon(\Carbon\Carbon::parse($todayReport->report_date))->format('Y/m/d')
                        : '';
                    $dayOfWeek = $todayReport->day_of_week ?? '';
                @endphp

                <div class="form-group mb-3">
                    <label class="control-label">گزارش روزانه</label>

                    {{-- Show Jalali date + weekday (read-only) --}}
                    <input type="text" class="form-control" 
                        value="{{ $jalaliDate }} - {{ $dayOfWeek }}" readonly>

                    {{-- Hidden input for submitting the ID --}}
                    <input type="hidden" name="daily_report_id" 
                        value="{{ $todayReport->id ?? '' }}">
                </div>


                    <div class="form-group mb-3">
                        <label for="position" class="control-label">سمت</label>
                        <input type="text" name="position" class="form-control"
                               value="{{ old('position', $dailyPersonnel->position ?? '') }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="count_present" class="control-label">تعداد حاضر</label>
                        <input type="number" name="count_present" class="form-control"
                               value="{{ old('count_present', $dailyPersonnel->count_present ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="count_absent" class="control-label">تعداد غایب</label>
                        <input type="number" name="count_absent" class="form-control"
                               value="{{ old('count_absent', $dailyPersonnel->count_absent ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="count_mission_leave" class="control-label">تعداد مرخصی ماموریت</label>
                        <input type="number" name="count_mission_leave" class="form-control"
                               value="{{ old('count_mission_leave', $dailyPersonnel->count_mission_leave ?? 0) }}" required>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ isset($dailyPersonnel) ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily-personnels.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
