@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'دسته بندی ها', 'url' => route('categories.index')],
    ['label' => $category->name ?? 'ویرایش'],
    ['label' => 'ویرایش']
]])

    <div class="row">
        <div class="col-lg-12">
            <div class="card" dir="rtl">
                <div class="card-header">
                    <h3 class="card-title">فرم ویرایش دسته</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" action="{{ route('categories.update' , $category->id) }}" method="POST">
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label">نام دسته</label>
                            <input type="text" name="title" class="form-control" id="inputEmail3" placeholder="نام دسته را وارد کنید" value="{{ old('title' , $category->name) }}">
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">ویرایش دسته</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-danger float-left">لغو</a>
                    </div>
                    <!-- /.card-footer -->
                </form>
            </div>
        </div>
    </div>

@endcomponent
