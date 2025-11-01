@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="modern-card">
            <div class="modern-card__header text-center">
                <h3 class="modern-card__title">چک‌لیست‌های بازرسی</h3>
                <div class="modern-card__actions mt-2">
                    @can('Record-the-inspection-checklist.create')
                        <a href="{{ route('truck-mixer-inspections.create') }}" class="btn btn-primary btn-modern btn-lg px-4">
                            ایجاد چک‌لیست جدید
                        </a>
                    @endcan
                </div>
            </div>

            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>شناسه</th>
                            <th>ماشین</th>
                            <th>تاریخ بازرسی</th>
                            <th>ثبت‌کننده</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inspections as $inspection)
                            <tr>
                                <td>{{ $inspection->id }}</td>
                                <td>{{ $inspection->machinery->name ?? '---' }}</td>
                                <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($inspection->inspection_date)->format('Y/m/d') }}</td>
                                <td>{{ $inspection->user->name ?? '---' }}</td>
                                <td class="text-nowrap">
                                    <div class="action-buttons">
                                        <a href="{{ route('truck-mixer-inspections.show', $inspection->id) }}" class="btn btn-primary btn-sm btn-modern">نمایش</a>
                                        @can('Record-the-inspection-checklist.edit')
                                            <a href="{{ route('truck-mixer-inspections.edit', $inspection->id) }}" class="btn btn-secondary btn-sm btn-modern">ویرایش</a>
                                        @endcan
                                        @can('Record-the-inspection-checklist.delete')
                                            <form action="{{ route('truck-mixer-inspections.destroy', $inspection->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-modern">حذف</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a href="{{ $inspections->previousPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $inspections->onFirstPage() ? 'disabled' : '' }}">قبلی</a>
                    <a href="{{ $inspections->nextPageUrl() }}" class="btn btn-sm btn-outline-primary {{ !$inspections->hasMorePages() ? 'disabled' : '' }}">بعدی</a>
                </div>
                <div class="modern-pagination__info">
                    صفحه {{ $inspections->currentPage() }} از {{ $inspections->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
