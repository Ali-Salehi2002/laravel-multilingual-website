@component('admin.layouts.content')

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card shadow-sm rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title mb-2">جزئیات فرصت فروش</h3>
                <div class="card-tools d-flex flex-wrap gap-1">
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-primary btn-sm">بازگشت به لیست</a>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">ایجاد فرصت</a>
                </div>
            </div>

            <div class="card-body">
                <!-- Info Rows -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2"><strong>آیدی فرصت:</strong> #{{ $sale->id }}</div>
                    <div class="col-md-6 mb-2"><strong>تاریخ گزارش:</strong> {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2"><strong>نام شرکت:</strong> {{ $sale->company_name ?? '-' }}</div>
                    <div class="col-md-6 mb-2"><strong>آدرس:</strong> {{ $sale->address ?? '-' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>مسئولین مرتبط:</strong>
                        @if($sale->responsibles->count())
                            @foreach($sale->responsibles as $responsible)
                                <div class="mb-1">
                                    {{ $responsible->responsible_name ?? '-' }} - {{ $responsible->phone ?? '-' }}
                                    <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank" class="btn btn-xs btn-outline-primary ms-2 py-0 px-1">
                                        <i data-feather="printer"></i>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            -
                        @endif
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>وضعیت:</strong>
                        @php
                            $results = [
                                'sold' => ['label' => 'فروش موفق', 'cls' => 'success'],
                                'lost' => ['label' => 'از دست رفته', 'cls' => 'danger']
                            ];
                            $status = $results[$sale->final_result] ?? ['label' => 'در حال پیگیری', 'cls' => 'primary'];
                        @endphp
                        <span class="badge bg-{{ $status['cls'] }}">{{ $status['label'] }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>تاریخ مذاکره اولیه:</strong>
                        {{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>تاریخ پیگیری بعدی:</strong>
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

                <!-- Products Table -->
                <div class="mb-4">
                    <strong>محصولات پیشنهادی:</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>نام محصول</th>
                                    <th>نوع حجم</th>
                                    <th>مقدار</th>
                                    <th>قیمت واحد</th>
                                    <th>جمع جزء</th>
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
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <strong>نحوه شروع مذاکره:</strong>
                        <div>{{ $sale->negotiation_start ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>خلاصه مذاکره:</strong>
                        <div>{{ $sale->main_negotiation ?? '-' }}</div>
                    </div>
                </div>

                <!-- Follow-ups -->
                <div class="mb-3">
                    <strong>تاریخچه پیگیری‌ها:</strong>
                    @forelse($sale->followups as $f)
                        <div class="border p-2 mb-2 rounded">
                            <div><strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong></div>
                            <div>{{ $f->followup_text }}</div>
                            @if($f->next_followup_date)
                                <small class="text-muted">پیگیری بعدی: {{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</small>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
