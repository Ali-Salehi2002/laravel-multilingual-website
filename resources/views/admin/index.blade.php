@component('admin.layouts.content')
<div class="admin-dashboard container my-4">

    <h4 class="mb-4 text-center fw-bold">مدیریت پنل</h4>

    <div class="row g-3">

        {{-- داشبورد --}}
        <div class="col-6 col-md-4">
            <a href="{{ url('admin') }}" class="dashboard-btn">
                <i data-feather="sliders"></i>
                <span>داشبورد</span>
            </a>
        </div>

        {{-- فرصت های فروش --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('sales.index') }}" class="dashboard-btn">
                <div class="icon-circle bg-primary">
                    <i data-feather="shopping-cart"></i>
                </div>
                <span>فرصت های فروش</span>
            </a>
        </div>


        {{-- سفارشات مشتریان --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('client_orders.index') }}" class="dashboard-btn">
                <i data-feather="file-text"></i>
                <span>سفارشات مشتریان</span>
            </a>
        </div>

        {{-- محصولات فرصت‌های فروش --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('sale.products.index') }}" class="dashboard-btn">
                <i data-feather="package"></i>
                <span>محصولات فرصت‌های فروش</span>
            </a>
        </div>

        {{-- مقالات --}}
        <div class="col-6 col-md-4">
            <a href="{{ url('admin/blogs') }}" class="dashboard-btn">
                <i data-feather="book"></i>
                <span>مقالات</span>
            </a>
        </div>

    </div>
</div>

@endcomponent