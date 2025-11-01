@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-lg-12">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 rounded mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="modern-card">
            <div class="modern-card__header text-center">
                <h3 class="modern-card__title">ویرایش چک‌لیست بازرسی</h3>
            </div>

            <form action="{{ route('truck-mixer-inspections.update', $truckMixerInspection->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modern-card__body p-4">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <strong>ماشین:</strong> {{ $truckMixerInspection->machinery->name ?? '---' }}
                        </div>
                        <div class="col-md-4">
                            <strong>تاریخ بازرسی:</strong>
                            <input type="date" name="inspection_date" class="form-control"
                                   value="{{ old('inspection_date', $truckMixerInspection->inspection_date) }}">
                        </div>
                        <div class="col-md-4">
                            <strong>بازرس:</strong> {{ $truckMixerInspection->user->name ?? '---' }}
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="modern-table align-middle text-center">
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
                                            <input type="hidden" name="items[{{ $item->id }}][is_checked]" value="0">
                                            <input type="checkbox" name="items[{{ $item->id }}][is_checked]" value="1" {{ $item->is_checked ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            <textarea name="items[{{ $item->id }}][description]" class="form-control" rows="1">{{ $item->description }}</textarea>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modern-card__footer d-flex justify-content-end p-3 border-top">
                    <button type="submit" class="btn btn-success btn-modern px-4">ذخیره تغییرات</button>
                    <a href="{{ route('truck-mixer-inspections.show', $truckMixerInspection->id) }}" class="btn btn-secondary btn-modern mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
