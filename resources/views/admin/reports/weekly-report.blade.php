@component('admin.layouts.content', ['title' => 'گزارش هفتگی فروش'])

<div class="container my-4" dir="rtl">

    {{-- Page Header --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold">گزارش هفتگی فروش</h2>
        <p class="text-muted">خلاصه‌ای از فروش در هر هفته ماه انتخاب‌شده</p>
    </div>

    {{-- Filter Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            @php
                $defaultYear = 1404; // fixed year
                $nowJalali = \Morilog\Jalali\Jalalian::fromCarbon(now());
                $defaultMonth = request('month', $nowJalali->getMonth());
            @endphp

            <form id="weeklyReportForm" action="{{ route('weekly-concrete-sales.report') }}" method="GET"
                class="row g-2 align-items-end justify-content-center">

                <div class="col-6 col-sm-3">
                    <label for="year" class="form-label">سال (شمسی)</label>
                    <input type="number" id="year" name="year"
                        value="{{ $defaultYear }}"
                        class="form-control text-center"
                        min="1300" max="1500" readonly>
                </div>

                <div class="col-6 col-sm-3">
                    <label for="month" class="form-label">ماه (شمسی)</label>
                    <select id="month" name="month" class="form-select text-center" required>
                        @php
                            $jalaliMonths = [
                                1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد',
                                4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور',
                                7 => 'مهر', 8 => 'آبان', 9 => 'آذر',
                                10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
                            ];
                        @endphp
                        @foreach ($jalaliMonths as $num => $name)
                            <option value="{{ $num }}" {{ $num == $defaultMonth ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-2 d-grid">
                    <button type="submit" class="btn btn-primary mt-3 mt-sm-0">نمایش گزارش</button>
                </div>

            </form>
        </div>
    </div>

    {{-- Weekly Report Table --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            @if(count($weeklyData) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>هفته</th>
                                <th>تعداد روز</th>
                                <th>حجم فروش</th>
                                <th>میانگین روزانه</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weeklyData as $week)
                                <tr>
                                    <td>هفته {{ $loop->iteration }}</td>
                                    <td>{{ $week['days'] }} روز</td>
                                    <td>{{ number_format($week['total_sales'], 2) }}</td>
                                    <td>{{ number_format($week['average_sales'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted my-4">داده‌ای برای نمایش وجود ندارد.</p>
            @endif
        </div>
    </div>

    {{-- Chart --}}
    @if(!empty($chartWeeks))
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light fw-bold text-center">
                نمودار فروش هفتگی
            </div>
            <div class="card-body">
                <canvas id="weeklySalesChart" height="100"></canvas>
            </div>
        </div>
    @endif

</div>

{{-- Chart Script --}}
@if(!empty($chartWeeks))
    <script>
        const ctx = document.getElementById('weeklySalesChart').getContext('2d');

        const backgroundColors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
            '#9966FF', '#FF9F40', '#8B0000', '#00FF7F', 
            '#FFD700', '#FF69B4', '#20B2AA', '#ADFF2F'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartWeeks),
                datasets: [{
                    label: 'حجم فروش (متر مکعب)',
                    data: @json($chartSales),
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(c => c),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'حجم فروش', color: '#fff' },
                        grid: { color: '#444' },
                        ticks: { color: '#fff' }
                    },
                    x: {
                        title: { display: true, text: 'هفته', color: '#fff' },
                        grid: { color: '#444' },
                        ticks: { color: '#fff' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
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
@endif
<script>
    document.getElementById('month').addEventListener('change', function () {
        document.getElementById('weeklyReportForm').submit();
    });
</script>



@endcomponent
