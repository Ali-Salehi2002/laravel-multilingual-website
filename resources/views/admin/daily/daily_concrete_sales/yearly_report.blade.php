@component('admin.layouts.content', ['title' => 'گزارش سالانه بتن'])

<div class="container my-4" dir="rtl">

    @php
        use Morilog\Jalali\Jalalian;
        // Convert Gregorian year to Jalali
        $jalaliYear = Jalalian::fromCarbon(\Carbon\Carbon::create($year, 1, 1))->getYear();
    @endphp

    <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
        <form method="GET" action="{{ route('daily-concrete-sales.yearly-report') }}" class="d-flex gap-2 align-items-center">
            <label for="year" class="fw-semibold">سال:</label>
            <input type="number" name="year" id="year" value="{{ $jalaliYear }}" class="form-control" style="max-width:120px;">
            <button class="btn btn-primary">نمایش</button>
        </form>
    </div>

    <!-- Summary Table -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-light">
            <h3 class="card-title">خلاصه فروش سال {{ $jalaliYear }}</h3>
        </div>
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

    <!-- Bar Chart -->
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
    const ctxBar = document.getElementById('yearlySalesChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: @json($chartMonths),
            datasets: [{
                label: 'حجم فروش',
                data: @json($chartSales),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                    '#9966FF', '#FF9F40', '#8B0000', '#00FF7F', 
                    '#FFD700', '#FF69B4', '#20B2AA', '#ADFF2F'
                ]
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
                    title: { display: true, text: 'حجم فروش' },
                    grid: { color: '#444' }, // dark grid lines
                    ticks: { color: '#fff' } // white text
                },
                x: { 
                    title: { display: true, text: 'ماه', color: '#fff' },
                    grid: { color: '#444' }, 
                    ticks: { color: '#fff' }
                }
            }
        },
        plugins: [{
            id: 'customCanvasBackgroundColor',
            beforeDraw: (chart) => {
                const ctx = chart.canvas.getContext('2d');
                ctx.save();
                ctx.globalCompositeOperation = 'destination-over';
                ctx.fillStyle = '#1e1e1e'; // dark background
                ctx.fillRect(0, 0, chart.width, chart.height);
                ctx.restore();
            }
        }]
    });
</script>


@endcomponent
