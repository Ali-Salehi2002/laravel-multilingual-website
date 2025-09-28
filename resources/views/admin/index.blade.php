@component('admin.layouts.content')
<div class="admin-dashboard container my-4">


    <div class="row text-center g-4">

    @can('view-sales')
        {{-- فرصت های فروش --}}
        <div class="col-4">
            <a href="{{ route('sales.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-success">
                    <i data-feather="shopping-cart"></i>
                </div>
                <div class="icon-text">فرصت‌های فروش</div>
            </a>
        </div>
    @endcan

    @can('show-client_orders')
        {{-- سفارشات مشتریان --}}
        <div class="col-4">
            <a href="{{ route('client_orders.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-warning">
                    <i data-feather="file-text"></i>
                </div>
                <div class="icon-text">سفارشات</div>
            </a>
        </div>
    @endcan

    @can('view-daily_reports')
        {{-- گزارش‌های روزانه --}}
        <div class="col-4">
            <a href="{{ route('daily-reports.index') }}" class="dashboard-icon">
                <div class="icon-circle bg-primary">
                    <i data-feather="file"></i>
                </div>
                <div class="icon-text">گزارش‌های روزانه</div>
            </a>
        </div>
    @endcan

    </div>
</div>

@endcomponent