@component('admin.layouts.content', ['title' => 'گزارش ماشین‌آلات'])
<div class="container my-4" dir="rtl">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <h4 class="fw-bold text-primary m-0 d-flex align-items-center">
            <i data-feather="truck" class="me-1"></i>
            گزارش ماشین‌آلات
        </h4>
    </div>

    @if($machineries->count())
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive rounded-4">
                <table class="table table-hover table-bordered align-middle text-center m-0">
                    <thead class="table-light fw-semibold">
                        <tr>
                            <th>#</th>
                            <th>مشخصات خودرو</th>
                            <th> تاریخ اعتبار بیمه شخص ثالت</th>
                            <th>تاریخ اعتبار معاینه فنی</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($machineries as $machinery)
                        <tr>
                             <td>{{ $loop->iteration }}</td>

                            {{-- Name & Plate --}}
                            <td>
                                <div class="fw-semibold">{{ $machinery->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $machinery->plate ?? '-' }}</div>
                            </td>

                            {{-- Insurance start/end stacked --}}
                            @php
                                $endDate = optional($machinery->latestInsurance)->end_date;
                                $bgClass = '';

                                if ($endDate) {
                                    $today = \Carbon\Carbon::today();
                                    $end = \Carbon\Carbon::parse($endDate);

                                    if ($end->isPast()) {
                                        $bgClass = 'bg-danger text-white'; // expired
                                    } elseif ($today->diffInDays($end) <= 10) {
                                        $bgClass = 'bg-warning'; // less than or equal to 10 days left
                                    }
                                }
                            @endphp

                            <td class="{{ $bgClass }}">
                                <div>
                                    {{ $endDate ? \Morilog\Jalali\Jalalian::fromDateTime($endDate)->format('Y/m/d') : '-' }}
                                </div>
                            </td>


                            {{-- Inspection --}}
                            <td>
                                {{ optional($machinery->latestInspection)->valid_until
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($machinery->latestInspection->valid_until)->format('Y/m/d')
                                    : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Pagination --}}
    <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
        <div class="modern-pagination__nav">
            <a 
                href="{{ $machineries->previousPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ $machineries->onFirstPage() ? 'disabled' : '' }}"
            >
                قبلی
            </a>

            <a 
                href="{{ $machineries->nextPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ !$machineries->hasMorePages() ? 'disabled' : '' }}"
            >
                بعدی
            </a>
        </div>

        <div class="modern-pagination__info text-muted small">
            صفحه {{ $machineries->currentPage() }} از {{ $machineries->lastPage() }}
        </div>
    </div>

    @else
        <div class="alert alert-light text-center shadow-sm rounded-4 py-3">
            <i data-feather="info" class="me-1"></i>
            هیچ ماشینی یافت نشد.
        </div>
    @endif

</div>

<style>
    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 1rem !important;
            overflow-x: auto;
        }
        table thead th, table td {
            font-size: 0.8rem;
            white-space: normal;
        }
        table td div {
            display: block;
        }
        table td .text-muted {
            font-size: 0.75rem;
        }
    }
</style>
@endcomponent
