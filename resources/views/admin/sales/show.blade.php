@component('admin.layouts.content')
<div class="card shadow-sm border-0 rounded">
  <div class="card-header bg-white text-center">
    <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
      <a href="{{ url('admin') }}" class="btn btn-outline-dark">داشبورد</a>
      <a href="{{ route('sales.index') }}" class="btn btn-outline-primary">لیست فرصت فروش</a>
      <a href="{{ route('sales.create') }}" class="btn btn-primary">ایجاد فرصت فروش</a>
    </div>
  </div>
</div>

<div class="sales-sheet" dir="rtl" style="padding:1rem;">
  <!-- Sales Header -->
  <header class="mb-4">
    <h1 class="h4">جزئیات فرصت فروش</h1>
    <p class="text-muted">آیدی فرصت: <strong>#{{ $sale->id }}</strong></p>
  </header>

  <!-- Basic Info Section -->
  <section class="sales-block mb-4">
    <h2 class="h5 border-bottom pb-2 mb-3">اطلاعات اولیه</h2>
    <dl class="row">
      <dt class="col-sm-3">نام شرکت</dt>
      <dd class="col-sm-9">{{ $sale->company_name ?? '-' }}</dd>
      <dt class="col-sm-3">مسئولین</dt>
      <dd class="col-sm-9">
        @if($sale->responsibles->count())
          <ul class="list-unstyled mb-0">
            @foreach($sale->responsibles as $responsible)
            <li>
              {{ $responsible->responsible_name ?? '-' }}: {{ $responsible->phone ?? '-' }}
              <a href="{{ route('letter.show', [$sale->id, $responsible->id]) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">چاپ نامه</a>
            </li>
            @endforeach
          </ul>
        @else
          -
        @endif
      </dd>
      <dt class="col-sm-3">آدرس</dt>
      <dd class="col-sm-9">{{ $sale->address ?? '-' }}</dd>
      <dt class="col-sm-3">تاریخ مذاکره اولیه</dt>
      <dd class="col-sm-9">{{ $sale->negotiation_date ? \Morilog\Jalali\Jalalian::fromDateTime($sale->negotiation_date)->format('Y/m/d') : '-' }}</dd>
      <dt class="col-sm-3">تاریخ پیگیری بعدی</dt>
      @php
        $latestDate = $sale->followups->max('next_followup_date') ?? $sale->next_negotiation_date;
      @endphp
      <dd class="col-sm-9">
        {{ $latestDate ? \Morilog\Jalali\Jalalian::fromDateTime($latestDate)->format('Y/m/d') : '-' }}
      </dd>
    </dl>
  </section>

  <!-- Products Section with Responsive Table -->
  <section class="sales-block mb-4">
    <h2 class="h5 border-bottom pb-2 mb-3">محصولات</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-sm text-center">
        <thead class="table-light">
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
            <td class="text-start">{{ $p->product->name }}</td>
            <td>{{ $p->volume_type == 'estimated_volume' ? 'برآوردی' : 'اعلامی مشتری' }}</td>
            <td>{{ $p->volume ?? '-' }}</td>
            <td>{{ $p->unit_price ? number_format($p->unit_price) . ' تومان' : '-' }}</td>
            <td>{{ number_format(($p->volume ?? 0) * ($p->unit_price ?? 0)) }} تومان</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p class="text-end fw-bold">جمع کل: {{ number_format($sale->products->sum(fn($p)=>(($p->volume ?? 0)*($p->unit_price ?? 0)))) }} تومان</p>
  </section>

  <!-- Negotiation Section -->
  <section class="sales-block mb-4">
    <h2 class="h5 border-bottom pb-2 mb-3">مذاکره</h2>
    <div class="row">
      <div class="col-md-6 mb-3">
        <h3 class="h6">نحوه شروع</h3>
        <p>{{ $sale->negotiation_start ?? '-' }}</p>
      </div>
      <div class="col-md-6 mb-3">
        <h3 class="h6">خلاصه مذاکره</h3>
        <p>{{ $sale->main_negotiation ?? '-' }}</p>
      </div>
    </div>
  </section>

  <!-- Follow-ups Section -->
  <section class="sales-block mb-4">
    <h2 class="h5 border-bottom pb-2 mb-3">پیگیری‌ها</h2>
    @forelse($sale->followups as $f)
      <div class="mb-3">
        <small class="text-muted">
          تاریخ: <strong>{{ $f->followup_date ? \Morilog\Jalali\Jalalian::fromDateTime($f->followup_date)->format('Y/m/d') : '-' }}</strong>
          @if($f->next_followup_date) | پیگیری بعدی: <strong>{{ \Morilog\Jalali\Jalalian::fromDateTime($f->next_followup_date)->format('Y/m/d') }}</strong> @endif
        </small>
        <p>{{ $f->followup_text }}</p>
      </div>
    @empty
      <p class="text-muted">هیچ پیگیری‌ای ثبت نشده است.</p>
    @endforelse
  </section>

  <!-- Final Result Badge -->
  <section class="text-center mb-4">
    <h2 class="h5 mb-3">نتیجه نهایی</h2>
    @php
      $results = ['sold'=>['label'=>'فروش','cls'=>'badge-success'], 'lost'=>['label'=>'فرصت از دست رفته','cls'=>'badge-danger']];
      $info = $results[$sale->final_result] ?? ['label'=>'نامشخص','cls'=>'badge-secondary'];
    @endphp
    <span class="badge {{ $info['cls'] }} badge-lg">{{ $info['label'] }}</span>
  </section>
</div>
@endcomponent
