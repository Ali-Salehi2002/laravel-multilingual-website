@component('admin.layouts.content', ['title' => 'گزارش فروش هفتگی'])

<div class="container my-3" dir="rtl">

    <!-- Month Picker -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">
        <form id="monthPickerForm" method="GET" action="{{ route('weekly-concrete-sales.report') }}" class="d-flex gap-2 align-items-center flex-wrap">
            <label for="year" class="fw-semibold">سال:</label>
            <input type="number" name="year" id="year" value="{{ $year }}" class="form-control" style="max-width:120px;">
            
            <label for="month" class="fw-semibold">ماه:</label>
            <select name="month" id="month" class="form-control" style="max-width:150px;">
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" @if($m == $month) selected @endif>
                        {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::create($year,$m,1))->format('F') }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Weekly Summary Cards -->
    <div class="row g-2 mb-4">
        @foreach($weeklyData as $data)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card shadow-sm rounded-4 p-3 h-100">
                    <h5 class="card-title text-center mb-2">هفته {{ $data->week }}</h5>
                    <ul class="list-unstyled mb-0 small">
                        <li>حجم کل فروش: <span class="fw-semibold">{{ number_format($data->total_sale, 2) }}</span></li>
                        <li>میانگین روزانه: <span class="fw-semibold">{{ number_format($data->avg_daily_sale, 2) }}</span></li>
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Line Chart -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-light py-2">
            <h3 class="card-title mb-0">نمودار فروش هفتگی</h3>
        </div>
        <div class="card-body p-2">
            <canvas id="weeklySalesChart" height="150"></canvas>
        </div>
    </div>

</div>

<script>
const ctxLine = document.getElementById('weeklySalesChart').getContext('2d');
new Chart(ctxLine, {
    type: 'line',
    data: {
        labels: @json($chartWeeks),
        datasets: [{
            label: 'حجم فروش',
            data: @json($chartSales),
            borderColor: '#36A2EB',
            backgroundColor: 'rgba(54,162,235,0.2)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#36A2EB',
            pointBorderColor: '#fff',
            pointHoverRadius: 6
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
                grid: { color: '#444' },
                ticks: { color: '#fff' }
            },
            x: { 
                title: { display: true, text: 'هفته', color: '#fff' },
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
            ctx.fillStyle = '#1e1e1e';
            ctx.fillRect(0, 0, chart.width, chart.height);
            ctx.restore();
        }
    }]
});
</script>
<script>
    // Auto-submit form when year or month changes
    document.getElementById('year').addEventListener('change', function() {
        document.getElementById('monthPickerForm').submit();
    });

    document.getElementById('month').addEventListener('change', function() {
        document.getElementById('monthPickerForm').submit();
    });
</script>
@endcomponent
