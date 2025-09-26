@component('admin.layouts.content')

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
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                        </div>
                    </div>
                </div>
            </div>

<div class="sales-sheet" dir="rtl">

  <!-- Header -->
  <header class="sales-sheet__header">
    <div>
      <h1 class="sales-sheet__title">جزئیات فرصت فروش</h1>
      <p class="sales-sheet__meta">آیدی فرصت: <strong>#{{ $sale->id }}</strong></p>
    </div>
  </header>

  <!-- Info -->
  <section class="sales-block">
      <h2 class="sales-block__title">اطلاعات اولیه</h2>
      <dl class="sales-dl">
          <div>
              <dt>نام شرکت</dt>
              <dd>{{ $sale->company_name ?? '-' }}</dd>
          </div>

          <div>
            <dt>مسئولین</dt>
                @if($sale->responsibles->count())
                    <ul>
                        @foreach($sale->responsibles as $responsible)
                            <li>
                                {{ $responsible->responsible_name ?? '-' }} :  {{ $responsible->phone ?? '-' }}
                                <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}"
                                  target="_blank"
                                  class="btn btn-sm btn-outline-primary ms-2">
                                    چاپ نامه
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    -
                @endif
            </dd>
        </div>


          <div>
              <dt>آدرس</dt>
              <dd>{{ $sale->address ?? '-' }}</dd>
          </div>

          <div>
              <dt>تاریخ مذاکره اولیه</dt>
              <dd>
                  {{ $sale->negotiation_date 
                      ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') 
                      : '-' }}
              </dd>
          </div>

          <div>
              <dt>تاریخ پیگیری بعدی</dt>
              <dd>
                  @php
                      $latestFollowupDate = $sale->followups
                          ? $sale->followups->max('next_followup_date')
                          : null;
                  @endphp

                  {{ $latestFollowupDate 
                      ? \Morilog\Jalali\Jalalian::fromDateTime($latestFollowupDate)->format('Y/m/d') 
                      : ($sale->next_negotiation_date 
                          ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') 
                          : '-') }}
              </dd>
          </div>
      </dl>
  </section>

  <!-- Products -->
  <section class="sales-block">
    <h2 class="sales-block__title">محصولات</h2>

    <!-- Mobile stacked version -->
    <div class="sales-products-cards">
      @foreach($sale->products as $i => $p)
        <div class="sales-product-card">
          <div><span>محصول:</span> <strong>{{ $p->product->name }}</strong></div>
          <div><span>نوع:</span> {{ $p->volume_type == 'estimated_volume' ? 'برآوردی' : 'اعلامی مشتری' }}</div>
          <div><span>حجم:</span> {{ $p->volume ?? '-' }}</div>
          <div><span>قیمت واحد:</span> {{ $p->unit_price ? number_format($p->unit_price).' تومان' : '-' }}</div>
          <div><span>مجموع:</span> {{ number_format(($p->volume ?? 0)*($p->unit_price ?? 0)) }} تومان</div>
        </div>
      @endforeach
    </div>

    <!-- Desktop table -->
    <table class="sales-table">
      <thead>
        <tr>
          <th>#</th><th>محصول</th><th>نوع برآوردی</th><th>حجم</th><th>قیمت واحد</th><th>مجموع</th>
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
    </table>

    <p class="sales-total">جمع کل: <strong>{{ number_format($sale->products->sum(fn($p)=>($p->volume ?? 0)*($p->unit_price ?? 0))) }} تومان</strong></p>
  </section>

  <!-- Negotiation -->
  <section class="sales-block">
    <h2 class="sales-block__title">مذاکره</h2>
    <div class="sales-cols">
      <div><h3>نحوه شروع</h3><p>{{ $sale->negotiation_start ?? '-' }}</p></div>
      <div><h3> خلاصه مذاکره </h3><p>{{ $sale->main_negotiation ?? '-' }}</p></div>
    </div>
  </section>

  <!-- Followups -->
  <section class="sales-block">
    <h2 class="sales-block__title">پیگیری‌ها</h2>
    @forelse($sale->followups as $i=>$f)
      <div class="sales-followup">
        <div class="small text-muted">
          تاریخ: <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
          @if($f->next_followup_date) | پیگیری بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>@endif
        </div>
        <p>{{ $f->followup_text }}</p>
      </div>
    @empty
      <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
    @endforelse
  </section>

  <!-- Result -->
  <section class="sales-block text-center">
    <h2 class="sales-block__title">نتیجه نهایی</h2>
    @php
      $results=['sold'=>['label'=>'فروش','cls'=>'success'],'lost'=>['label'=>'فرصت از دست رفته','cls'=>'danger']];
    @endphp
    <span class="sales-badge {{ $results[$sale->final_result]['cls'] ?? 'neutral' }}">
      {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
    </span>
  </section>

</div>

@endcomponent
