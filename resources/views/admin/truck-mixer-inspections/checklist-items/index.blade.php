@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="modern-card">
            <div class="modern-card__header text-center">
                <h3 class="modern-card__title">مدیریت موارد چک‌لیست بازرسی</h3>
                <div class="modern-card__actions mt-2">
                    @can('initial-information.checklist-items.create')
                        <a href="{{ route('inspection-checklist-items.create') }}" class="btn btn-primary btn-modern btn-lg px-4">
                            افزودن مورد جدید
                        </a>
                    @endcan
                </div>
            </div>

            <div class="modern-table-container">
                <table class="modern-table align-middle text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>شماره مورد</th>
                            <th>عنوان مورد</th>
                            <th>وضعیت</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->item_number }}</td>
                                <td class="text-start">{{ $item->item_title }}</td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success">فعال</span>
                                    @else
                                        <span class="badge bg-danger">غیرفعال</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @can('initial-information.checklist-items.edit')
                                        <a href="{{ route('inspection-checklist-items.edit', $item->id) }}" class="btn btn-secondary btn-sm btn-modern">ویرایش</a>
                                    @endcan
                                    @can('initial-information.checklist-items.delete')
                                        <form action="{{ route('inspection-checklist-items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا از حذف این مورد اطمینان دارید؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-modern">حذف</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-3">هیچ موردی ثبت نشده است.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a href="{{ $items->previousPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $items->onFirstPage() ? 'disabled' : '' }}">قبلی</a>
                    <a href="{{ $items->nextPageUrl() }}" class="btn btn-sm btn-outline-primary {{ !$items->hasMorePages() ? 'disabled' : '' }}">بعدی</a>
                </div>
                <div class="modern-pagination__info">
                    صفحه {{ $items->currentPage() }} از {{ $items->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
