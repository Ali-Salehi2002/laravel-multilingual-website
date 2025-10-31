@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="modern-card">
            <div class="modern-card__header">
                <div class="d-flex flex-column align-items-center gap-3">
                    <!-- Title -->
                    <h3 class="modern-card__title">فرصت‌های فروش</h3>

                    <!-- Buttons -->
                    <div class="modern-card__actions">
                        @can('concrete-workshop.marketing-sales.sales-opportunities.create')
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 btn-modern">
                            ایجاد فرصت فروش 
                            </a>
                        @endcan
                    </div>
                </div> 
            </div>

            <!-- Table -->
            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ثبت کننده</th>
                            <th>نام شرکت</th>
                            <th>مرحله مذاکره</th>
                            <th>تاریخ اقدام بعدی</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td>{{ $sale->user->name ?? 'نامشخص' }}</td>
                                <td>{{ $sale->company_name }}</td>
                                <td>{{ $sale->followUps->count() === 0 ? 'مذاکره اولیه' : 'پیگیری ' . $sale->followUps->count() }}</td>
                                <td>
                                    @if($sale->next_action_date)
                                        {{ \Morilog\Jalali\Jalalian::fromDateTime($sale->next_action_date)->format('Y/m/d') }}
                                    @else
                                        بیگیری
                                    @endif
                                </td>
                               <td class="text-nowrap">
                                <div class="action-buttons">
                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-primary btn-sm btn-modern">نمایش</a>
                                    <div class="btn-group dropdown-modern">
                                        <button type="button" class="btn btn-edit" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i data-feather="edit"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @can('concrete-workshop.marketing-sales.sales-opportunities.create')
                                                <li><a class="dropdown-item" href="{{ route('followups.create', ['sale' => $sale->id]) }}">
                                                    <i data-feather="plus" width="16" height="16"></i>
                                                    افزودن پیگیری
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                            @endcan
                                            @can('concrete-workshop.marketing-sales.sales-opportunities.finalize')
                                                <li><a href="#" class="dropdown-item final-result-option" data-value="lost">
                                                    <i data-feather="x-circle" width="16" height="16"></i>
                                                    فرصت از دست رفته
                                                </a></li>
                                                <li><a href="#" class="dropdown-item final-result-option" data-value="sold">
                                                    <i data-feather="check-circle" width="16" height="16"></i>
                                                    منجر به فروش
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                            @endcan
                                            @can('concrete-workshop.marketing-sales.sales-opportunities.edit')
                                                <li><a class="dropdown-item" href="{{ route('sales.edit', $sale->id) }}">
                                                    <i data-feather="edit-2" width="16" height="16"></i>
                                                    ویرایش
                                                </a></li>
                                            @endcan
                                            <li><a class="dropdown-item" href="{{ route('letter.show', $sale->id) }}" target="_blank">
                                                <i data-feather="file-text" width="16" height="16"></i>
                                                نامه همکاری
                                            </a></li>
                                            @can('concrete-workshop.marketing-sales.sales-opportunities.delete')
                                                <li>
                                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این مورد حذف شود؟');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i data-feather="trash-2" width="16" height="16"></i>
                                                            حذف
                                                        </button>
                                                    </form>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a 
                        href="{{ $sales->previousPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ $sales->onFirstPage() ? 'disabled' : '' }}"
                    >
                        قبلی
                    </a>
                    <a 
                        href="{{ $sales->nextPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ !$sales->hasMorePages() ? 'disabled' : '' }}"
                    >
                        بعدی
                    </a>
                </div>
                <div class="modern-pagination__info">
                    صفحه {{ $sales->currentPage() }} از {{ $sales->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {

    $('.final-result-option').on('click', function(e) {
        e.preventDefault();
        const value = $(this).data('value');

        if (value === 'lost') {
            // Prepare the options
            let options = '';
            @foreach($reasons as $reason)
                options += `<option value="{{ $reason }}">{{ $reason }}</option>`;
            @endforeach

            Swal.fire({
                title: 'انتخاب یا وارد کردن دلیل',
                html: `<select id="swal_reason" class="form-control" style="width:100%">
                        <option value="">انتخاب دلیل...</option>
                        ${options}
                       </select>`,
                showCancelButton: true,
                confirmButtonText: 'ثبت',
                cancelButtonText: 'انصراف',
                didOpen: () => {
                    $('#swal_reason').select2({
                        tags: true,
                        placeholder: "انتخاب یا وارد کردن دلیل...",
                        allowClear: true,
                        dropdownParent: $('.swal2-popup')
                    });
                },
                preConfirm: () => {
                    const reason = $('#swal_reason').val();
                    if (!reason) {
                        Swal.showValidationMessage('لطفا یک دلیل انتخاب کنید یا وارد کنید');
                        return false;
                    }
                    return reason;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', {
                        action: "{{ isset($sale) ? route('sales.final.update', $sale->id) : '' }}"
                        method: 'POST'
                    }).append('@csrf')
                      .append($('<input>', { type: 'hidden', name: 'final_result', value: 'lost' }))
                      .append($('<input>', { type: 'hidden', name: 'reason', value: result.value }))
                      .appendTo('body');

                    form.submit();
                }
            });

        } else {
            // Confirm for "sold"
            Swal.fire({
                title: 'تایید',
                text: 'آیا مطمئن هستید که می‌خواهید این فرصت را منجر به فروش کنید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، ثبت کن',
                cancelButtonText: 'لغو'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', {
                        action: "{{ isset($sale) ? route('sales.final.update', $sale->id) : '' }}"
                        method: 'POST'
                    }).append('@csrf')
                      .append($('<input>', { type: 'hidden', name: 'final_result', value: 'sold' }))
                      .appendTo('body');

                    form.submit();
                }
            });
        }
    });

});

</script>
@endcomponent
