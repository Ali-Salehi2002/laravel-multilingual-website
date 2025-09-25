@component('admin.layouts.content')
<div class="admin-dashboard container my-4">

    <h4 class="mb-4 text-center fw-bold">مدیریت پنل</h4>

    <div class="row g-4">

        {{-- داشبورد --}}
        <div class="col-6 col-md-4">
            <a href="{{ url('admin') }}" class="dashboard-btn">
                <div class="icon-block bg-primary">
                    <i data-feather="sliders"></i>
                    <span>داشبورد</span>
                </div>
            </a>
        </div>

        {{-- فرصت های فروش --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('sales.index') }}" class="dashboard-btn">
                <div class="icon-block bg-success">
                    <i data-feather="shopping-cart"></i>
                    <span>فرصت های فروش</span>
                </div>
            </a>
        </div>

        {{-- سفارشات مشتریان --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('client_orders.index') }}" class="dashboard-btn">
                <div class="icon-block bg-warning">
                    <i data-feather="file-text"></i>
                    <span>سفارشات مشتریان</span>
                </div>
            </a>
        </div>

        {{-- محصولات فرصت‌های فروش --}}
        <div class="col-6 col-md-4">
            <a href="{{ route('sale.products.index') }}" class="dashboard-btn">
                <div class="icon-block bg-info">
                    <i data-feather="package"></i>
                    <span>محصولات فروش</span>
                </div>
            </a>
        </div>

        {{-- مقالات --}}
        <div class="col-6 col-md-4">
            <a href="{{ url('admin/blogs') }}" class="dashboard-btn">
                <div class="icon-block bg-danger">
                    <i data-feather="book"></i>
                    <span>مقالات</span>
                </div>
            </a>
        </div>

    </div>
</div>


@endcomponent