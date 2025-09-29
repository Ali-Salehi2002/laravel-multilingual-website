@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>  
                        </div>
                    </div>
                </div>
            </div>

            <!-- /.card-header -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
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
                                        <!-- Show button stays visible -->
                                        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-primary btn-sm">
                                            نمایش
                                        </a>

                                        <!-- Minimal dropdown with single icon -->
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary btn-sm p-1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-feather="edit"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('followups.create', ['sale' => $sale->id]) }}">
                                                        افزودن پیگیری
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                               <li>
                                                    <a href="#" class="dropdown-item final-result-option" data-value="lost">
                                                        فرصت از دست رفته
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#" class="dropdown-item final-result-option" data-value="sold">
                                                        منجر به فروش
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('sales.edit', $sale->id) }}">
                                                        ویرایش
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('letter.show', $sale->id) }}" target="_blank">
                                                        <i data-feather="printer"></i> پرینت نامه
                                                    </a>
                                                </li>
                                                @can('delete-sale')
                                                <li>
                                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این مورد حذف شود؟');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            حذف
                                                        </button>
                                                    </form>
                                                </li>
                                                @endcan
                                            </ul>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Reason popup -->
                <div class="card p-3 shadow-sm" id="reasonPopup" style="display:none; position:absolute; z-index:9999;">
                    <form id="reasonForm" action="{{ route('sales.final.update', $sale->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="final_result" id="popup_final_result">

                        <div class="mb-2">
                            <label for="popup_reason">دلیل</label>
                            <select name="reason" id="popup_reason" class="form-control">
                                <option value="">انتخاب دلیل...</option>
                                @foreach($reasons as $reason)
                                    <option value="{{ $reason }}">{{ $reason }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-sm">ثبت</button>
                        <button type="button" class="btn btn-secondary btn-sm" id="cancelReason">انصراف</button>
                    </form>
                </div>

                <div class="card-footer">
                    {{ $sales->withQueryString()->render() }}
                </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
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
                        action: "{{ route('sales.final.update', $sale->id) }}",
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
                        action: "{{ route('sales.final.update', $sale->id) }}",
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
