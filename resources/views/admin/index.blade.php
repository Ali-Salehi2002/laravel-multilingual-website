@component('admin.layouts.content')
<div class="admin-dashboard container my-4">

    <h4 class="mb-4 text-center fw-bold">مدیریت پنل</h4>

    <div class="row text-center g-4">

        {{-- داشبورد --}}
        <div class="col-4 col-6 col-md-4">
            <a href="{{ url('admin') }}" class="dashboard-icon">
                <div class="icon-circle bg-primary">
                    <i data-feather="sliders"></i>
                </div>
                <div class="icon-text">داشبورد</div>
            </a>
        </div>

        {{-- فرصت های فروش --}}
        <div class="col-4 col-6 col-md-4">
            <a href="{{ route('sales.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-success">
                    <i data-feather="shopping-cart"></i>
                </div>
                <div class="icon-text">فرصت‌های فروش</div>
            </a>
        </div>

        {{-- سفارشات مشتریان --}}
        <div class="col-4 col-6 col-md-4">
            <a href="{{ route('client_orders.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-warning">
                    <i data-feather="file-text"></i>
                </div>
                <div class="icon-text">سفارشات</div>
            </a>
        </div>

        {{-- محصولات فروش --}}
        <div class="col-4 col-6 col-md-4">
            <a href="{{ route('sale.products.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-info">
                    <i data-feather="package"></i>
                </div>
                <div class="icon-text">محصولات</div>
            </a>
        </div>

        {{-- مقالات --}}
        <div class="col-4 col-6 col-md-4">
            <a href="{{ url('admin/blogs') }}" class="dashboard-icon">
                <div class="icon-circle bg-danger">
                    <i data-feather="book"></i>
                </div>
                <div class="icon-text">مقالات</div>
            </a>
        </div>

    </div>
</div>

@endcomponent