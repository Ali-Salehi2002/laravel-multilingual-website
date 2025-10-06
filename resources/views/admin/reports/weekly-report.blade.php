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
                // Current date in Jalali
                $nowJalali = \Morilog\Jalali\Jalalian::fromCarbon(now());
                $defaultYear = request('year', $nowJalali->getYear());
                $defaultMonth = request('month', $nowJalali->getMonth());
            @endphp

            <form action="{{ route('weekly-concrete-sales.report') }}" method="GET" 
                class="row g-3 align-items-end justify-content-center">

                <div class="col-md-3">
                    <label for="year" class="form-label">سال (شمسی)</label>
                    <input type="number" id="year" name="year" 
                        value="{{ $defaultYear }}" 
                        class="form-control text-center" 
                        min="1300" max="1500" required>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">نمایش گزارش</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Weekly Report Table --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold text-center">
            خلاصه هفتگی فروش
        </div>
        <div class="card-body">
            @if(count($weeklyData) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>هفته</th>
                                <th>بازه زمانی</th>
                                <th>تعداد روز</th>
                                <th>حجم کل فروش (متر مکعب)</th>
                                <th>میانگین روزانه</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weeklyData as $week)
                                <tr>
                                    <td>هفته {{ $loop->iteration }}</td>
                                    <td>{{ $week['start_jalali'] }} تا {{ $week['end_jalali'] }}</td>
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
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartWeeks),
                datasets: [{
                    label: 'حجم فروش (متر مکعب)',
                    data: @json($chartSales),
                    borderWidth: 1,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
@endif

@endcomponent
