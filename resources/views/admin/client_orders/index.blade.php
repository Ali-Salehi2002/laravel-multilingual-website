@component('admin.layouts.content')

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">سفارشات مشتریان</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">
                    <table class="table table-hover text-center">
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
                                    <td class="d-flex justify-content-center">
                                        <a href="{{ route('client_orders.show', $order->id) }}" class="btn btn-sm btn-secondary m-1">نمایش</a>
                                        @can('delete-client_orders')
                                            <form action="{{ route('client_orders.destroy', $order->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟')" class="btn btn-sm btn-danger m-1">
                                                    حذف
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    {{ $orders->links() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
