@component('admin.layouts.content')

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
    </div>

    <div class="col-lg-12">
        <div class="card" dir="rtl">
            <div class="card-header">
                <h3 class="card-title">محصول جدید برای فرصت فروش</h3>
            </div>

            <form action="{{ route('sale.products.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="name" class="col-form-label m-2">نام محصول</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="نام محصول را وارد کنید" value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label for="price" class="col-form-label m-2">قیمت (تومان)</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="قیمت محصول را وارد کنید" value="{{ old('price') }}">
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">ثبت محصول</button>
                    <a href="{{ route('sale.products.index') }}" class="btn btn-secondary mx-2">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent
