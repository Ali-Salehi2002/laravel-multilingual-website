@component('admin.layouts.content', ['title' => 'مواد و مصالح ورودی'])
<div class="container" dir="rtl">
    <h2 class="mb-4">لیست گزارش‌ها</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ردیف</th>
                <th>تاریخ گزارش</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $index => $material)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $material->dailyReport->report_date ?? '-' }}</td>
                    <td>
                        <a href="{{ route('daily-input-materials.show', $material->daily_report_id) }}" class="btn btn-sm btn-primary">مشاهده جزئیات</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $materials->links() }}
</div>
@endcomponent
