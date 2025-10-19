@component('admin.layouts.content', ['title' => 'ورود اطلاعات ماشین‌آلات'])
<div class="container my-4 helpers-wrap">
  <div class="helpers-grid">

    {{-- ثبت بیمه نامه --}}
    @can('machine-services.edit')
      <a href="{{ route('vehicle-insurances.index') }}" class="helper" aria-label="ثبت بیمه نامه">
        <span class="icon icon--primary" aria-hidden="true">
          <i data-feather="file-text" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ثبت بیمه نامه</span>
        <span class="subtitle">ثبت و بروزرسانی بیمه ماشین‌آلات</span>
      </a>
    @endcan

    {{-- ثبت معاینه فنی --}}
    @can('machine-services.edit')
      <a href="{{ route('vehicle-inspections.index') }}" class="helper" aria-label="ثبت معاینه فنی">
        <span class="icon icon--success" aria-hidden="true">
          <i data-feather="tool" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ثبت معاینه فنی</span>
        <span class="subtitle">ثبت و مدیریت معاینات فنی ماشین‌آلات</span>
      </a>
    @endcan

    {{-- ثبت چکلیست بازرسی --}}
    @can('machine-services.edit')
      <a href="" class="helper" aria-label="ثبت چکلیست بازرسی">
        <span class="icon icon--info" aria-hidden="true">
          <i data-feather="clipboard" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ثبت چکلیست بازرسی</span>
        <span class="subtitle">ثبت و مدیریت چکلیست‌های بازرسی</span>
      </a>
    @endcan

    {{-- ثبت سرویس و نگهداری دوره‌ای --}}
    @can('machine-services.edit')
      <a href="{{ route('machine-services.index') }}" class="helper" aria-label="ثبت سرویس و نگهداری دوره‌ای">
        <span class="icon icon--warning" aria-hidden="true">
          <i data-feather="refresh-cw" style="width:1.35rem;height:1.35rem;"></i>
        </span>
        <span class="title">ثبت سرویس و نگهداری دوره‌ای</span>
        <span class="subtitle">ثبت و مدیریت سرویس‌ها و نگهداری ماشین‌آلات</span>
      </a>
    @endcan

  </div>
</div>
@endcomponent
