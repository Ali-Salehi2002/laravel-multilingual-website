@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-lg-12">
        <div class="modern-card">
            <div class="modern-card__header text-center">
                <h3 class="modern-card__title">جزئیات چک‌لیست بازرسی</h3>
            </div>

            <div class="modern-card__body p-4">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <strong>ماشین:</strong> {{ $truckMixerInspection->machinery->name ?? '---' }}
                    </div>
                    <div class="col-md-4">
                        <strong>تاریخ بازرسی:</strong> {{ \Morilog\Jalali\Jalalian::fromDateTime($truckMixerInspection->inspection_date)->format('Y/m/d') }}
                    </div>
                    <div class="col-md-4">
                        <strong>ثبت کننده:</strong> {{ $truckMixerInspection->user->name ?? '---' }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>عنوان مورد</th>
                                <th>وضعیت</th>
                                <th>توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($truckMixerInspection->items as $item)
                                <tr>
                                    <td>{{ $item->checklistItem->item_number ?? '-' }}</td>
                                    <td class="text-start">{{ $item->checklistItem->item_title ?? '-' }}</td>
                                    <td>
                                        @if($item->is_checked)
                                            <span class="badge bg-success">تایید</span>
                                        @else
                                            <span class="badge bg-danger">رد</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->description ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modern-card__footer d-flex justify-content-end p-3 border-top">
                <a href="{{ route('truck-mixer-inspections.edit', $truckMixerInspection->id) }}" class="btn btn-warning btn-modern mx-2">ویرایش</a>
                <a href="{{ route('truck-mixer-inspections.index') }}" class="btn btn-secondary btn-modern">بازگشت</a>
            </div>
        </div>
    </div>
</div>

@endcomponent
