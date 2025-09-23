@component('admin.layouts.content')

    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">جزئیات سفارش مشتری</h3>
                    <div class="card-tools d-flex">
                        <a href="{{ route('client_orders.index') }}" class="btn btn-outline-primary btn-sm m-1">
                            بازگشت به لیست
                        </a>
                        <form action="{{ route('client_orders.destroy', $client_order->id) }}" method="POST" class="m-1">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟')" class="btn btn-outline-danger btn-sm">
                                حذف سفارش
                            </button>
                        </form>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>آیدی سفارش:</strong> {{ $client_order->id }}
                        </div>
                        <div class="col-md-6">
                           <strong>تاریخ ثبت:</strong> {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->created_at)->format('Y/m/d H:i') }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>نام مشتری:</strong> {{ $client_order->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>نام شرکت:</strong> {{ $client_order->company_name ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>شماره تلفن:</strong> {{ $client_order->phone_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>نام محصول:</strong> {{ $client_order->product_name }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>مقدار/حجم:</strong> {{ $client_order->volume ?? '-' }}
                        </div>
                        <div class="col-md-6">
                            <strong>توضیحات:</strong> {{ $client_order->description ?? '-' }}
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
