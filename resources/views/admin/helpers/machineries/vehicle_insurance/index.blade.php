@component('admin.layouts.content', ['title' => 'لیست بیمه نامه‌های ماشین‌آلات'])
<div class="container my-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <h4 class="fw-bold mb-2 mb-md-0 text-primary">
            <i data-feather="file-text" class="me-1"></i>
            لیست بیمه‌نامه‌ها
        </h4>

        <div class="d-flex flex-wrap gap-2">
            @can('Insurance-policy-registration')
                <a href="{{ route('vehicle-insurances.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm rounded-pill px-3">
                    <i data-feather="plus-circle" class="me-1"></i>
                    <span>ثبت بیمه‌نامه جدید</span>
                </a>
            @endcan

            @can('See-technical-inspection')
                <a href="{{ route('vehicle-inspections.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 shadow-sm rounded-pill px-3">
                    <i data-feather="tool" class="me-1"></i>
                    <span> معاینه فنی</span>
                </a>
            @endcan
        </div>
    </div>


    @if($insurances->count())
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>ماشین‌آلات</th>
                    <th>بیمه گذار</th>
                    <th>تاریخ شروع</th>
                    <th>تاریخ پایان</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($insurances as $insurance)
                <tr>
                    <td>{{ $insurance->id }}</td>
                    <td>{{ $insurance->machinery->name ?? '-' }}</td>
                    <td>{{ $insurance->insurer ?? '-' }}</td>
                    <td>
                        {{ $insurance->start_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->start_date)->format('Y/m/d') : '-' }}
                    </td>
                    <td>
                        {{ $insurance->end_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->end_date)->format('Y/m/d') : '-' }}
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            @can('Edit-the-insurance-policy')
                                <a href="{{ route('vehicle-insurances.edit', $insurance->id) }}" class="btn btn-sm btn-warning">
                                    <i data-feather="edit"></i>
                                </a>
                            @endcan
                            @can('Delete-the-insurance-policy')
                                <form action="{{ route('vehicle-insurances.destroy', $insurance->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">
                                        <i data-feather="trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
        <div class="modern-pagination__nav">
            <a 
                href="{{ $insurances->previousPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ $insurances->onFirstPage() ? 'disabled' : '' }}"
            >
                قبلی
            </a>

            <a 
                href="{{ $insurances->nextPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ !$insurances->hasMorePages() ? 'disabled' : '' }}"
            >
                بعدی
            </a>
        </div>

        <div class="modern-pagination__info text-muted small">
            صفحه {{ $insurances->currentPage() }} از {{ $insurances->lastPage() }}
        </div>
    </div>
    @else
        <p class="text-center text-muted">هیچ بیمه نامه‌ای یافت نشد.</p>
    @endif

</div>
@endcomponent
