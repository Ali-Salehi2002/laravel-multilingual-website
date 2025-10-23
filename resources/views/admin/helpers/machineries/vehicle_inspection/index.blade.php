@component('admin.layouts.content', ['title' => 'لیست معاینه فنی خودرو'])
<div class="container my-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>لیست معاینه فنی خودرو</h4>
        @can('Add-technical-examination')     
            <a href="{{ route('vehicle-inspections.create') }}" class="btn btn-sm btn-primary">
                <i data-feather="plus"></i> ثبت معاینه فنی جدید
            </a>
        @endcan
    </div>
 
    @if($inspections->count())
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>ماشین‌آلات</th>
                    <th>تاریخ اعتبار</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inspections as $inspection)
                <tr>
                    <td>{{ $inspection->id }}</td>
                    <td>{{ $inspection->machinery->name ?? '-' }}</td>
                    <td>
                        {{ $inspection->valid_until 
                            ? \Morilog\Jalali\Jalalian::fromDateTime($inspection->valid_until)->format('Y/m/d') 
                            : '-' }}
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            @can('Edit-technical-examination')     
                                <a href="{{ route('vehicle-inspections.edit', $inspection->id) }}" class="btn btn-sm btn-warning">
                                    <i data-feather="edit"></i>
                                </a>
                            @endcan
                            @can('Removal-of-technical-examination')     
                                <form action="{{ route('vehicle-inspections.destroy', $inspection->id) }}" method="POST" class="d-inline">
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
                href="{{ $inspections->previousPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ $inspections->onFirstPage() ? 'disabled' : '' }}"
            >
                قبلی
            </a>

            <a 
                href="{{ $inspections->nextPageUrl() ?? '#' }}" 
                class="btn btn-sm btn-outline-primary {{ !$inspections->hasMorePages() ? 'disabled' : '' }}"
            >
                بعدی
            </a>
        </div>

        <div class="modern-pagination__info text-muted small">
            صفحه {{ $inspections->currentPage() }} از {{ $inspections->lastPage() }}
        </div>
    </div>

    @else 
        <p class="text-center text-muted">هیچ معاینه فنی‌ای یافت نشد.</p>
    @endif

</div>
@endcomponent
