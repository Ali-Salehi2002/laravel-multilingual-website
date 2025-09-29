@php
    use Morilog\Jalali\Jalalian;

    $jalaliDate = Jalalian::fromCarbon(\Carbon\Carbon::parse($dailyReport->report_date))
                    ->format('Y/m/d');

    $sections = [
        [
            'route' => 'daily-personnels.create',
            'label' => 'افزودن پرسنل',
            'count' => $dailyReport->personnels->count(),
            'color' => 'primary'
        ], 
        [
            'route' => 'daily-foods.create',
            'label' => 'افزودن غذا',
            'count' => $dailyReport->foods->count(),
            'color' => 'success'
        ],
        [
            'route' => 'daily-inventories.create',
            'label' => 'افزودن موجودی',
            'count' => $dailyReport->inventories->count(),
            'color' => 'info'
        ],
        [
            'route' => 'daily-input-ingredients.create',
            'label' => 'افزودن مواد اولیه',
            'count' => $dailyReport->inputIngredients->count(),
            'color' => 'dark'
        ],
        [
            'route' => 'daily-concrete-sales.create',
            'label' => 'افزودن فروش بتن',
            'count' => $dailyReport->concreteSales->count(),
            'color' => 'warning'
        ],
        [
            'route' => 'daily-machineries.create',
            'label' => 'افزودن ماشین‌آلات',
            'count' => $dailyReport->machineries->count(),
            'color' => 'info'
        ],
        [
            'route' => 'daily-machinery-breakdowns.create',
            'label' => 'افزودن خرابی ماشین‌آلات',
            'count' => $dailyReport->Breakdowns->count(),
            'color' => 'secondary'
        ]
    ];
@endphp
 
@component('admin.layouts.content')

<div class="container py-3" dir="rtl">

    <h2 class="fw-bold mb-4">
        افزودن جزئیات گزارش روزانه ({{ $jalaliDate }} - {{ $dailyReport->day_of_week }})
    </h2>

    <div class="row g-3">
        @foreach($sections as $section)
            <div class="col-md-4">
                <a href="{{ route($section['route']) }}?daily_report_id={{ $dailyReport->id }}"
                   class="btn w-100 py-3 
                        {{ $section['count'] > 0 ? 'btn-'.$section['color'] : 'btn-light text-muted' }}">
                    {{ $section['label'] }}
                    <span class="badge bg-dark ms-2">{{ $section['count'] }}</span>
                </a>
            </div>
        @endforeach
    </div>

</div>

@endcomponent
