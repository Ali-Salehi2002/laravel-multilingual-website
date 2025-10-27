@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرم های استخدام']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">لیست فرم های استخدام</h3>

                    <div class="card-tools d-flex">
                        <div class="btn-group-sm">
                            <a href="{{  url('/export')  }}" class="btn btn-outline-dark m-2"> گرفتن خروجی exel </a>                           
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>آیدی فرم</th>
                                <th>نام</th>
                                <th> مدرک </th>
                                <th>رشته</th>
                                <th>تاریخ شروع همکاری</th>
                                <th> اقدامات </th>
                            </tr>
                            @foreach($recruitments as $recruitment)
                                <tr>
                                    <td>{{ $recruitment->id }}</td>
                                    <td>{{ $recruitment->name }}</td>
                                    <td>{{ $recruitment->degree }}</td>
                                    <td>{{ $recruitment->fildofstudy }}</td>
                                    <td>{{ $recruitment->startingdateyear }}/{{ $recruitment->startingdatemonth }}</td>
                                    <td>
                                        <a href="/admin/recruitment/{{ $recruitment->id }}" class="btn btn-sm btn-primary  m-1">مشاهده</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    {{ $recruitments->render() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
