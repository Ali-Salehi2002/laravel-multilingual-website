@component('admin.layouts.content')

<div class="row">
    <div class="col-lg-12" dir="rtl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">جزئیات فرصت فروش</h3>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary float-left">بازگشت</a>
            </div>

            <div class="card-body">
                <!-- Basic Information -->
                <h4>اطلاعات اولیه</h4>
                <table class="table table-bordered">
                    <tr>
                        <th>نام شرکت</th>
                        <td>{{ $sale->company_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>نام مسئول</th>
                        <td>{{ $sale->responsible_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>آدرس</th>
                        <td>{{ $sale->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>شماره تماس</th>
                        <td>{{ $sale->phone ?? '-' }}</td>
                    </tr>
                </table>

                <!-- Products -->
                <h4 class="mt-4">محصولات</h4>
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>محصول درخواستی</th>
                            <th>حجم برآوردی</th>
                            <th>حجم اعلامی مشتری</th>
                            <th>قیمت واحد</th>
                            <th>مجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $product->requested_product }}</td>
                                <td>{{ $product->estimated_volume ?? '-' }}</td>
                                <td>{{ $product->client_volume ?? '-' }}</td>
                                <td>{{ number_format($product->unit_price) }} تومان</td>
                                <td>{{ number_format(($product->estimated_volume ?? 0) * ($product->unit_price ?? 0)) }} تومان</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Total Price -->
                <div class="alert alert-info mt-3">
                    <strong>جمع کل:</strong> {{ number_format($sale->products->sum(fn($p) => ($p->estimated_volume ?? 0) * ($p->unit_price ?? 0))) }} تومان
                </div>

                <!-- Negotiation -->
                <h4 class="mt-4">مذاکرات</h4>
                <table class="table table-bordered">
                    <tr>
                        <th>نحوه شروع مذاکره</th>
                        <td>{{ $sale->negotiation_start ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>مذاکره اصلی</th>
                        <td>{{ $sale->main_negotiation ?? '-' }}</td>
                    </tr>
                </table>

                <!-- Followups -->
                <h4 class="mt-4">پیگیری‌ها</h4>
                    @if($sale->followups->count())
                        <ul class="list-group">
                            @foreach($sale->followups as $index => $followup)
                                <li class="list-group-item">
                                    {{ $index + 1 }}. {{ $followup->followup_text }} 
                                    <small class="text-muted">({{ $followup->created_at->format('Y-m-d H:i') }})</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">پیگیری‌ای ثبت نشده است.</p>
                    @endif


                <!-- Final Result -->
                <h4 class="mt-4">نتیجه نهایی</h4>
                @php
                    $results = [
                        'sold' => ['label' => 'فروش', 'class' => 'text-success'],
                        'lost' => ['label' => 'از دست رفته', 'class' => 'text-danger'],
                    ];
                @endphp
                <span class="{{ $results[$sale->final_result]['class'] ?? 'text-muted' }}">
                    {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
                </span>
            </div>
        </div>
    </div>
</div>

@endcomponent
