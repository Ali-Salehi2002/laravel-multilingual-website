@component('admin.layouts.content')

@php
    $isEdit = (bool) $customer->id;
    $formAction = $isEdit ? route('daily.customers.update', $customer->id) : route('daily.customers.store');
@endphp

<div class="row">
    <div class="col-lg-12" dir="rtl">
        @if ($errors->any())
            <div class="bg-danger text-light p-2 rounded mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-success text-light p-2 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">{{ $isEdit ? 'ویرایش مشتری' : 'مشتری جدید' }}</h3>
            </div>

            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="card-body">
                    <div class="form-group">
                        <label for="name" class="col-form-label m-2">نام</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="نام را وارد کنید" value="{{ old('name', $customer->name) }}">
                    </div>

                    <div class="form-group">
                        <label for="phone" class="col-form-label m-2">تلفن</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="شماره تلفن" value="{{ old('phone', $customer->phone) }}">
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">{{ $isEdit ? 'بروزرسانی' : 'ثبت' }}</button>
                    <a href="{{ route('daily.customers.index') }}" class="btn btn-secondary mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
