@component('admin.layouts.content', ['title' => 'نمایش سرویس'])

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>کد دستگاه:</strong> {{ $machineService->machinery?->plate ?? '-' }}</div>
            <div class="col-md-4"><strong>تاریخ قبلی:</strong> {{ $machineService->previous_date ? \Morilog\Jalali\Jalalian::fromDateTime($machineService->previous_date)->format('Y/m/d') : '-' }}</div>
            <div class="col-md-4"><strong>تاریخ بعدی:</strong> {{ \Morilog\Jalali\Jalalian::fromDateTime($machineService->next_date)->format('Y/m/d') }}</div>
            <div class="col-md-4"><strong>کیلومتر قبلی:</strong> {{ $machineService->previous_km ?? '-' }}</div>
            <div class="col-md-4"><strong>کیلومتر بعدی:</strong> {{ $machineService->next_km }}</div>
        </div>

        <hr>

        <h6 class="fw-bold text-primary mt-3">بازدید و تعویض‌ها</h6>
        <div class="row g-3">
            @foreach($checkboxes as $key => $label)
                <div class="col-md-3">
                    <span class="badge {{ $machineService->$key ? 'bg-success' : 'bg-secondary' }}">
                        {{ $label }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endcomponent
