@component('admin.layouts.content', ['title' => 'لیست بیمه نامه‌های ماشین‌آلات'])
<div class="container my-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <h4 class="fw-bold mb-2 mb-md-0 text-primary">
            <i data-feather="file-text" class="me-1"></i>
            لیست بیمه‌نامه‌ها
        </h4>

        <div class="d-flex flex-wrap gap-2">
            @can('machinery-and-equipment.insurance-policy.create')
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

    {{-- 🔍 Search Form --}}
    <form method="GET" action="{{ route('vehicle-insurances.index') }}" class="mb-4" dir="rtl">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="flex-grow-1 position-relative">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control ps-5 text-end rounded-pill shadow-sm"
                    placeholder="🔍 جستجو بر اساس نام ماشین یا بیمه‌گذار..."
                    value="{{ request('search') }}"
                    style="border: 1px solid #dee2e6;"
                >
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            </div>

            <button class="btn btn-primary rounded-pill px-4">جستجو</button>

            @if(request('search'))
                <a href="{{ route('vehicle-insurances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    پاک کردن
                </a>
            @endif
        </div>
    </form>


    @if($insurances->count())
    <table class="table table-bordered table-striped text-center">
        <thead>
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
                    @can('machinery-and-equipment.insurance-policy.edit')
                        <a href="{{ route('vehicle-insurances.edit', $insurance->id) }}" class="btn btn-sm btn-warning">
                            <i data-feather="edit"></i>
                        </a>
                    @endcan
                    @can('machinery-and-equipment.insurance-policy.delete')
                        <form action="{{ route('vehicle-insurances.destroy', $insurance->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">
                                <i data-feather="trash"></i>
                            </button>
                        </form>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
        <div class="modern-pagination__nav">
            <a 
                href="{{ $insurances->previousPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary rounded-pill px-3 {{ $insurances->onFirstPage() ? 'disabled' : '' }}"
            >
                قبلی
            </a>

            <a 
                href="{{ $insurances->nextPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary rounded-pill px-3 {{ !$insurances->hasMorePages() ? 'disabled' : '' }}"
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
