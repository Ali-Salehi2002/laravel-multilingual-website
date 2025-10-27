@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'محصولات']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">محصولات</h3>

                    <div class="card-tools d-flex">
           
                        <div class="btn-group-sm">
                                <a href="{{ route('products.create') }}" class="btn btn-outline-dark m-2">ایجاد محصول جدید</a>                           
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی محصول</th>
                                <th>نام محصول</th>
                                <th>تعداد بازدید</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{ $product->view_count }}</td>
                                    <td>
                                        <a href="{{ route('products.edit' , $product->id) }}" class="btn btn-sm btn-primary  m-1">ویرایش</a>
                                        <a href="/products/{{ $product->id }}" class="btn btn-sm btn-secondary  m-1" target="blank">نمایش</a>                                       
                                        <form action="{{ route('products.destroy' , $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('آیا از حذف این محصول اطمینان دارید ؟')" type="submit" class="btn btn-sm btn-danger m-1">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    {{ $products->render() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
