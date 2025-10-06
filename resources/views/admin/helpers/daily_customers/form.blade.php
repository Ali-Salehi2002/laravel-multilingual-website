@component('admin.layouts.content', ['title' => 'ویرایش مشتری'])

<div class="row" dir="rtl">
    <div class="col-lg-12">
        {{-- نمایش خطاها --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- پیام موفقیت --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h3 class="card-title mb-0">ویرایش مشتری</h3>
            </div>

            <form action="{{ route('daily-customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row g-3">
                        
                        <div class="col-lg-4">
                            <label for="id" class="form-label"> کد تفضیلی </label>
                            <input type="number" name="id" id="id" class="form-control"
                                placeholder="شناسه مشتری"
                                value="{{ old('id', $customer->id) }}" required>
                        </div>

                        {{-- مشتری --}}
                        <div class="col-lg-4">
                            <label for="company_name" class="form-label">مشتری</label>
                            <input type="text" name="company_name" id="company_name" class="form-control"
                                   placeholder="نام شرکت"
                                   value="{{ old('company_name', $customer->company_name) }}">
                        </div>

                        {{-- نام مسئول --}}
                        <div class="col-lg-4">
                            <label for="name" class="form-label">نام مسئول</label>
                            <input type="text" name="name" id="name" class="form-control"
                                   placeholder="نام را وارد کنید" required
                                   value="{{ old('name', $customer->name) }}">
                        </div>

                        {{-- شماره تلفن --}}
                        <div class="col-lg-4">
                            <label for="phone" class="form-label">تلفن</label>
                            <input type="text" name="phone" id="phone" class="form-control"
                                   placeholder="شماره تلفن"
                                   value="{{ old('phone', $customer->phone) }}">
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">بروزرسانی</button>
                    <a href="{{ route('daily-customers.index') }}" class="btn btn-secondary mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
