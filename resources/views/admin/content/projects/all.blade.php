@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'پروژه ها']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">پروژه ها</h3>

                    <div class="card-tools d-flex">
           
                        <div class="btn-group-sm">
                                <a href="{{ route('projects.create') }}" class="btn btn-outline-dark m-2">ایجاد پروژه جدید</a>                           
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی پروژه</th>
                                <th>تیتر پروژه</th>
                                <th> وضعیت</th>
                                <th> پین </th>
                                <th>اقدامات</th>
                            </tr>
                            @foreach($projects as $project)
                                <tr>
                                    <td>{{ $project->id }}</td>
                                    <td>{{ $project->title }}</td>
                                    <td>@if($project->active) <span class="text-success">فعال</span> @else <span class="text-danger">غیر فعال</span>@endif</td>
                                    <td>@if($project->pin) بله @else خیر @endif</td>
                                    <td>
                                        <a href="{{ route('projects.edit' , $project->id) }}" class="btn btn-sm btn-primary  m-1">ویرایش</a>
                                        <a href="/projects/{{ $project->id }}" class="btn btn-sm btn-secondary  m-1" target="blank">نمایش</a>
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
                <div class="card-footer">
                    {{ $projects->render() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
