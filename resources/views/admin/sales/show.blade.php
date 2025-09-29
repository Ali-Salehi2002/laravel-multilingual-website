@component('admin.layouts.content')

<!-- Redesigned Sales Report - RTL, Bootstrap 5 + custom CSS
     - Professional report look
     - RTL layout
     - Responsive: two-column desktop, single-column mobile
     - Products remain a table on mobile (scrollable if needed) as requested
     - Print-friendly rules (hides quick actions on print)
-->

<div class="container-fluid report-container py-3" dir="rtl">

    <!-- Header -->
    <div class="report-header mb-3 d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
        <div class="me-2">
            <h1 class="report-title mb-0">جزئیات فرصت فروش</h1>
            <div class="report-sub mt-1">آیدی فرصت: <strong class="text-dark">#{{ $sale->id }}</strong></div>
        </div>

        <div class="quick-actions ms-md-auto d-flex align-items-center gap-2 no-print">
            <a href="{{ url('admin') }}" class="btn btn-outline-dark btn-sm">داشبورد</a>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-primary btn-sm">لیست فرصت‌ها</a>
            <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">ایجاد فرصت</a>
            <a href="#" onclick="window.print()" class="btn btn-outline-secondary btn-sm">چاپ صفحه</a>
        </div>
    </div>

    <!-- Top row: Company + Responsible -->
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <div class="info-card h-100">
                <h5>اطلاعات اولیه</h5>
                <dl class="row meta-row mb-0 small">
                    <dt class="col-4">نام شرکت</dt>
                    <dd class="col-8">{{ $sale->company_name ?? '-' }}</dd>

                    <dt class="col-4">آدرس</dt>
                    <dd class="col-8">{{ $sale->address ?? '-' }}</dd>

                    <dt class="col-4">تاریخ مذاکره اولیه</dt>
                    <dd class="col-8">{{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}</dd>

                    <dt class="col-4">تاریخ پیگیری بعدی</dt>
                    <dd class="col-8">
                        @php
                            $latestFollowupDate = $sale->followups->max('next_followup_date') ?? null;
                        @endphp
                        {{ $latestFollowupDate 
                            ? \Morilog\Jalali\Jalalian::fromDateTime($latestFollowupDate)->format('Y/m/d') 
                            : ($sale->next_negotiation_date 
                                ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') 
                                : '-') }}
                    </dd>
                </dl>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="info-card h-100">
                <h5>مسئولین</h5>
                @if($sale->responsibles->count())
                    <ul class="list-group list-group-flush small">
                        @foreach($sale->responsibles as $responsible)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-2">
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $responsible->responsible_name ?? '-' }}</span>
                                    <small class="text-muted">{{ $responsible->phone ?? '-' }}</small>
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank" class="btn btn-outline-primary btn-sm">چاپ نامه</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small mb-0">هیچ مسئول ثبت نشده است.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Products (must remain a table even on mobile) -->
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body p-3">
            <h5 class="mb-2">محصولات</h5>

            <div class="products-wrapper">
                <table class="table table-sm table-striped table-products mb-0 text-end small align-middle">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">محصول</th>
                            <th scope="col">نوع</th>
                            <th scope="col">حجم</th>
                            <th scope="col">قیمت واحد</th>
                            <th scope="col">مجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->products as $i => $p)
                        <tr>
                            <td class="text-muted">{{ $i+1 }}</td>
                            <td style="min-width:180px">{{ $p->product->name }}</td>
                            <td>{{ $p->volume_type == 'estimated_volume' ? 'برآوردی' : 'اعلامی مشتری' }}</td>
                            <td>{{ $p->volume ?? '-' }}</td>
                            <td class="currency">{{ $p->unit_price ? number_format($p->unit_price) . ' تومان' : '-' }}</td>
                            <td class="currency">{{ number_format(($p->volume ?? 0) * ($p->unit_price ?? 0)) }} تومان</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">تعداد آیتم‌ها: <strong>{{ $sale->products->count() }}</strong></div>
                <div class="totals fw-bold">جمع کل: {{ number_format($sale->products->sum(fn($p)=>($p->volume ?? 0)*($p->unit_price ?? 0))) }} تومان</div>
            </div>
        </div>
    </div>

    <!-- Negotiation and Followups -->
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <div class="info-card h-100">
                <h5>مذاکره</h5>
                <p class="mb-1 small"><strong>نحوه شروع:</strong> {{ $sale->negotiation_start ?? '-' }}</p>
                <p class="mb-0 small"><strong>خلاصه مذاکره:</strong> {{ $sale->main_negotiation ?? '-' }}</p>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="info-card h-100">
                <h5>پیگیری‌ها</h5>
                @forelse($sale->followups as $f)
                    <div class="mb-2 followup-item small">
                        <div class="text-muted mb-1">
                            تاریخ: <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
                            @if($f->next_followup_date) | پیگیری بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>@endif
                        </div>
                        <p class="mb-0">{{ $f->followup_text }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0 small">هیچ پیگیری‌ای ثبت نشده است.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Final Result -->
    <div class="text-center mb-2">
        @php
            $results = [
                'sold' => ['label' => 'فروش', 'cls' => 'success'],
                'lost' => ['label' => 'فرصت از دست رفته', 'cls' => 'danger']
            ];
        @endphp

        <span class="badge bg-{{ $results[$sale->final_result]['cls'] ?? 'secondary' }} result-badge">
            {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
        </span>
    </div>

</div>

@endcomponent
