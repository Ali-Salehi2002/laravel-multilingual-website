@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'پیش فرض ها']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">پیش فرض ها</h3>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی مقاله</th>
                                <th>تیتر مقاله</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>{{ $blog->title }}</td>
                                    <td>
                                    <a href="{{ route('blogs.edit' , $blog->id) }}" class="btn btn-sm btn-primary  m-1">ویرایش</a>
                                    <a href="{{  url('admin/preview/blog' , $blog->id) }}" class="btn btn-sm btn-success  m-1">فعال سازی</a>
                                    <form action="{{ route('blogs.destroy' , $blog->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('آیا از حذف این مقاله اطمینان دارید ؟')" type="submit" class="btn btn-sm btn-danger m-1">حذف</button>
                                    </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی محصول</th>
                                <th>تیتر محصول</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>
                                    <a href="{{ route('products.edit' , $product->id) }}" class="btn btn-sm btn-primary  m-1">ویرایش</a>
                                    <a href="{{ url('admin/preview/product' , $product->id) }}" class="btn btn-sm btn-success  m-1">فعال سازی</a>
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
                <div class="card-body table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی پروژه</th>
                                <th>تیتر پروژه</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($projects as $project)
                                <tr>
                                    <td>{{ $project->id }}</td>
                                    <td>{{ $project->title }}</td>
                                    <td>
                                    <a href="{{ route('projects.edit' , $project->id) }}" class="btn btn-sm btn-primary  m-1">ویرایش</a>
                                    <a href="{{ url('admin/preview/project' , $project->id) }}" class="btn btn-sm btn-success  m-1">فعال سازی</a>
                                    <form action="{{ route('projects.destroy' , $project->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('آیا از حذف این پروژه اطمینان دارید ؟')" type="submit" class="btn btn-sm btn-danger m-1">حذف</button>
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
