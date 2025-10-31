@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">محصولات برای فرصت فروش</h3>

                <div class="card-tools d-flex">
                    <div class="btn-group-sm">
                        @can('initial-information.sales-opportunity-products.create')
                            <a href="{{ route('sale.products.create') }}" class="btn btn-outline-dark m-2">ایجاد محصول جدید</a>
                        @endcan
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-2">
               <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>نام محصول</th>
                            <th>قیمت</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ number_format($product->price) }} تومان</td>
                                <td>
                                @can('initial-information.sales-opportunity-products.edit')
                                    <a href="{{ route('sale.products.edit', $product->id) }}" class="btn btn-sm btn-secondary m-1">ویرایش</a>
                                @endcan

                                @can('initial-information.sales-opportunity-products.delete')
                                    <form action="{{ route('sale.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('آیا از حذف این محصول اطمینان دارید ؟')" class="btn btn-sm btn-danger m-1">حذف</button>
                                    </form>
                                @endcan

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
