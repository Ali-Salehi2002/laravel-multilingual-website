@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مقالات']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">مقالات</h3>

                    <div class="card-tools d-flex">
           
                        <div class="btn-group-sm">
                                <a href="{{ route('blogs.create') }}" class="btn btn-outline-dark m-2">ایجاد مقاله جدید</a>                           
                        </div>
                    </div>
                </div>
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
                                        <a href="/blog/{{ $blog->id }}" class="btn btn-sm btn-secondary  m-1" target="blank">نمایش</a>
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
                <!-- /.card-body -->
                <div class="card-footer">
                    {{ $blogs->render() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
