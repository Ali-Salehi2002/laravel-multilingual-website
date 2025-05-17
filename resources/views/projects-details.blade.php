@extends('layouts.welcome')

@section('content')
 <!-- ======= Breadcrumbs ======= -->
  <div class="breadcrumbs d-flex align-items-center" style="background-image: url('/img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> جزئیات پروژه </h2>
        <ol>
          <li><a href="{{url('/')}}"> خانه </a></li>
          <li><a href="{{url('/projects')}}"> پروژه ها </a></li>
          <li> جزئیات پروژه </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Projet Details Section ======= -->
    <section id="project-details" class="project-details">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="d-flex justify-content-center">
        <div class="position-relative w-75" dir="rtl">
          <div class="slides-1 portfolio-details-slider swiper">
            <div class="swiper-wrapper align-items-center">

              @if($project->mainimg)
                <div class="swiper-slide">
                  <img src="{{ $project->mainimg }}" alt="">
                </div>
              @endif
              
              @if($project->secondimg)
                <div class="swiper-slide">
                  <img src="{{ $project->secondimg }}" alt="">
                </div>
              @endif

              @if($project->thirdimg)
                <div class="swiper-slide">
                  <img src="{{ $project->thirdimg }}" alt="">
                </div>
              @endif

              @if($project->forthimg)
                <div class="swiper-slide">
                  <img src="{{ $project->forthimg }}" alt="">
                </div>
              @endif

            </div>
            <div class="swiper-pagination"></div>
          </div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>

        </div>
      </div>

        <div class="row justify-content-between gy-4 mt-4"  id="portOrmos">

          <div class="col-lg-8" id="vidresponsive">
            <div class="portfolio-description removeal" id="imgresponsive">
              <h2> {{$project->title}} </h2>
              {!! $project->description !!}

            </div>
          </div>

          <div class="col-lg-3">
            <div class="portfolio-info">
              <h3>اطلاعات پروژه</h3>
              <ul>
                <li><strong>دسته بندی</strong> <span>
                      @if($project->category == 'remodeling')
                        عملیات خاکی  
                      @elseif($project->category == 'construction')
                        عملیات سیویل
                      @elseif($project->category == 'repairs') 
                        تعمیرات تخصصی  
                      @elseif($project->category == 'design')  
                        تولید مواد شیمیایی
                      @endif </span></li>
                <li><strong> کارفرما </strong> <span> {{$project->client}} </span></li>
                <li><strong> وضعیت </strong> <span> @if($project->status) در حال اجرا @else به اتمام رسیده @endif </span></li>
                <li><strong> تاریخ پروژه </strong> <span>  {{$project->year}}/{{$project->month}} </span></li>
              </ul>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Projet Details Section -->
@endsection
@section('javascript')
  <script>
    var el = document.querySelector('.removeal');
    el.innerHTML = el.innerHTML.replace(/&nbsp;/g,' ');
  </script>
  <script>
    $('#vidresponsive').find('video').addClass('w-100');
    $('#vidresponsive').find('video').css('height', 'auto');
    $('#imgresponsive').find('img').addClass('img-fluid');
    $('#imgresponsive').find('img').css('height', 'auto');
  </script>
@endsection