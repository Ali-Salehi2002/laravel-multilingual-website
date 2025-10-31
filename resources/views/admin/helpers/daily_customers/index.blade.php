@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">مشتریان روزانه</h3>

                @can('initial-information.daily-customers.create')
                <div class="card-tools d-flex">
                    <div class="btn-group-sm">
                        <button id="toggleCreateForm" class="btn btn-outline-dark m-2">ایجاد مشتری جدید</button>                           
                    </div>
                </div>
                @endcan
            </div>
            <!-- Search Form -->
            <div class="card-body">
                <form action="{{ route('daily-customers.index') }}" method="GET" class="d-flex align-items-end gap-2">
                    <div class="flex-grow-1">
                        <label for="search" class="form-label">جستجو</label>
                        <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="نام یا نام شرکت را وارد کنید">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary mt-4">جستجو</button>
                    </div>
                </form>
            </div>

            <!-- Inline Create Form (hidden by default) -->
            <div class="card-body" id="createForm" style="display:none;">
                <form action="{{ route('daily-customers.store') }}" method="POST">
                    @csrf
                    <div class="row">

                        {{-- ID (optional, for manual assignment) --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="id" class="col-form-label m-2">کد تفضیلی</label>
                                <input type="number" name="id" id="id" class="form-control" placeholder="شناسه مشتری (اختیاری)">
                            </div>
                        </div>

                        {{-- Company Name --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="company_name" class="col-form-label m-2">مشتری</label>
                                <input type="text" name="company_name" id="company_name" class="form-control" placeholder="نام شرکت" required>
                            </div>
                        </div>

                        {{-- Responsible Name --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="name" class="col-form-label m-2">نام مسئول</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="نام را وارد کنید" >
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="col-lg-4 mt-3">
                            <div class="form-group">
                                <label for="phone" class="col-form-label m-2">تلفن</label>
                                <input type="text" name="phone" id="phone" class="form-control" placeholder="شماره تلفن">
                            </div>
                        </div>

                    </div>

                    <div class="mt-2 d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">ثبت مشتری</button>
                        <button type="button" id="cancelCreate" class="btn btn-secondary mx-2">لغو</button>
                    </div>
                </form>
            </div>


            <!-- /.card-header -->
            <div class="card-body table-responsive p-2">
               <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>کد تفضیلی</th>
                            <th> مشتری </th>
                            <th>نام مسئول</th>
                            <th>تلفن</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->company_name ?: '-' }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone ?: '-' }}</td>
                                <td>
                                @can('initial-information.daily-customers.edit')
                                    <a href="{{ route('daily-customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> ویرایش
                                    </a>
                                @endcan
                                @can('initial-information.daily-customers.delete')
                                    <form action="{{ route('daily-customers.destroy', $customer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('آیا مطمئن هستید که می‌خواهید این مشتری را حذف کنید؟');">
                                            <i class="bi bi-trash"></i> حذف
                                        </button>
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

<!-- JS to toggle create form -->
<script>
    document.getElementById('toggleCreateForm').addEventListener('click', function () {
        const form = document.getElementById('createForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    });

    document.getElementById('cancelCreate').addEventListener('click', function () {
        document.getElementById('createForm').style.display = 'none';
    });
</script>

@endcomponent
