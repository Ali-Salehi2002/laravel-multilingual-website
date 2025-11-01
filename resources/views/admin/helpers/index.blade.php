@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])
<div class="container my-4 helpers-wrap">
  <div class="helpers-grid">

    @can('initial-information.sales-opportunity-products.view')
      <a href="{{ route('sale.products.index') }}" class="helper" aria-label="محصولات فرصت فروش">
        <span class="icon icon--primary" aria-hidden="true">
          <i data-feather="box" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">محصولات فرصت فروش</span>
        <span class="subtitle">لیست و مدیریت محصولات</span>
      </a>
    @endcan

    @can('initial-information.daily-customers')
      <a href="{{ route('daily-customers.index') }}" class="helper" aria-label="مشتریان">
        <span class="icon icon--success" aria-hidden="true">
          <i data-feather="users" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">مشتریان</span>
        <span class="subtitle">اطلاعات مشتریان و تماس‌ها</span>
      </a>
    @endcan

    @can('initial-information.users')
      <a href="{{ route('users.index') }}" class="helper" aria-label="کاربران">
        <span class="icon icon--info" aria-hidden="true">
          <i data-feather="user-check" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">کاربران</span>
        <span class="subtitle">مدیریت کاربران سیستم</span>
      </a>
    @endcan

    @can('initial-information.permitions')
      <a href="{{ route('permissions.index') }}" class="helper" aria-label="دسترسی‌ها">
        <span class="icon icon--warning" aria-hidden="true">
          <i data-feather="lock" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">همه دسترسی‌ها</span>
        <span class="subtitle">مدیریت مجوزها و نقش‌ها</span>
      </a>
    @endcan

    @can('initial-information.machinery-and-equipment.view')
      <a href="{{ route('machineries.index') }}" class="helper" aria-label="ماشین آلات و تجهیزات">
        <span class="icon icon--success" aria-hidden="true">
          <i data-feather="tool" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ماشین آلات و تجهیزات</span>
        <span class="subtitle">لیست و مدیریت وسایل و تجهیزات</span>
      </a>
    @endcan

    @can('initial-information.checklist-items.view') 
      <a href="{{ route('inspection-checklist-items.index') }}" class="helper" aria-label="موارد چک‌لیست بازرسی">
          <span class="icon icon--info" aria-hidden="true">
              <i data-feather="check-square" style="width:1.35rem;height:1.35rem;"></i>
          </span>
          <span class="title">موارد چک‌لیست</span>
          <span class="subtitle">مدیریت آیتم‌های بازرسی ماشین</span>
      </a>
    @endcan

  </div>
</div>
@endcomponent
