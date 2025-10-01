@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])
<div class="container my-4" dir="rtl">
    <div class="row text-center g-4">

        {{-- Products --}}
        <div class="col-4">
            <a href="{{ route('sale.products.index') }}" class="text-decoration-none">
                <div class="app-icon-circle mb-2 bg-primary text-white d-flex align-items-center justify-content-center" style="width:80px;height:80px;border-radius:50%;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>
                <div class="small">محصولات فرصت فروش</div>
            </a>
        </div>

        {{-- Clients --}}
        <div class="col-4">
            <a href="{{ route('daily.customers.index') }}" class="text-decoration-none">
                <div class="app-icon-circle mb-2 bg-success text-white d-flex align-items-center justify-content-center" style="width:80px;height:80px;border-radius:50%;">
                    <i class="bi bi-people fs-2"></i>
                </div>
                <div class="small">مشتریان</div>
            </a>
        </div>

        {{-- Add more helpers here later --}}

    </div>
</div>
@endcomponent
