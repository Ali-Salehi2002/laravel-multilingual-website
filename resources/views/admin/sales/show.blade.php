@component('admin.layouts.content')
<div class="container py-3" dir="rtl">
    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h3 class="fw-bold text-dark mb-0">فرصت‌های فروش</h3>
        <div class="btn-group btn-group-compact">
            <a href="{{ url('admin') }}" class="btn btn-outline-dark">
                <i class="bi bi-house-door me-1"></i> داشبورد
            </a>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> ایجاد فرصت
            </a>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-list-ul me-1"></i> لیست فرصت‌ها
            </a>
        </div>
    </div>
 
    @if ($errors->any())
    <div class="alert alert-danger mb-3 no-print" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Main Report Content -->
    <div class="sales-report">
        <!-- Report Header -->
        <div class="report-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="report-title">گزارش فرصت فروش</h1>
                    <div class="report-subtitle">شناسه: <strong>#{{ $sale->id }}</strong></div>
                </div>
                <div class="text-white">
                    <div class="mb-1">تاریخ گزارش: {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}</div>
                    @php
                    $results = [
                        'sold' => ['label' => 'فروش موفق', 'cls' => 'success'],
                        'lost' => ['label' => 'از دست رفته', 'cls' => 'danger']
                    ];
                    $status = $results[$sale->final_result] ?? ['label' => 'فعال', 'cls' => 'primary'];
                    @endphp
                    <span class="badge bg-light text-{{ $status['cls'] }} fs-6">وضعیت: {{ $status['label'] }}</span>
                </div>
            </div>
        </div>
        
        <!-- Report Body -->
        <div class="p-3">
            <!-- Company Information -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-building me-2"></i> اطلاعات شرکت
                </div>
                <div class="info-row">
                    <div class="info-label">نام شرکت:</div>
                    <div class="info-value">{{ $sale->company_name ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">آدرس:</div>
                    <div class="info-value">{{ $sale->address ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">مسئولین مرتبط:</div>
                    <div class="info-value">
                        @if($sale->responsibles->count())
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($sale->responsibles as $responsible)
                            <span class="badge bg-light text-dark p-2 d-flex align-items-center">
                                {{ $responsible->responsible_name ?? '-' }} - {{ $responsible->phone ?? '-' }}
                                <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank"
                                   class="btn btn-xs btn-outline-primary ms-2 py-0 px-1">
                                   <i class="bi bi-printer"></i>
                                </a>
                            </span>
                            @endforeach
                        </div>
                        @else
                        -
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">تاریخ مذاکره اولیه:</div>
                    <div class="info-value">
                        {{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">تاریخ پیگیری بعدی:</div>
                    <div class="info-value">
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
            </div>
            
            <!-- Products Information -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-box-seam me-2"></i> محصولات پیشنهادی
                </div>
                <div class="table-responsive">
                    <table class="table products-table">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>نام محصول</th>
                                <th width="12%">نوع حجم</th>
                                <th width="12%">مقدار</th>
                                <th width="15%">قیمت واحد</th>
                                <th width="15%">جمع جزء</th>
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
                            <tr class="table-active">
                                <td colspan="5" class="text-end fw-bold">جمع کل پیشنهاد:</td>
                                <td class="fw-bold">{{ number_format($sale->products->sum(fn($p)=>($p->volume ?? 0)*($p->unit_price ?? 0))) }} تومان</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Negotiation Details -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-chat-dots me-2"></i> جزئیات مذاکره
                </div>
                <div class="info-row">
                    <div class="info-label">نحوه شروع مذاکره:</div>
                    <div class="info-value">{{ $sale->negotiation_start ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">خلاصه مذاکره:</div>
                    <div class="info-value">
                        <p class="mb-0">{{ $sale->main_negotiation ?? '-' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Follow-ups -->
            <div class="info-card">
                <div class="info-card-title">
                    <i class="bi bi-arrow-repeat me-2"></i> تاریخچه پیگیری‌ها
                </div>
                @forelse($sale->followups as $f)
                <div class="followup-item">
                    <div class="followup-date">
                        <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
                        @if($f->next_followup_date)
                         - پیگیری بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>
                        @endif
                    </div>
                    <div>{{ $f->followup_text }}</div>
                </div>
                @empty
                <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
                @endforelse
            </div>
            
            <!-- Final Result -->
            <div class="info-card text-center">
                <div class="info-card-title">نتیجه نهایی</div>
                <div class="my-2">
                    @php
                    $results = ['sold' => ['label' => 'فروش موفق', 'cls' => 'success'], 'lost' => ['label' => 'از دست رفته', 'cls' => 'danger']];
                    @endphp
                    <span class="badge result-badge bg-{{ $results[$sale->final_result]['cls'] ?? 'secondary' }}">
                        {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>
@endcomponent