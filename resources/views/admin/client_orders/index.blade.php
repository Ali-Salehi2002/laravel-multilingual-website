@component('admin.layouts.content')
<div class="row" dir="rtl"> 
    <div class="col-12">
        <div class="modern-card">
            <div class="modern-card__header">
                <div class="d-flex flex-column align-items-center gap-3">
                    <!-- Title -->
                    <h3 class="modern-card__title">سفارشات مشتریان</h3>
                </div>
            </div>

            <!-- Table -->
            <div class="modern-table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>نام مشتری</th>
                            <th>نام شرکت</th>
                            <th>شماره تلفن</th>
                            <th>تاریخ ثبت</th>
                            <th>اقدامات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->company_name ?? '-' }}</td>
                                <td>{{ $order->phone_number }}</td>
                                <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('client_orders.show', $order->id) }}" class="btn btn-primary btn-sm btn-modern">نمایش</a>
                                        @can('concrete-workshop.marketing-sales.client-orders.delete')
                                            <form action="{{ route('client_orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟')" class="btn btn-danger btn-sm btn-modern">
                                                    حذف
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="modern-pagination">
                <div class="modern-pagination__nav">
                    <a 
                        href="{{ $orders->previousPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ $orders->onFirstPage() ? 'disabled' : '' }}"
                    >
                        قبلی
                    </a>
                    <a 
                        href="{{ $orders->nextPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ !$orders->hasMorePages() ? 'disabled' : '' }}"
                    >
                        بعدی
                    </a>
                </div>
                <div class="modern-pagination__info">
                    صفحه {{ $orders->currentPage() }} از {{ $orders->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endcomponent