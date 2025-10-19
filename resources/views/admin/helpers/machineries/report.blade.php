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
                <table class="table table-hover align-middle text-center m-0">
                    <thead class="table-light fw-semibold">
                        <tr>
                            <th rowspan="2">#</th>
                            <th colspan="2">مشخصات خودرو</th>
                            <th colspan="2">وضعیت بیمه</th>
                            <th rowspan="2">تاریخ اعتبار معاینه فنی</th>
                        </tr>
                        <tr>
                            <th>نام خودرو</th>
                            <th>شماره پلاک</th>
                            <th>تاریخ شروع بیمه</th>
                            <th>تاریخ پایان بیمه</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($machineries as $machinery)
                        <tr>
                            <td class="text-muted small">{{ $machinery->id }}</td>
                            <td class="fw-semibold">{{ $machinery->name ?? '-' }}</td>
                            <td>{{ $machinery->plate ?? '-' }}</td>

                            {{-- Latest Insurance --}}
                            <td>
                                {{ optional($machinery->latestInsurance)->start_date 
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($machinery->latestInsurance->start_date)->format('Y/m/d') 
                                    : '-' }}
                            </td>
                            <td>
                                {{ optional($machinery->latestInsurance)->end_date 
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($machinery->latestInsurance->end_date)->format('Y/m/d') 
                                    : '-' }}
                            </td>

                            {{-- Latest Inspection / تاریخ اعتبار مناقصه --}}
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
            white-space: nowrap;
        }
    }
</style>
@endcomponent
