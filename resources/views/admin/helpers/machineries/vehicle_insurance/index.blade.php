@component('admin.layouts.content', ['title' => 'لیست بیمه نامه‌های ماشین‌آلات'])
<div class="container my-4" dir="rtl">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>لیست بیمه نامه‌ها</h4>
        @can('machine-services.edit')
            <a href="{{ route('vehicle-insurances.create') }}" class="btn btn-sm btn-primary">
                <i data-feather="plus"></i> ثبت بیمه نامه جدید
            </a>
        @endcan
    </div>

    @if($insurances->count())
    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>ID</th>
                <th>ماشین‌آلات</th>
                <th>شماره بیمه نامه</th>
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
                <td>{{ $insurance->insurance_number ?? '-' }}</td>
                <td>{{ $insurance->insurer ?? '-' }}</td>
                <td>
                    {{ $insurance->start_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->start_date)->format('Y/m/d') : '-' }}
                </td>
                <td>
                    {{ $insurance->end_date ? \Morilog\Jalali\Jalalian::fromDateTime($insurance->end_date)->format('Y/m/d') : '-' }}
                </td>

                <td>
                    @can('machine-services.edit')
                        <a href="{{ route('vehicle-insurances.edit', $insurance->id) }}" class="btn btn-sm btn-warning">
                            <i data-feather="edit"></i>
                        </a>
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

    <div class="mt-3">
        {{ $insurances->links() }}
    </div>
    @else
        <p class="text-center text-muted">هیچ بیمه نامه‌ای یافت نشد.</p>
    @endif

</div>
@endcomponent
