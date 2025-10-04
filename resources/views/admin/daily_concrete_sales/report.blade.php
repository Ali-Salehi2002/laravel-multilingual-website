@component('admin.layouts.content', ['title' => 'گزارش فروش بتن'])
<div class="container my-4" dir="rtl" style="max-width:1200px;">

    {{-- Filter Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('daily-concrete-sales.report') }}" class="row g-3 align-items-end">
 
                <div class="col-md-3">
                    <label class="form-label">از تاریخ</label>
                    <input autocomplete="off" type="text" name="from" value="{{ request('from') }}"
                           class="form-control" data-jdp>
                </div>

                <div class="col-md-3">
                    <label class="form-label">تا تاریخ</label>
                    <input autocomplete="off" type="text" name="to" value="{{ request('to') }}"
                           class="form-control" data-jdp>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">نمایش</button>
                </div> 

                <div class="col-md-3">
                    <a href="{{ route('reports.monthly-user') }}" class="btn btn-info w-100">
                        گزارش ماهانه کاربران
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>نام مشتری</th>
                        <th>مقدار</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyConcretes as $index => $concrete)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $concrete->customer->company_name }}</td>
                            <td>{{ $concrete->sale }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted">هیچ گزارشی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $dailyConcretes->appends(request()->query())->links() }}
    </div>
</div>

{{-- Jalali Datepicker --}}
<script src="https://cdn.jsdelivr.net/npm/moment-jalaali@0.9.2/build/moment-jalaali.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jalali-datepicker@1.4.0/dist/jalali-datepicker.min.css">

<script>
    // Initialize Jalali datepicker
    jalaliDatepicker.startWatch({
        time: false,
        showTodayBtn: true
    });

    // Optional: format existing dates in Morilog style
    document.querySelectorAll('input[data-jdp]').forEach(input => {
        if(input.value) {
            const m = moment(input.value, 'YYYY-MM-DD');
            input.value = m.format('jYYYY/jMM/jDD');
        }
    });
</script>
@endcomponent
