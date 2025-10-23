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
    <table class="table table-bordered table-striped text-center">
        <thead> 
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
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $inspections->links() }}
    </div>
    @else
        <p class="text-center text-muted">هیچ معاینه فنی‌ای یافت نشد.</p>
    @endif

</div>
@endcomponent
