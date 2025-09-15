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
                            ایجاد فرصت فروش جدید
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

                <div class="table-responsive-stack">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>آیدی</th>
                                <th>نام شرکت</th>
                                <th>شماره تماس</th>
                                <th>ثبت کننده</th>
                                <th>مرحله مذاکره</th>
                                <th>تاریخ اقدام بعدی</th>
                                <th>اقدامات</th>
                            </tr>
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
                                        <a href="{{ route('followups.create', ['sale' => $sale->id]) }}" class="btn btn-info btn-sm">افزودن پیگیری</a>
                                        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-primary btn-sm">نمایش</a>
                                        <a href="{{ route('sales.final', $sale->id) }}" class="btn btn-success btn-sm">ثبت نتیجه نهایی</a>
                                        <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-secondary btn-sm">ویرایش</a>
                                        <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('آیا از حذف این فروش اطمینان دارید ؟')" class="btn btn-danger btn-sm">حذف</button>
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
