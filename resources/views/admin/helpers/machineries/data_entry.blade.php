@component('admin.layouts.content', ['title' => 'ورود اطلاعات ماشین‌آلات'])
<div class="container my-4 helpers-wrap">
  <div class="helpers-grid">

    {{--  بیمه نامه --}}
    @can('View-the-insurance-policy')
      <a href="{{ route('vehicle-insurances.index') }}" class="helper" aria-label=" بیمه نامه">
        <span class="icon icon--primary" aria-hidden="true">
          <i data-feather="file-text" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title"> بیمه نامه و معاینه فنی</span>
        <span class="subtitle"> و بروزرسانی بیمه ماشین‌آلات</span>
      </a>
    @endcan

    {{--  چکلیست بازرسی --}}
    @can('Record-the-inspection-checklist')
      <a href="" class="helper" aria-label=" چکلیست بازرسی">
        <span class="icon icon--info" aria-hidden="true">
          <i data-feather="clipboard" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title"> چکلیست بازرسی</span>
        <span class="subtitle"> و مدیریت چکلیست‌های بازرسی</span>
      </a>
    @endcan

    {{--  سرویس و نگهداری دوره‌ای --}}
    @can('View-periodic-service-and-maintenance')
      <a href="{{ route('machine-services.index') }}" class="helper" aria-label=" سرویس و نگهداری دوره‌ای">
        <span class="icon icon--warning" aria-hidden="true">
          <i data-feather="refresh-cw" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title"> سرویس و نگهداری دوره‌ای</span>
        <span class="subtitle"> و مدیریت سرویس‌ها و نگهداری ماشین‌آلات</span>
      </a>
    @endcan

  </div>
</div>
@endcomponent
