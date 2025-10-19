@component('admin.layouts.content', ['title' => 'تفضیل ماشین آلات'])
<div class="container my-4 helpers-wrap">
  <div class="helpers-grid">

    {{-- ورود اطلاعات --}}
    @can('machine-services.edit')
    <a href="{{ route('machineries.data-entry') }}" class="helper" aria-label="ورود اطلاعات ماشین‌آلات">
        <span class="icon icon--primary" aria-hidden="true">
        <i data-feather="edit" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ورود اطلاعات</span>
        <span class="subtitle">ثبت و بروزرسانی اطلاعات ماشین‌آلات</span>
    </a>
    @endcan


    {{-- گزارشات --}}
    @can('view-machineries')
      <a href="" class="helper" aria-label="گزارشات ماشین‌آلات">
        <span class="icon icon--success" aria-hidden="true">
          <i data-feather="bar-chart-2" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">گزارشات</span>
        <span class="subtitle">مشاهده گزارش‌ها و تحلیل داده‌های ماشین‌آلات</span>
      </a>
    @endcan

    @can('view-machineries')
      <a href="{{ route('machineries.index') }}" class="helper" aria-label="ماشین آلات و تجهیزات">
        <span class="icon icon--success" aria-hidden="true">
          <i data-feather="tool" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title"> تفضیل ماشین آلات و تجهیزات </span>
        <span class="subtitle">لیست و مدیریت وسایل و تجهیزات</span>
      </a>
    @endcan

  </div>
</div>
@endcomponent
