@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card shadow-sm rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title mb-2">جزئیات سفارش مشتری</h3>
                <div class="card-tools d-flex flex-wrap gap-1">
                    <a href="{{ route('client_orders.index') }}" class="btn btn-outline-primary btn-sm">بازگشت به لیست</a>
                </div>
            </div>

            <div class="card-body">
                <!-- Basic Info -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>آیدی سفارش:</strong> {{ $client_order->id }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>تاریخ ثبت:</strong> {{ \Morilog\Jalali\Jalalian::fromDateTime($client_order->created_at)->format('Y/m/d H:i') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>نام مشتری:</strong> {{ $client_order->name }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>نام شرکت:</strong> {{ $client_order->company_name ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>شماره تلفن:</strong> {{ $client_order->phone_number }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>نام محصول:</strong> {{ $client_order->product_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>مقدار/حجم:</strong> {{ $client_order->volume ?? '-' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>توضیحات:</strong> {{ $client_order->description ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
