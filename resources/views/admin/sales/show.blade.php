@component('admin.layouts.content')
    <div class="container-fluid py-2" dir="rtl">
        <!-- Header Section -->
        <div class="card mb-2 no-print">
            <div class="card-header text-center py-2">
                <div class="d-flex flex-column align-items-center gap-2">
                    <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>
                    <div class="d-flex flex-wrap justify-content-center gap-1">
                        <a href="{{ url('admin') }}" class="btn btn-outline-dark btn-sm px-3 rounded-pill">
                            <i class="bi bi-house-door me-1"></i> داشبورد
                        </a>
                        <a href="{{ route('sales.create') }}" 
                           class="btn btn-primary btn-sm px-3 rounded-pill">
                           <i class="bi bi-plus-circle me-1"></i> ایجاد فرصت فروش 
                        </a>
                        <a href="{{ route('sales.index') }}" 
                           class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                           <i class="bi bi-list-ul me-1"></i> لیست فرصت فروش
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                            <i class="bi bi-printer me-1"></i> چاپ
                        </button>
                    </div>
                </div> 
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-2 no-print" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Print Header (only visible when printing) -->
        <div class="print-only text-center mb-2">
            <h4>گزارش فرصت فروش</h4>
            <p class="text-muted small">تاریخ تهیه گزارش: {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}</p>
            <hr class="my-1">
        </div>

        <!-- Main Content -->
        <div class="sales-report compact-view">
            <!-- Header Info -->
            <div class="compact-section mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="fw-bold mb-0">جزئیات فرصت فروش</h5>
                    <span class="text-muted small">آیدی: <strong>#{{ $sale->id }}</strong></span>
                </div>
                
                <div class="row g-2">
                    <div class="col-sm-6">
                        <span class="compact-label">نام شرکت:</span> {{ $sale->company_name ?? '-' }}
                    </div>
                    <div class="col-sm-6">
                        <span class="compact-label">آدرس:</span> {{ $sale->address ?? '-' }}
                    </div>

                    <div class="col-sm-6">
                        <span class="compact-label">مسئولین:</span>
                        @if($sale->responsibles->count())
                            <div class="mt-1">
                                @foreach($sale->responsibles as $responsible)
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="small">
                                            <strong>{{ $responsible->responsible_name ?? '-' }}</strong>: {{ $responsible->phone ?? '-' }}
                                        </div>
                                        <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank"
                                           class="btn btn-xs btn-outline-primary py-0 px-1">
                                           <i class="bi bi-printer"></i>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            -
                        @endif
                    </div>

                    <div class="col-sm-3">
                        <span class="compact-label">تاریخ مذاکره اولیه:</span> 
                        <div class="small">
                            {{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <span class="compact-label">تاریخ پیگیری بعدی:</span> 
                        <div class="small">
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
            </div>

            <!-- Products Section -->
            <div class="compact-section mb-2">
                <h6 class="compact-title">محصولات</h6>
                <div class="table-responsive">
                    <table class="table table-sm compact-table">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>محصول</th>
                                <th width="12%">نوع</th>
                                <th width="12%">حجم</th>
                                <th width="15%">قیمت واحد</th>
                                <th width="15%">مجموع</th>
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
            </div>

            <!-- Negotiation Section -->
            <div class="compact-section mb-2">
                <h6 class="compact-title">مذاکره</h6>
                <div class="row">
                    <div class="col-md-6 mb-1">
                        <span class="compact-label">نحوه شروع:</span> {{ $sale->negotiation_start ?? '-' }}
                    </div>
                    <div class="col-md-12 mt-1">
                        <span class="compact-label">خلاصه:</span>
                        <p class="mt-1 small">{{ $sale->main_negotiation ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Followups Section -->
            <div class="compact-section mb-2">
                <h6 class="compact-title">پیگیری‌ها</h6>
                @forelse($sale->followups as $f)
                    <div class="compact-followup">
                        <div class="small text-muted mb-0">
                            تاریخ: <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
                            @if($f->next_followup_date)
                                | بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>
                            @endif
                        </div>
                        <div class="small">{{ $f->followup_text }}</div>
                    </div>
                @empty
                    <p class="text-muted small">هیچ پیگیری‌ای ثبت نشده است.</p>
                @endforelse
            </div>

            <!-- Result Section -->
            <div class="compact-section text-center">
                <h6 class="compact-title">نتیجه نهایی</h6>
                @php
                  $results=['sold'=>['label'=>'فروش','cls'=>'success'],'lost'=>['label'=>'از دست رفته','cls'=>'danger']];
                @endphp
                <span class="badge compact-result bg-{{ $results[$sale->final_result]['cls'] ?? 'secondary' }}">
                    {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
                </span>
            </div>
        </div>
    </div>

@endcomponent