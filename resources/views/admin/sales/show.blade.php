@component('admin.layouts.content')


<div class="sales-root" dir="rtl" aria-labelledby="sales-title">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش جدید
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <div class="card sales-card">
          <div class="card-body sales-card-body">

            <header class="sales-header mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
              <div>
                <h1 id="sales-title" class="sales-title mb-3">جزئیات فرصت فروش</h1>
                <div class="sales-meta text-muted">آیدی فرصت: <strong>#{{ $sale->id }}</strong></div>
              </div>

              <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">بازگشت</a>
                <a href="{{ route('sales.edit', $sale) }}" class="btn btn-primary btn-sm">ویرایش</a>
              </div>
            </header>

            <!-- Full-width sections: use generous spacing and readable typography -->

            <section class="sales-section sales-section--spacious mb-4">
              <h2 class="sales-section__title">اطلاعات اولیه</h2>

              <div class="sales-grid">
                <div class="sales-kv">
                  <div class="sales-kv__k">نام شرکت</div>
                  <div class="sales-kv__v">{{ $sale->company_name ?? '-' }}</div>
                </div>

                <div class="sales-kv">
                  <div class="sales-kv__k">نام مسئول</div>
                  <div class="sales-kv__v">{{ $sale->responsible_name ?? '-' }}</div>
                </div>

                <div class="sales-kv">
                  <div class="sales-kv__k">آدرس</div>
                  <div class="sales-kv__v">{{ $sale->address ?? '-' }}</div>
                </div>

                <div class="sales-kv">
                  <div class="sales-kv__k">شماره تماس</div>
                  <div class="sales-kv__v sales-num">{{ $sale->phone ?? '-' }}</div>
                </div>

                <div class="sales-kv">
                  <div class="sales-kv__k">تاریخ مذاکره</div>
                  <div class="sales-kv__v">{{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}</div>
                </div>

                <div class="sales-kv">
                  <div class="sales-kv__k">تاریخ مذاکره بعدی</div>
                  <div class="sales-kv__v">{{ $sale->next_negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->next_negotiation_date)->format('Y/m/d') : '-' }}</div>
                </div>

              </div>
            </section>

            <section class="sales-section sales-section--spacious mb-5">
              <h2 class="sales-section__title">محصولات</h2>

              <div class="sales-products-wrapper">
                <table class="table sales-table">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>محصول</th>
                      <th>نوع برآوردی</th>
                      <th>حجم </th>
                      <th>قیمت واحد</th>
                      <th>مجموع</th>
                    </tr>
                  </thead>
                  <tbody>
                  @php
                      $volumeTypes = [
                          'estimated_volume' => 'برآوردی',
                          'client_volume' => 'اعلامی مشتری'
                      ];
                  @endphp
                    @foreach($sale->products as $i => $p)
                      <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>{{ $p->product->name }}</td>
                        <td class="sales-num"> {{ $volumeTypes[$p->volume_type] ?? '-' }}</td>
                        <td class="sales-num">{{ $p->volume ?? '-' }}</td>
                        <td class="sales-num">{{ $p->unit_price ? number_format($p->unit_price) . ' تومان' : '-' }}</td>
                        <td class="sales-num">{{ number_format(($p->volume ?? 0) * ($p->unit_price ?? 0)) }} تومان</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>

                <div class="sales-total-row d-flex justify-content-center align-items-center">
                  <div class="sales-total__label mx-3 text-muted">جمع کل </div>
                  <div class="sales-total__value">{{ number_format($sale->products->sum(fn($p) => ($p->volume ?? 0) * ($p->unit_price ?? 0))) }} تومان</div>
                </div>

              </div>
            </section>

            <section class="sales-section sales-section--spacious mb-4">
              <h2 class="sales-section__title">مذاکره</h2>
              <div class="row">
                <div class="sales-note col-5">
                  <div class="sales-note__label">نحوه شروع مذاکره</div>
                  <div class="sales-note__text">{{ $sale->negotiation_start ?? '-' }}</div>
                </div>
                <div class="col-2">
                </div>
                <div class="sales-note col-5">
                  <div class="sales-note__label">مذاکره اصلی</div>
                  <div class="sales-note__text">{{ $sale->main_negotiation ?? '-' }}</div>
                </div>
              </div>
            </section>

            <section class="sales-section sales-section--spacious mb-5">
              <h2 class="sales-section__title">پیگیری‌ها</h2>

            @if($sale->followups->count())
              <div class="sales-followups">
                @foreach($sale->followups as $i => $f)
                  <article class="sales-followup" data-followup>
                    <div class="d-flex align-items-start gap-3">

                      <!-- Index circle -->
                      <div class="sales-followup__idx">{{ $i + 1 }}</div>

                      <!-- Follow-up content -->
                      <div class="flex-grow-1">

                        <!-- Dates -->
                        <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                          <div class="small text-muted">
                            تاریخ پیگیری: 
                            <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
                          </div>
                          @if($f->next_followup_date)
                            <div class="small text-muted mt-1 mt-md-0">
                              پیگیری بعدی: 
                              <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong>
                            </div>
                          @endif
                        </div>

                        <!-- Follow-up text -->
                        <div class="sales-followup__text" data-followup-text>
                          {{ $f->followup_text }}
                        </div>

                        <!-- Toggle -->
                        <div class="mt-2">
                          <button type="button" class="btn btn-link btn-sm p-0 sales-followup__toggle" aria-expanded="false" data-followup-toggle>
                            نمایش بیشتر
                          </button>
                        </div>

                      </div>
                    </div>
                  </article>
                @endforeach
              </div>
            @else
              <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
            @endif


            </section>

            <section class="sales-section sales-section--spacious mb-4 d-flex justify-content-between align-items-center">
              <h2 class="sales-section__title mb-0">نتیجه نهایی</h2>

              @php
                $results = [
                    'sold' => ['label' => 'فروش', 'cls' => 'sales-badge--success'],
                    'lost' => ['label' => 'فرصت از دست رفته', 'cls' => 'sales-badge--danger'],
                ];
              @endphp

              <div>
                <span class="sales-badge {{ $results[$sale->final_result]['cls'] ?? 'sales-badge--neutral' }}">{{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}</span>
              </div>
            </section>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  function isOverflowing(el) { return el.scrollHeight > el.clientHeight + 1; }

  function initFollowups() {
    document.querySelectorAll('[data-followup]').forEach(li => {
      const text = li.querySelector('[data-followup-text]');
      const btn  = li.querySelector('[data-followup-toggle]');
      if (!text || !btn) return;
      requestAnimationFrame(() => {
        if (isOverflowing(text)) {
          btn.style.display = '';
          btn.setAttribute('aria-hidden', 'false');
        } else {
          btn.style.display = 'none';
          btn.setAttribute('aria-hidden', 'true');
          li.classList.remove('sales-followup--expanded');
          btn.setAttribute('aria-expanded', 'false');
          btn.textContent = 'نمایش بیشتر';
        }
      });
    });
  }

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-followup-toggle]');
    if (!btn) return;
    const li = btn.closest('[data-followup]');
    if (!li) return;
    const text = li.querySelector('[data-followup-text]');
    const expanded = li.classList.toggle('sales-followup--expanded');
    btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    btn.textContent = expanded ? 'نمایش کمتر' : 'نمایش بیشتر';
    if (expanded) li.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }, false);

  window.addEventListener('DOMContentLoaded', initFollowups);
  window.addEventListener('load', initFollowups);
  window.addEventListener('resize', function () { setTimeout(initFollowups, 120); });
})();
</script>

@endcomponent
