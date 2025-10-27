@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'دسته بندی ها']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">دسته بندی ها</h3>

                    <div class="card-tools d-flex">
           
                        <div class="btn-group-sm">
                                <a href="{{ route('categories.create') }}" class="btn btn-outline-dark m-2">ایجاد دسته جدید</a>                           
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    @include('admin.layouts.categories-group' , ['categories' => $categories])
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
