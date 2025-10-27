@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'سطل بازیافت']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">بازیابی اطلاعات</h3>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی مقاله</th>
                                <th> زمان باقی مانده </th>
                                <th>تیتر مقاله</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>{{ $blog->recyclebincountdown }}</td>
                                    <td>{{ $blog->title }}</td>
                                    <td>
                                        <a href="{{ url('admin/recyclebin/blog' , $blog->id) }}" class="btn btn-sm btn-primary  m-1">بازیابی</a>
                                        <a onclick="return confirm('آیا اطمینان دارید ؟')" href="{{ url('admin/recyclebin/blogdelete' , $blog->id) }}" class="btn btn-sm btn-danger  m-1">حذف</a>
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
                                <th> زمان باقی مانده</th>
                                <th>تیتر محصول</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->recyclebincountdown }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>
                                        <a href="{{ url('admin/recyclebin/product' , $product->id) }}" class="btn btn-sm btn-primary  m-1">بازیابی</a>
                                        <a onclick="return confirm('آیا اطمینان دارید ؟')" href="{{ url('admin/recyclebin/productdelete' , $product->id) }}" class="btn btn-sm btn-danger  m-1">حذف</a>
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
                                <th> زمان باقی مانده</th>
                                <th>تیتر پروژه</th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($projects as $project)
                                <tr>
                                    <td>{{ $project->id }}</td>
                                    <td>{{ $project->recyclebincountdown }}</td>
                                    <td>{{ $project->title }}</td>
                                    <td>
                                        <a href="{{ url('admin/recyclebin/project' , $project->id) }}" class="btn btn-sm btn-primary  m-1">بازیابی</a>
                                        <a onclick="return confirm('آیا اطمینان دارید ؟')" href="{{ url('admin/recyclebin/projectdelete' , $project->id) }}" class="btn btn-sm btn-danger  m-1">حذف</a>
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
