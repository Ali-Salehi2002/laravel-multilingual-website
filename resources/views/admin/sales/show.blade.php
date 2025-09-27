@component('admin.layouts.content')

    <div class="col-lg-12" dir="rtl">
          <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                           <!-- Global quick links -->
                            <a href="{{ url('admin') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill">
                                داشبورد
                            </a>
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @if ($errors->any())
                <div class="bg-danger text-light p-2 rounded">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    </div>

<div class="sales-sheet container-fluid" dir="rtl">

    <!-- Header -->
    <div class="section-header d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">جزئیات فرصت فروش</h5>
        <span class="text-muted">آیدی: <strong>#{{ $sale->id }}</strong></span>
    </div>

    <!-- Info -->
    <section class="section-block">
        <h6 class="section-title">اطلاعات اولیه</h6>
        <div class="row g-3">
            <div class="col-md-6"><span class="label">نام شرکت:</span> {{ $sale->company_name ?? '-' }}</div>
            <div class="col-md-6"><span class="label">آدرس:</span> {{ $sale->address ?? '-' }}</div>

            <div class="col-md-6">
                <span class="label">مسئولین:</span>
                @if($sale->responsibles->count())
                    <ul class="responsible-list">
                        @foreach($sale->responsibles as $responsible)
                            <li>
                                {{ $responsible->responsible_name ?? '-' }}: {{ $responsible->phone ?? '-' }}
                                <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank"
                                   class="btn btn-xs btn-outline-primary">چاپ نامه</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    -
                @endif
            </div>

            <div class="col-md-3"><span class="label">تاریخ مذاکره اولیه:</span> 
                {{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}
            </div>

            <div class="col-md-3"><span class="label">تاریخ پیگیری بعدی:</span> 
                @php
                    $latestFollowupDate = $sale->followups ? $sale->followups->max('next_followup_date') : null;
                @endphp
                {{ $latestFollowupDate 
                    ? \Morilog\Jalali\Jalalian::fromDateTime($latestFollowupDate)->format('Y/m/d') 
                    : ($sale->next_negotiation_date 
                        ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') 
                        : '-') }}
            </div>
        </div>
    </section>

    <!-- Products -->
    <section class="section-block">
        <h6 class="section-title">محصولات</h6>
        <div class="table-responsive">
            <table class="table custom-table text-center align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>محصول</th>
                        <th>نوع</th>
                        <th>حجم</th>
                        <th>قیمت واحد</th>
                        <th>مجموع</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->products as $i => $p)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $p->product->name }}</td>
                            <td>{{ $p->volume_type == 'estimated_volume' ? 'برآوردی' : 'اعلامی مشتری' }}</td>
                            <td>{{ $p->volume ?? '-' }}</td>
                            <td>{{ $p->unit_price ? number_format($p->unit_price).' تومان' : '-' }}</td>
                            <td>{{ number_format(($p->volume ?? 0)*($p->unit_price ?? 0)) }} تومان</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">جمع کل:</td>
                        <td>{{ number_format($sale->products->sum(fn($p)=>($p->volume ?? 0)*($p->unit_price ?? 0))) }} تومان</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- Negotiation -->
    <section class="section-block">
        <h6 class="section-title">مذاکره</h6>
        <div class="row">
            <div class="col-md-6"><span class="label">نحوه شروع:</span> {{ $sale->negotiation_start ?? '-' }}</div>
            <div class="col-md-6"><span class="label">خلاصه:</span> {{ $sale->main_negotiation ?? '-' }}</div>
        </div>
    </section>

    <!-- Followups -->
    <section class="section-block">
        <h6 class="section-title">پیگیری‌ها</h6>
        @forelse($sale->followups as $f)
            <div class="followup-card">
                <div class="small text-muted mb-1">
                    تاریخ: <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
                    @if($f->next_followup_date)
                        | بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>
                    @endif
                </div>
                <div>{{ $f->followup_text }}</div>
            </div>
        @empty
            <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
        @endforelse
    </section>

    <!-- Result -->
    <section class="section-block text-center">
        <h6 class="section-title">نتیجه نهایی</h6>
        @php
          $results=['sold'=>['label'=>'فروش','cls'=>'success'],'lost'=>['label'=>'از دست رفته','cls'=>'danger']];
        @endphp
        <span class="badge result-badge bg-{{ $results[$sale->final_result]['cls'] ?? 'secondary' }}">
            {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
        </span>
    </section>

</div>

@endcomponent