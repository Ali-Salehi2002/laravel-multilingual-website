@component('admin.layouts.content')

@slot('script')
<script>
    var userSubmitted=false;
    $('form').submit(function() {
        userSubmitted = true;
    });
    window.onbeforeunload = function() {
        if(!userSubmitted){
            return "تغییرات شما ممکن است ذخیره نشود.";
        }
    };
</script>
@endslot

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
                <h3 class="card-title">{{ isset($dailyReport) ? 'ویرایش گزارش روزانه' : 'ایجاد گزارش روزانه' }}</h3>
            </div>

            <form name="theForm" class="form-horizontal" 
                  action="{{ isset($dailyReport) ? route('daily-reports.update', $dailyReport) : route('daily-reports.store') }}" 
                  method="POST">
                @csrf
                @if(isset($dailyReport)) @method('PUT') @endif

                <div class="card-body">

                    @php
                        use Morilog\Jalali\Jalalian;

                        $today = isset($dailyReport)
                            ? Jalalian::fromCarbon(\Carbon\Carbon::parse($dailyReport->report_date))->format('Y/m/d')
                            : Jalalian::now()->format('Y/m/d');
                    @endphp

                    <div class="form-group mb-3">
                        <label for="report_date" class="control-label">تاریخ گزارش</label>
                        <input type="text" name="report_date" class="form-control" 
                            value="{{ old('report_date', $today) }}" readonly>
                    </div>

                    @php
                        $today = $dailyReport->report_date ?? now()->format('Y-m-d');

                        // Persian day names
                        $days = ['Sunday'=>'یکشنبه','Monday'=>'دوشنبه','Tuesday'=>'سه‌شنبه','Wednesday'=>'چهارشنبه','Thursday'=>'پنجشنبه','Friday'=>'جمعه','Saturday'=>'شنبه'];
                        $dayOfWeek = $dailyReport->day_of_week ?? $days[now()->format('l')];
                    @endphp

                    <div class="form-group mb-3">
                        <label for="day_of_week" class="control-label">روز هفته</label>
                        <input type="text" name="day_of_week" class="form-control" 
                            value="{{ old('day_of_week', $dayOfWeek) }}" required readonly>
                    </div>


                    <div class="form-group mb-3">
                        <label for="worksite_status" class="control-label">وضعیت کارگاه</label>
                        <select name="worksite_status" class="form-control" required>
                            <option value="فعال" {{ old('worksite_status', $dailyReport->worksite_status ?? '') == 'فعال' ? 'selected' : '' }}>فعال</option>
                            <option value="غیر فعال" {{ old('worksite_status', $dailyReport->worksite_status ?? '') == 'غیر فعال' ? 'selected' : '' }}>غیر فعال</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="working_hours" class="control-label">ساعات کاری</label>
                        <input type="number" step="0.01" name="working_hours" class="form-control" 
                               value="{{ old('working_hours', $dailyReport->working_hours ?? 0) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_pouring_asaluyeh" class="control-label">شروع ریختن عسلویه</label>
                        <input type="text" name="start_pouring_asaluyeh" class="form-control" 
                               value="{{ old('start_pouring_asaluyeh', $dailyReport->start_pouring_asaluyeh ?? '0') }}" 
                               placeholder="HH:MM یا 0">
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_pouring_nakhl_taqi" class="control-label">شروع ریختن نخل تقی</label>
                        <input type="text" name="start_pouring_nakhl_taqi" class="form-control" 
                               value="{{ old('start_pouring_nakhl_taqi', $dailyReport->start_pouring_nakhl_taqi ?? '0') }}" 
                               placeholder="HH:MM یا 0">
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ isset($dailyReport) ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily-reports.index') }}" class="btn btn-outline-danger">لغو</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endcomponent
