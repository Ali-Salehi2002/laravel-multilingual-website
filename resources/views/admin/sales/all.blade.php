@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">فروش‌ها</h3>

                <div class="card-tools d-flex">
                    <div class="btn-group-sm">
                        <a href="{{ route('sales.create')}}" class="btn btn-outline-dark m-2">ایجاد فروش جدید</a>                           
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-2">
                <table class="table table-hover text-center">
                    <tbody>
                        <tr>
                            <th>آیدی</th>
                            <th>نام شرکت</th>
                            <th>مبلغ قرارداد</th>
                            <th>نتیجه</th>
                            <th>اقدامات</th>
                        </tr>
                        
                        {{-- نمونه داده شماره ۱ --}}
                        <tr>
                            <td>1</td>
                            <td>شرکت توسعه ایرانیان</td>
                            <td>250,000,000 تومان</td>
                            <td><span class="text-success">فروش</span></td>
                            <td>
                                {{-- <a href="{{ route('sales.show')}}" class="btn btn-sm btn-primary m-1">نمایش</a>
                                <a href="{{ route('sales.edit')}}" class="btn btn-sm btn-secondary m-1">ویرایش</a> --}}
                                <button onclick="return confirm('آیا از حذف این فروش اطمینان دارید ؟')" class="btn btn-sm btn-danger m-1">حذف</button>
                            </td>
                        </tr>

                        {{-- نمونه داده شماره ۲ --}}
                        <tr>
                            <td>2</td>
                            <td>شرکت آسمان سازه</td>
                            <td>480,000,000 تومان</td>
                            <td><span class="text-danger"> از دست رفته </span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-primary m-1">نمایش</a>
                                <a href="#" class="btn btn-sm btn-secondary m-1">ویرایش</a>
                                <button onclick="return confirm('آیا از حذف این فروش اطمینان دارید ؟')" class="btn btn-sm btn-danger m-1">حذف</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@endcomponent
