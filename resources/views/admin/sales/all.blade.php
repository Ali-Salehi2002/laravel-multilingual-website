@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فرصت های فروش</h3>

                <div class="card-tools d-flex">
                    <div class="btn-group-sm">
                        <a href="{{ route('sales.create')}}" class="btn btn-outline-dark m-2">ایجاد فرصت فروش جدید</a>                           
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-2">
               <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>نام شرکت</th>
                            <th>مبلغ قرارداد</th>
                            <th>نتیجه</th>
                            <th>ثبت کننده</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td>{{ $sale->id }}</td>
                                <td>{{ $sale->company_name }}</td>
                                <td>{{ number_format($sale->total_price) }} تومان</td>
                                <td>
                                @if($sale->final_result === 'sold')
                                        <span class="text-success">فروش</span>
                                    @elseif($sale->final_result === 'lost')
                                        <span class="text-danger">از دست رفته</span>
                                    @else
                                        <span class="text-muted">نامشخص</span>
                                    @endif
                                </td>
                                 <td>{{ $sale->user->name ?? 'نامشخص' }}</td> 
                                <td>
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
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@endcomponent
