@component('admin.layouts.content', ['title' => 'گزارش سالانه بتن'])

<div class="container my-4" dir="rtl">

    <!-- Year Selection -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
        <form method="GET" action="{{ route('daily-concrete-sales.yearly-report') }}" class="d-flex gap-2 align-items-center">
            <label for="year" class="fw-semibold">سال:</label>
            <input type="number" name="year" id="year" value="{{ $year }}" class="form-control" style="max-width:120px;">
            <button class="btn btn-primary">نمایش</button>
        </form>
    </div>

    <!-- Summary Table -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-light">
            <h3 class="card-title">خلاصه فروش سال {{ $year }}</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped text-center mb-0">
                <thead class="table-light fw-semibold">
                    <tr>
                        <th>ماه</th>
                        <th>حجم کل فروش</th>
                        <th>میانگین روزانه</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($monthlyData as $data)
                        <tr>
                            <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::createFromDate(null, $data->month, 1))->format('F') }}</td>
                            <td>{{ number_format($data->total_sale, 2) }}</td>
                            <td>{{ number_format($data->avg_daily_sale, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Candle Chart -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-light">
            <h3 class="card-title">نمودار فروش ماهانه</h3>
        </div>
        <div class="card-body">
            <canvas id="yearlySalesChart" height="150"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('yearlySalesChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar', // can be changed to 'candlestick' if using ChartJS Financial plugin
        data: {
            labels: @json($chartMonths),
            datasets: [{
                label: 'حجم فروش',
                data: @json($chartSales),
                backgroundColor: '#0d6efd',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'حجم فروش'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'ماه'
                    }
                }
            }
        }
    });
</script>

@endcomponent
