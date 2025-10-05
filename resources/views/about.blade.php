@extends('layouts.welcome')
@section('javascript')
  <script>
    function changeImage1() {
      document.getElementById('bgimage').style.backgroundImage="url(./img/standards/ISO9001.jpg)";
    } 
    function changeImage2() {
      document.getElementById('bgimage').style.backgroundImage="url(./img/standards/safty-1.jpg)";
    }
    function changeImage3() {
      document.getElementById('bgimage').style.backgroundImage="url(./img/standards/ISO14001.jpg)";
    }
    function changeImage4() {
      document.getElementById('bgimage').style.backgroundImage="url(./img/standards/ISO45001.jpg)";
    }  
  </script> 
@endsection
@section('content')
 <!-- ======= Breadcrumbs ======= -->
 <div class="breadcrumbs d-flex align-items-center" style="background-image: url('./img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> درباره ما </h2>
        <ol>
          <li><a href="{{ url('/') }}">خانه</a></li>
          <li>درباره ما</li>
        </ol>

      </div>       
    </div><!-- End Breadcrumbs -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container" data-aos="fade-up">

        <div class="row position-relative">

          <div class="col-lg-7">
            <h2> شعار شرکت </h2>
            <div class="our-story">
              <h4>تاسیس 1395</h4>
              <h3> داستان ما </h3>
              <p>شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعالیت عمرانی (به ویژه در منطقه پارس جنوبی) و با توجه به نیازمندی های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی، اقدام به تولید مواد افزودنی صنایع ساختمان نموده است. همچنین این شرکت با اخذ گواهینامه های صلاحیت پیمانکاری، ایمنی و ایزو اجرای موفق بیش از 60 پروژه مختلف پیمانکاری در زمینه های مختلف ابنیه، راه، صنعت، تعمیرات تخصصی و ... را در کارنامه دارد.</p>
              <ul>
                <li><i class="bi bi-check-circle"></i> <span> رتبه 3 رشته ابنیه </span></li>
                <li><i class="bi bi-check-circle"></i> <span> رتبه 5 راه و ترابری </span></li>
                <li><i class="bi bi-check-circle"></i> <span> رتبه 5 نفت و گاز </span></li>
              </ul>
              <div class="watch-video d-flex align-items-center position-relative">
                <i class="bi bi-play-circle"> </i>
                <a href="https://www.aparat.com/v/VueSt" class="glightbox stretched-link"> تماشای ویدو </a>
              </div>
            </div>
          </div>

          <div class="col-lg-7 about-img" style="background-image: url(./img/about.jpg);"></div>

        </div>

      </div>
    </section>
    <!-- End About Section -->

    <!-- ======= Stats Counter Section ======= -->
    <section id="stats-counter" class="stats-counter section-bg">
      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
            <lord-icon
                src="https://cdn.lordicon.com/ggqtvqxi.json"
                trigger="loop"
                delay="500"
                colors="primary:#000000,secondary:#848484"
                style="width:85px;height:85px">
            </lord-icon>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="40" data-purecounter-duration="1" class="purecounter"></span>
                <p>پروژه </p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
            <lord-icon
              src="https://cdn.lordicon.com/wbtzvepm.json"
              trigger="loop"
              delay="500"
              colors="primary:#000000,secondary:#848484"
              style="width:85px;height:85px">
          </lord-icon>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="30" data-purecounter-duration="1" class="purecounter"></span>
                <p>محصولات</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
            <lord-icon
                src="https://cdn.lordicon.com/dfxesbyu.json"
                trigger="loop"
                delay="500"
                colors="primary:#000000,secondary:#848484"
                style="width:85px;height:85px">
            </lord-icon>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1" class="purecounter"></span>
                <p>شهر </p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
            <lord-icon
              src="https://cdn.lordicon.com/ljvjsnvh.json"
              trigger="loop"
              delay="500"
              colors="primary:#000000,secondary:#848484"
              style="width:85px;height:85px">
          </lord-icon>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="120" data-purecounter-duration="1" class="purecounter"></span>
                <p>کارمند</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>
    </section><!-- End Stats Counter Section -->

    <!-- ======= Alt Services Section ======= -->
    <section id="alt-services" class="alt-services">
      <div class="container" data-aos="fade-up">

        <div class="row justify-content-around gy-4">
          <div id="bgimage" class="col-lg-6 img-bg" style="background-image: url(./img/standards/ISO9001.jpg);background-size: auto 100%;background-repeat: no-repeat;" data-aos="zoom-in" data-aos-delay="100"></div>

          <div class="col-lg-5 d-flex flex-column justify-content-center">
            <h3> گواهی نامه ها </h3>

            <div class="icon-box d-flex position-relative" data-aos="fade-up" data-aos-delay="100">
              <i class="bi bi-clipboard2-check flex-shrink-0"></i>
              <div>
                <h4><a onclick="changeImage1()" class="stretched-link"> دارای گواهینامه ISO 9001 </a></h4>
                <p>سیستم های مدیریت کیفیت</p>
              </div>
            </div><!-- End Icon Box -->

            <div class="icon-box d-flex position-relative" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-person-check flex-shrink-0"></i>
              <div>
                <h4><a onclick="changeImage2()" class="stretched-link">گواهی نامه صلاحیت ایمنی پیمانکار </a></h4>
              </div>
            </div><!-- End Icon Box -->

            <div class="icon-box d-flex position-relative" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-clipboard2-check flex-shrink-0"></i>
              <div>
                <h4><a onclick="changeImage3()" class="stretched-link"> دارای گواهینامه ISO14001 </a></h4>
                <p>سیستم های مدیریت محیط زیست</p>
              </div>
            </div><!-- End Icon Box -->

            <div class="icon-box d-flex position-relative" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-clipboard2-check flex-shrink-0"></i>
              <div>
                <h4><a onclick="changeImage4()" class="stretched-link"> دارای گواهینامه ISO45001 </a></h4>
                <p>سیستم های مدیریت ایمنی و بهداشت محیط</p>
              </div>
            </div><!-- End Icon Box -->

          </div>
        </div>

      </div>
    </section><!-- End Alt Services Section -->

 

    <!-- ======= Our Team Section ======= -->
    <section id="team" class="team">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2> استانداردها </h2>
        </div>

        <div class="row gy-5">

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/super lubricant renew.jpg"/>
            <div class="social">
              <a href="./img/standards/super lubricant renew.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
              <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>مواد افزودنی بتن با ویژگی فوق کاهنده آب / فوق روان کننده</h4>
          </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/Gray stainless steel.jpg"/>
            <div class="social">
              <a href="./img/standards/Gray stainless steel.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
              <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>رنگ پوشش زیرین بر پایه رزین آلکید</h4>
          </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
                <img class="img-fluid" src="./img/standards/matte oily.jpg"/>
              <div class="social">
                <a href="./img/standards/matte oily.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
                <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
                </a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>رنگ روغنی مات آلکیدی حلال پایه جهت مصارف داخل ساختمان</h4>
            </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/Ocher stainless steel.jpg"/>
            <div class="social">
              <a href="./img/standards/Ocher stainless steel.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
              <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>رنگ آستری بر پایه رزین آلکید و اکسید آهن</h4>
          </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/plastic and half plastic.jpg"/>
            <div class="social">
              <a href="./img/standards/plastic and half plastic.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
              <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>پوشرنگ امولسینی بر پایه رزین پلی وینیل استات (پلاستیک و نیمه پلاستیک) با ویژگی پلاستیک</h4>
          </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/polished oil.jpg"/>
            <div class="social">
              <a href="./img/standards/polished oil.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
              <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>جلای الکیدی براق برای مصارف داخلی</h4>
          </div>
        </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
          <div class="member-img">
            <img class="img-fluid" src="./img/standards/shiny oily.jpg"/>
            <div class="social">
              <a href="./img/standards/shiny oily.jpg" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link">
                <lord-icon
                    src="https://cdn.lordicon.com/zniqnylq.json"
                    trigger="hover"
                    colors="primary:#ffffff,secondary:#d4d1fa"
                    style="width:50px;height:50px">
                </lord-icon>
              </a>
            </div>
          </div>
          <div class="member-info text-center">
            <h4>پوشرنگ روغنی براق آلکیدی حلال پایه</h4>
          </div>
        </div><!-- End Team Member -->
        </div>
      </div>
    </section><!-- End Our Team Section -->

@endsection