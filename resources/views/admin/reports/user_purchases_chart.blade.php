@component('admin.layouts.content', ['title' => 'گزارش خرید کاربران'])
<div class="container my-4" dir="rtl">

    {{-- Month selector (Jalali year/month) --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">ماه (جلالی)</label>
                    <input type="number" name="month" value="{{ $jMonth ?? $month }}" class="form-control" min="1" max="12">
                </div>
                <div class="col-md-3">
                    <label class="form-label">سال (جلالی)</label>
                    <input type="number" name="year" value="{{ $jYear ?? $year }}" class="form-control" min="1300" max="1500">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary mt-2">نمایش</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Chart --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            {{-- CDN های Chart.js و matrix plugin --}}
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@2"></script>

            <div style="overflow:auto; direction:rtl;">
                <canvas id="heatmap" style="width:100%; display:block;"></canvas>
            </div>

            <script>
                (function () {
                    // داده‌ها از PHP
                    const points = @json($points, JSON_NUMERIC_CHECK);
                    const yLabels = @json($yLabels, JSON_UNESCAPED_UNICODE);
                    const daysInMonth = {{ $daysInMonth }};
                    const rowHeight = 28;

                    const canvas = document.getElementById('heatmap');
                    canvas.height = Math.max(200, yLabels.length * rowHeight);
                    // جهت کانواس (برای تعاملات و tooltip)
                    canvas.style.direction = 'rtl';

                    const ctx = canvas.getContext('2d');

                    function colorForValue(v) {
                        if (!v || v === 0) return '#f44336';
                        if (v === 1) return '#4caf50';
                        if (v > 1 && v <= 3) return '#2e7d32';
                        return '#1b5e20';
                    }

                    const data = {
                        datasets: [{
                            label: 'خرید (روز × کاربر)',
                            data: points,
                            backgroundColor: function(ctx) {
                                const v = ctx.raw.v;
                                return colorForValue(v);
                            },
                            borderWidth: 1,
                            borderColor: '#fff'
                        }]
                    };

                    new Chart(ctx, {
                        type: 'matrix',
                        data: data,
                        options: {
                            parsing: false,
                            maintainAspectRatio: false,
                            scales: {
                                // محور X: روزها — معکوس شده تا از راست به چپ نمایش داده شود
                                x: {
                                    type: 'linear',
                                    position: 'top',
                                    min: 1,
                                    max: daysInMonth,
                                    reverse: true, // <-- این باعث می‌شود روز 1 در سمت راست باشد
                                    ticks: {
                                        stepSize: 1,
                                        callback: function(val) {
                                            return Number(val).toString();
                                        }
                                    },
                                    grid: {
                                        drawBorder: true,
                                        color: '#e9ecef'
                                    }
                                },
                                // محور Y: نام کاربران، قرارگیری در سمت راست برای RTL
                                y: {
                                    type: 'category',
                                    labels: yLabels,
                                    offset: true,
                                    position: 'right', // <-- لیبل‌ها در سمت راست قرار می‌گیرند
                                    grid: {
                                        drawBorder: true,
                                        color: '#e9ecef'
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        title: function() { return ''; },
                                        label: function(ctx) {
                                            const raw = ctx.raw;
                                            const user = yLabels[raw.y] ?? raw.y;
                                            const day = raw.x;
                                            const value = raw.v;
                                            return user + ' — روز ' + day + ' : ' + (value ? value + ' خرید' : 'بدون خرید');
                                        }
                                    }
                                }
                            },
                            elements: {
                                rectangle: {}
                            }
                        }
                    });
                })();
            </script>
        </div>
    </div>

</div>
@endcomponent 
