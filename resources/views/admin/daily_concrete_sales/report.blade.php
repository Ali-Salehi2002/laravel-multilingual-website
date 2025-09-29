@component('admin.layouts.content', ['title' => 'گزارش فروش بتن'])
<div class="container my-4" dir="rtl">

    {{-- Filter Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('daily-concrete-sales.report') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">از تاریخ</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">تا تاریخ</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">فیلتر</button>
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
                        <th>تاریخ</th>
                        <th>نام مشتری</th>
                        <th>محصول</th>
                        <th>حجم بتن / ماشین آلات (m³)</th>
                        <th>مسئول</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyConcretes as $index => $concrete)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $concrete->dailyReport->report_date ?? '-' }}</td>
                            <td>{{ $concrete->customer_name }}</td>
                            <td>{{ $concrete->product }}</td>
                            <td>{{ $concrete->sale }}</td>
                            <td>{{ $concrete->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted">هیچ گزارشی یافت نشد.</td>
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
@endcomponent
