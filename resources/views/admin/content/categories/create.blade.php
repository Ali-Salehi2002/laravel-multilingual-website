@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'دسته بندی ها', 'url' => route('categories.index')],
    ['label' => 'ایجاد دسته بندی']
]])

    <div class="row">
        <div class="col-lg-12">
            <div class="card" dir="rtl">
                <div class="card-header">
                    <h3 class="card-title">فرم ایجاد دسته</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label">نام دسته</label>
                            <input type="text" name="title" class="form-control" id="inputEmail3" placeholder="نام دسته را وارد کنید" value="{{ old('title') }}">
                        </div>
                        @if(request('parent'))
                            @php
                                $parent = \App\Models\Category::find(request('parent'))
                            @endphp
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-2 control-label"> نام دسته مرتبط </label>
                              <input type="text" class="form-control" disabled value="{{ $parent->name }}">
                              <input type="hidden" name="parent" value="{{ $parent->id }}">
                            </div>
                        @endif
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">ثبت دسته</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-danger float-left">لغو</a>
                    </div>
                    <!-- /.card-footer -->
                </form>
            </div>
        </div>
    </div>

@endcomponent
