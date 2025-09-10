@component('admin.layouts.content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/sales-minimal.css') }}">
@endpush

<div class="sales-root" dir="rtl" aria-labelledby="sales-title">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card sales-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h1 id="sales-title" class="sales-title mb-0">جزئیات فرصت فروش</h1>
          <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">بازگشت</a>
        </div>

        <div class="card-body">
          <!-- Basic info -->
          <div class="sales-section">
            <h2 class="sales-section__title">اطلاعات اولیه</h2>
            <div class="row gy-2">
                <div class="row gy-1">
                <div class="col-md-6">
                    <div class="sales-kv">
                    <span class="sales-kv__k">نام شرکت</span>
                    <span class="sales-kv__dots" aria-hidden="true"></span>
                    <span class="sales-kv__v">{{ $sale->company_name ?? '-' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="sales-kv">
                    <span class="sales-kv__k">نام مسئول</span>
                    <span class="sales-kv__dots" aria-hidden="true"></span>
                    <span class="sales-kv__v">{{ $sale->responsible_name ?? '-' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="sales-kv">
                    <span class="sales-kv__k">آدرس</span>
                    <span class="sales-kv__dots" aria-hidden="true"></span>
                    <span class="sales-kv__v">{{ $sale->address ?? '-' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="sales-kv">
                    <span class="sales-kv__k">شماره تماس</span>
                    <span class="sales-kv__dots" aria-hidden="true"></span>
                    <span class="sales-kv__v sales-num">{{ $sale->phone ?? '-' }}</span>
                    </div>
                </div>
                </div>

            </div>
          </div>

          <!-- Products -->
          <div class="sales-section mt-4">
            <h2 class="sales-section__title">محصولات</h2>
            <div class="table-responsive">
              <table class="table table-borderless sales-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>محصول</th>
                    <th>حجم برآوردی</th>
                    <th>حجم مشتری</th>
                    <th>قیمت واحد</th>
                    <th>مجموع</th>
                  </tr>
                </thead>  
                <tbody>
                  @foreach($sale->products as $i => $p)
                    <tr>
                      <td class="text-muted">{{ $i + 1 }}</td>
                      <td>{{ $p->product->name }}</td>
                      <td class="sales-num">{{ $p->estimated_volume ?? '-' }}</td>
                      <td class="sales-num">{{ $p->client_volume ?? '-' }}</td>
                      <td class="sales-num">{{ number_format($p->unit_price) }} تومان</td>
                      <td class="sales-num">{{ number_format(($p->estimated_volume ?? 0) * ($p->unit_price ?? 0)) }} تومان</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
              <small class="text-muted">محاسبه بر اساس حجم برآوردی</small>
              <div class="sales-total">
                <span class="sales-total__label">جمع کل</span>
                <span class="sales-total__value">
                  {{ number_format($sale->products->sum(fn($p) => ($p->estimated_volume ?? 0) * ($p->unit_price ?? 0))) }} تومان
                </span>
              </div>
            </div>
          </div>

      <!-- Negotiation info -->
      <div class="sales-section mt-4">
          <h2 class="sales-section__title">مذاکره</h2>

          <div class="sales-negotiation mb-3">
              <h5 class="sales-negotiation__label">نحوه شروع مذاکره</h5>
              <p class="sales-negotiation__text">{{ $sale->negotiation_start ?? '-' }}</p>
          </div>

          <div class="sales-negotiation">
              <h5 class="sales-negotiation__label">مذاکره اصلی</h5>
              <p class="sales-negotiation__text">{{ $sale->main_negotiation ?? '-' }}</p>
          </div>
      </div>


     <!-- Followups -->
        <div class="sales-section mt-4">
        <h2 class="sales-section__title">پیگیری‌ها</h2>

        @if($sale->followups->count())
            <ul class="list-unstyled mb-0">
            @foreach($sale->followups as $i => $f)
                <li class="sales-followup" data-followup>
                <span class="sales-followup__idx" aria-hidden="true">{{ $i + 1 }}</span>

                <div class="sales-followup__body">
                    <div class="sales-followup__text" data-followup-text>
                    {{ $f->followup_text }}
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-1">
                    <!-- toggle button (JS will hide it when not needed) -->
                    <button type="button"
                            class="btn btn-link btn-sm p-0 sales-followup__toggle"
                            aria-expanded="false"
                            aria-label="نمایش بیشتر متن پیگیری"
                            data-followup-toggle>
                        نمایش بیشتر
                    </button>

                    <small class="text-muted sales-followup__time" aria-hidden="false">
                        {{ $f->created_at->format('Y-m-d H:i') }}
                    </small>
                    </div>
                </div>
                </li>
            @endforeach
            </ul>
        @else
            <p class="text-muted mb-0">هیچ پیگیری‌ای ثبت نشده است.</p>
        @endif
        </div>

          <!-- Final result -->
        <div class="sales-section mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="sales-section__title mb-0">نتیجه نهایی</h2>

            @php
            $results = [
                'sold' => ['label' => 'فروش', 'cls' => 'sales-badge--success'],
                'lost' => ['label' => 'فرصت از دست رفته', 'cls' => 'sales-badge--danger'],
            ];
            @endphp

            <span class="sales-badge {{ $results[$sale->final_result]['cls'] ?? 'sales-badge--neutral' }}">
            {{ $results[$sale->final_result]['label'] ?? 'نامشخص' }}
            </span>
        </div>
        </div>


        </div>
      </div>
    </div>
  </div>
</div><script>
(function () {
  // Utility: is element overflowing (vertical)
  function isOverflowing(el) {
    return el.scrollHeight > el.clientHeight + 1;
  }

  // Initialize: hide toggles for non-overflowing items
  function initFollowups() {
    document.querySelectorAll('[data-followup]').forEach(li => {
      const text = li.querySelector('[data-followup-text]');
      const btn  = li.querySelector('[data-followup-toggle]');
      if (!text || !btn) return;

      // measure after layout (rAF ensures styles applied)
      requestAnimationFrame(() => {
        if (isOverflowing(text)) {
          btn.style.display = '';            // show
          btn.setAttribute('aria-hidden', 'false');
        } else {
          btn.style.display = 'none';        // hide
          btn.setAttribute('aria-hidden', 'true');
          li.classList.remove('sales-followup--expanded');
          btn.setAttribute('aria-expanded', 'false');
          btn.textContent = 'نمایش بیشتر';
        }
      });
    });
  }

  // Single delegated click handler for toggle buttons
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

  // Init on DOM ready and on resize (debounced)
  let to;
  window.addEventListener('DOMContentLoaded', initFollowups);
  window.addEventListener('load', initFollowups);
  window.addEventListener('resize', function () {
    clearTimeout(to);
    to = setTimeout(initFollowups, 120);
  });
})();
</script>

@endcomponent
