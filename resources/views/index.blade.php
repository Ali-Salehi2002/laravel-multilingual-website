@extends('layouts.welcome')

@section('content')
  <!-- ======= Hero Section ======= -->
    <section id="hero" class="hero">
 
      <div class="info d-flex align-items-center justify-content-center">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
              <h2 data-aos="fade-down">تولید کننده مواد شیمیایی صنعت ساختمان</h2>
              <p id="firstParagraph" data-aos="fade-up" dir="rtl">شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعالیت عمرانی (به ویژه در منطقه پارس جنوبی) و با توجه به نیازمندی های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی، اقدام به تولید مواد افزودنی صنایع ساختمان نموده است. همچنین این شرکت با اخذ گواهینامه های صلاحیت پیمانکاری، ایمنی و ایزو اجرای موفق بیش از 60 پروژه مختلف پیمانکاری در زمینه های مختلف ابنیه، راه، صنعت، تعمیرات تخصصی و ... را در کارنامه دارد.</p>
              <a data-aos="fade-up" data-aos-delay="200" href="{{ url('/about') }}" class="btn-get-started">بیشتر بدانید</a>
            </div>
          </div>
        </div>
      </div> 

      <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-item active" style="background-image: url(./img/hero-carousel/hero-carousel-1.jpg)"></div>
        <div class="carousel-item" style="background-image: url(./img/hero-carousel/hero-carousel-2.jpg)"></div>
        <div class="carousel-item" style="background-image: url(./img/hero-carousel/hero-carousel-3.jpg)"></div>
        <div class="carousel-item" style="background-image: url(./img/hero-carousel/hero-carousel-4.jpg)"></div>
        <div class="carousel-item" style="background-image: url(./img/hero-carousel/hero-carousel-5.jpg)"></div>

        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

      </div>

    </section>
  <!-- End Hero Section -->

  
  <!-- ======= Get Started Section ======= -->
    <section id="get-started" class="get-started section-bg">
        <div class="container">

          <div class="row justify-content-between gy-4">

            <div class="col-lg-6 d-flex align-items-center" data-aos="fade-up">
              <div class="content">
                <h3>درباره ما</h3>
                <p>شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعایت عمرانی (به ویژه در منطقه پارس جنوبی)، در سال 1395، اقدام به تاسیس کارخانه و تولید مواد افزودنی بتن، چسب کاشی و رنگ ساختمانی با نام تجاری “PRSS” پیشرو کرده است.</p>
                <p>این شرکت با توجه به نیازمندی های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی و با توجه به اختیار داشتن دانش و تجربه مهندسین متخصص در بخش صنعت و ساختمان اقدام به تولید مواد افزودنی صنایع ساختمان نموده است و امیدوار است با تلاش و کوشش مضاعف متخصصین خود گامی بلند و رو به جلو در راستای اهداف عمرانی کشور به ویژه در صنعت ساختمان بردارد.</p>
              </div>
            </div>

            <div class="col-lg-5 d-flex justify-content-center" data-aos="fade">
              <img src="./img/BYL.jpg" alt="">
            </div><!-- End Quote Form -->

          </div>

        </div>
    </section>
  <!-- End Get Started Section -->

  <!-- ======= Constructions Section ======= -->
    <section id="constructions" class="constructions">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>پروژه ها</h2>
          <p> پروژه های درحال اجرا </p>
        </div>

        <div class="row gy-4" id="imgremoval">
          @foreach($projects as $project)
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <a href="/projects/{{ $project->id }}" class="card-link">
                <div class="card-item">
                  <div class="row">
                    <div class="col-xl-7 d-flex align-items-center">
                      <div class="card-body">
                        <h4 class="card-title">{{ $project->title }}</h4>
                        <div class="projectMinifiedDescription removeal">{!! $project->description !!}</div>
                      </div>
                    </div>
                    <div class="col-xl-5">
                      <div class="card-bg" style="background-image: url('{{$project->mainimg}}');"></div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>


      </div>
    </section>
  <!-- End Constructions Section -->

    <!-- ======= Our Projects Section ======= -->
    <section id="projects" class="projects">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2> محصولات </h2>
          <p> پرفروش ترین ها </p>
        </div>
        <section class="products-section py-5">
            <div class="container">
              <div class="row g-4">
                @foreach($products as $product)
                  <div class="col-lg-4 col-md-6">
                    <a href="/products/{{ $product->id }}" class="product-card text-decoration-none">
                      <div class="card h-100 shadow-sm border-0">
                        <div class="card-img-top-wrapper d-flex justify-content-center p-3">
                            <img src="{{ $product->mainimg }}" class="product-image img-fluid" alt="{{ $product->title }}">
                        </div>
                        <div class="card-body text-center" dir="rtl">
                          <h5 class="product-title text-dark mb-3">{{ $product->title }}</h5>
                          <div class="product-meta d-flex justify-content-between small text-muted">
                            <span>دسته:</span>
                            <span>
                              @if($product->categories)
                                @foreach($product->categories as $cate)
                                  <span>{{ $cate->name }}</span>
                                @endforeach
                              @endif
                            </span>
                          </div>
                        </div>
                      </div>
                    </a>
                  </div>
                @endforeach
              </div>
            </div>
          </section>


          </div><!-- End Projects Container -->

        </div>

      </div>
    </section><!-- End Our Projects Section -->

   

    <!-- ======= Recent Blog Posts Section ======= -->

    <!-- <section id="recent-blog-posts" class="recent-blog-posts">
      <div class="container" data-aos="fade-up">
      <div class=" section-header">
        <h2> مقاله های اخیر </h2>
      </div>
      <div class="row gy-5">
        @foreach($blogs as $blog)
          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="post-item position-relative h-100">
              <div class="post-img position-relative overflow-hidden">
                <img src="{{$blog->mainimg}}" class="img-fluid" alt="">
                <span class="post-date"> یک شهریور </span>
              </div>
              <div class="post-content d-flex flex-column">
                <h3 class="post-title"> {{$blog->title}} </h3>
                
                <hr><a href="/blog/{{ $blog->id }}" class="readmore stretched-link"><span>ادامه مطلب </span><i class="bi bi-arrow-left"></i></a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      </div>
    </section> -->
    
    <!-- End Recent Blog Posts Section -->
@endsection
@section('javascript')
  <script>
    var el = document.querySelector('.removeal');
    el.innerHTML = el.innerHTML.replace(/&nbsp;/g,' ');
  </script>
  <script> 
    $('#imgremoval').find('img').remove();
    $('#imgresponsive').find('img').addClass('img-fluid');
    $('#imgresponsive').find('img').css('height', 'auto');
  </script>
@endsection


<!-- somthing to do with blogs -->
<!-- <div class="meta d-flex align-items-center">
                  <div class="d-flex align-items-center">
                    <i class="bi bi-person"></i> <span class="ps-2">Julia Parker</span>
                  </div>
                  <span class="px-3 text-black-50">/</span>
                  <div class="d-flex align-items-center">
                    <i class="bi bi-folder2"></i> <span class="ps-2">Politics</span>
                  </div>
                </div> -->