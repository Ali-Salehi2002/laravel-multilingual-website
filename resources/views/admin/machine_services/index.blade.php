@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])

<div class="card border-0 shadow-sm rounded-4 mb-3" dir="rtl">
    <div class="card-body d-flex justify-content-between align-items-center py-2 flex-wrap gap-2">
        <h5 class="fw-bold text-primary m-0">لیست سرویس‌ها</h5>

        <div class="d-flex gap-2 flex-wrap">
            @can('Add-periodic-service-and-maintenance')
                <a href="{{ route('machine-services.create') }}" class="btn btn-success btn-sm rounded-pill px-3">
                    <i data-feather="plus-circle"></i> افزودن سرویس
                </a>
            @endcan
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4" dir="rtl">
    <div class="card-body table-responsive p-2">
        <table class="table table-bordered table-sm align-middle text-center m-0">
            <thead class="table-light small">
                <tr>
                    <th>#</th>
                    <th>نام دستگاه</th>
                    <th>تاریخ قبلی</th>
                    <th>تاریخ بعدی</th>
                    <th>کیلومتر قبلی</th>
                    <th>کیلومتر بعدی</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $service->machinery?->name ?? '-' }}</td>
                        <td>{{ $service->previous_date ? \Morilog\Jalali\Jalalian::fromDateTime($service->previous_date)->format('Y/m/d') : '-' }}</td>
                        <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($service->next_date)->format('Y/m/d') }}</td>
                        <td>{{ $service->previous_km ?? '-' }}</td>
                        <td>{{ $service->next_km }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                @can('View-periodic-service-and-maintenance')
                                    <a href="{{ route('machine-services.show', $service->id) }}" class="btn btn-sm btn-outline-info rounded-pill">
                                        <i data-feather="eye"></i>
                                    </a>
                                @endcan
                                @can('Periodic-maintenance-and-service-editing')
                                    <a href="{{ route('machine-services.edit', $service->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i data-feather="edit"></i>
                                    </a>
                                @endcan
                                @can('Eliminate-periodic-service-and-maintenance')
                                    <form action="{{ route('machine-services.destroy', $service->id) }}" method="POST"
                                          onsubmit="return confirm('آیا از حذف این سرویس مطمئن هستید؟')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-muted py-3">هیچ سرویسی ثبت نشده است.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <div class="modern-pagination__nav">
                <a href="{{ $services->previousPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary {{ $services->onFirstPage() ? 'disabled' : '' }}">
                    قبلی
                </a>
                <a href="{{ $services->nextPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary {{ !$services->hasMorePages() ? 'disabled' : '' }}">
                    بعدی
                </a>
            </div>
            <div class="modern-pagination__info text-muted small">
                صفحه {{ $services->currentPage() }} از {{ $services->lastPage() }}
            </div>
        </div>
    </div>
</div>

@endcomponent