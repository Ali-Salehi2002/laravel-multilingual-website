@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])
<div class="container my-4 helpers-wrap">
  <div class="helpers-grid">

    @can('Add-sales-opportunity-products')
      <a href="{{ route('sale.products.index') }}" class="helper" aria-label="محصولات فرصت فروش">
        <span class="icon icon--primary" aria-hidden="true">
          <i class="bi bi-box-seam" style="font-size:1.35rem;"></i>
        </span>
        <span class="title">محصولات فرصت فروش</span>
        <span class="subtitle">لیست و مدیریت محصولات</span>
      </a>
    @endcan

    @can('Adding-customers-daily')
      <a href="{{ route('daily-customers.index') }}" class="helper" aria-label="مشتریان">
        <span class="icon icon--success" aria-hidden="true">
          <i class="bi bi-people" style="font-size:1.35rem;"></i>
        </span>
        <span class="title">مشتریان</span>
        <span class="subtitle">اطلاعات مشتریان و تماس‌ها</span>
      </a>
    @endcan

    @can('Add-Suppliers')
      <a href="{{ route('suppliers.index') }}" class="helper" aria-label="تأمین‌کنندگان">
        <span class="icon icon--info" aria-hidden="true">
          <i class="bi bi-truck" style="font-size:1.35rem;"></i>
        </span>
        <span class="title">تأمین‌کنندگان</span>
        <span class="subtitle">مدیریت اطلاعات تأمین‌کنندگان</span>
      </a>
    @endcan
  </div>
</div>

@endcomponent
 