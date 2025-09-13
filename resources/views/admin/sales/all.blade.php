@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">فرصت های فروش</h3>

                <div class="btn-group btn-group-sm">
                    <a href="{{ route('sales.index') }}" 
                    class="mx-2 btn btn-outline-dark {{ request('final_result') == null ? 'active' : '' }}">
                        درحال مذاکره
                    </a>
                    <a href="{{ route('sales.index', ['final_result' => 'lost']) }}" 
                    class="mx-2 btn btn-outline-danger {{ request('final_result') == 'lost' ? 'active' : '' }}">
                        فرصت از دست رفته
                    </a>
                    <a href="{{ route('sales.index', ['final_result' => 'sold']) }}" 
                    class="mx-2 btn btn-outline-success {{ request('final_result') == 'sold' ? 'active' : '' }}">
                        منجر به فروش
                    </a>
                </div>


                    <!-- Create Sale Button -->
                    <div class="btn-group-sm">
                        <a href="{{ route('sales.create')}}" class="btn btn-primary m-2">ایجاد فرصت فروش جدید</a>                           
                    </div>
                </div>
            </div>
            <!-- /.card-header -->

            <div class="card-body table-responsive p-2">
               <table class="table table-hover text-center">
                    <thead>
                        <th>آیدی</th>
                        <th>نام شرکت</th>
                        <th>شماره تماس</th>
                        <th>ثبت کننده</th>
                        <th>مرحله مذاکره</th>
                        <th>تاریخ اقدام بعدی</th>
                        <th>اقدامات</th>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td>{{ $sale->id }}</td>
                                <td>{{ $sale->company_name }}</td>
                                <td>{{ $sale->phone ?? '-' }}</td>
                                <td>{{ $sale->user->name ?? 'نامشخص' }}</td>
                                <td>{{ $sale->followUps->count() === 0 ? 'مذاکره اولیه' : 'پیگیری ' . $sale->followUps->count() }}</td>
                                <td>
                                    @php
                                        $nextFollowUp = $sale->followUps->sortByDesc('followup_date')->last();
                                    @endphp

                                    @if($nextFollowUp)
                                        {{ \Morilog\Jalali\Jalalian::fromDateTime($nextFollowUp->next_followup_date)->format('Y/m/d') }}
                                    @elseif($sale->next_negotiation_date)
                                        {{ \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') }}
                                    @else
                                        بیگیری
                                    @endif
                                </td> 
                                <td>
                                    <a href="{{ route('followups.create', ['sale' => $sale->id]) }}" class="btn btn-sm btn-info m-1">افزودن پیگیری</a>
                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-primary m-1">نمایش</a>
                                    <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-sm btn-secondary m-1">ویرایش</a>
                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('آیا از حذف این فروش اطمینان دارید ؟')" class="btn btn-sm btn-danger m-1">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
                 <div class="card-footer">
                    {{ $sales->withQueryString()->render() }}
                </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@endcomponent
