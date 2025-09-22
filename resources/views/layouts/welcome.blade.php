<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-WZCBY0VDRD"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-WZCBY0VDRD');
        </script>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       <!-- seo -->
        {!! SEO::generate(true) !!}

        <!-- icon -->
        <link href="/img/icon/prss-light.png" rel="icon">

        <!-- manifest -->
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <link rel="apple-touch-icon" href="{{ asset('/img/icon/small-icon.png') }}">


         <!-- Favicons -->
        <link href="/img/apple-touch-icon.png" rel="apple-touch-icon">
        <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
        <link href="/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
        <link href="/vendor/aos/aos.css" rel="stylesheet">
        <link href="/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
        <link href="/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    
          <!-- Template Main CSS File -->
        <link href="/css/main.css" rel="stylesheet">

        <!-- blured img loding -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/progressive-image.js/dist/progressive-image.css">
        <script src="https://cdn.jsdelivr.net/npm/progressive-image.js/dist/progressive-image.js" defer></script>
        <script src="https://cdn.lordicon.com/bhenfmcm.js" defer></script>

          <!-- Icons font CSS-->
          <link href="/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
          <link href="/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
          <!-- Font special for pages-->
          <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>

          <link rel="stylesheet" href="https://drive.google.com/uc?export=view&id=1yTLwNiCZhIdCWolQldwq4spHQkgZDqkG">
    </head>
    <body>
    <!-- @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
 -->

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
     

      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="{{ url('/') }}" class="{{url()->current() == 'http://127.0.0.1:8000' ? 'active' : ''}}">خانه</a></li>
          <li class="dropdown"><a href="{{ url('products') }}" class="{{in_array(Route::currentRouteName() , ['product' , 'productdetails' , 'productcategory']) ? 'active' : ''}}"><span>محصولات</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
            <ul>
              <li class="dropdown"><a href="{{ url('/category/22') }}"><span>افزودنی بتن</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
                <ul>
                  <li><a href="{{ url('/category/64') }}">ژل میکروسیلیس</a></li>
                  <li><a href="{{ url('/category/65') }}">روان کننده</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="{{ url('/category/24') }}"><span>ثابت سازی </span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
                <ul>
                  <li><a href="{{ url('/category/73') }}">گروت</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="{{ url('/category/21') }}"><span>نازک کاری</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
                <ul>
                  <li><a href="{{ url('/category/60') }}">ملات ها</a></li>
                  <li><a href="{{ url('/category/63') }}">پرایمرها</a></li>
                </ul>
              </li>
              <li><a href="{{ url('/category/23') }}">آب بند سازی</a></li>
            </ul>
          </li>
          <!-- <li><a href="{{ url('blog') }}"class="{{url()->current() == 'http://127.0.0.1:8000/blog' ? 'active' : ''}}">مقالات</a></li> -->
          <li><a href="{{ url('/about') }}"class="{{url()->current() == 'http://127.0.0.1:8000/about' ? 'active' : ''}}">درباره ما</a></li>
          <li><a href="{{ url('projects') }}"class="{{url()->current() == 'http://127.0.0.1:8000/projects' ? 'active' : ''}}">پروژه ها</a></li>
          <li><a href="{{ url('recruitment/create') }}" class="{{url()->current() == 'http://127.0.0.1:8000/recruitment/create' ? 'active' : ''}}">فرم استخدام</a></li>
          <li><a href="{{ url('contact') }}"class="{{url()->current() == 'http://127.0.0.1:8000/contact' ? 'active' : ''}}">تماس با ما</a></li>          
          <li>
            <a href="{{ url('client_orders/create') }}" 
                class="{{ url()->current() == url('client_orders/create') ? 'active' : '' }}">
                ثبت سفارش
            </a>
          </li>
</ul>
      </nav><!-- .navbar -->

      <a href="{{ url('/') }}" class="logo d-flex align-items-center">
        <!-- <img src="./img/prss.png" alt=""> -->
        <h1> پیشرو راه صنعت ساحل </h1>
      </a>

    </div>
  </header><!-- End Header -->

<main id="main">
    @yield('content')
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="footer-content position-relative">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6">
            <div class="footer-info">
              <h3>پیشرو راه صنعت ساحل</h3>
              <p>
                شیراز بلوار ستارخان<br>
                 مجتمع تجاری شیراز مال واحد 615 <br><br>
                <strong>شماره تماس : </strong><a href="tel:07136470048" class="text-light" dir="ltr">07136470048_9</a> <br>
                <strong>ایمیل : </strong>peshrorss@yahoo.com<br>
              </p>
              <div class="social-links d-flex mt-3">
                <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-envelope"></i></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-facebook"></i></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-instagram"></i></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-whatsapp"></i></a>
              </div>
            </div>
          </div><!-- End footer info column-->

          <div class="col-lg-4 col-md-3 footer-links">
            <h4>لینک های مفید</h4>
            <ul>
              <li><a href="{{ url('/') }}">خانه</a></li>
              <li><a href="{{ url('products') }}">محصولات</a></li>
              <li><a href="{{ url('recruitment/create') }}">استخدام</a></li>
              <li><a href="{{ url('/about') }}">درباره ما</a></li>
              <li><a href="{{ url('projects') }}">پروژه ها</a></li>
            </ul>
          </div><!-- End footer links column-->

          <div class="col-lg-4 col-md-3 footer-links">
            <h4> محصولات منتخب </h4>
            <ul>
              <li><a href="{{url('/category/64')}}"> ژل میکرو سیلیس </a></li>
              <li><a href="{{url('/category/60')}}">ملات تعمیری</a></li>
              <li><a href="{{url('/category/65')}}">روان کننده</a></li>
              <li><a href="{{url('/products/10')}}">عایق پلیمر سیمانی</a></li>
              <li><a href="{{url('category/73')}}">گروت</a></li>
            </ul>
          </div><!-- End footer links column-->

        </div>
      </div>
    </div>

    <div class="footer-legal text-center position-relative">
      <div class="container">
        <div class="copyright">
          &copy; تمامی حقوق برای شرکت <strong>پیشرو راه صنعت ساحل</strong> محفوظ می باشد
        </div>
        <div>
          <a href="https://lordicon.com/" class="text-light">Icons by Lordicon.com</a>
        </div>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/upconstruction-bootstrap-construction-website-template/ -->
        </div>
      </div>
    </div>

  </footer>
  <!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script>
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
      // dark mode
      console.log('hey');
      document.querySelector("link[rel='icon']").href = "/img/icon/prss-dark.png";
    }
  </script>
  <script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/vendor/aos/aos.js"></script>
  <script src="/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="/vendor/php-email-form/validate.js"></script>
  @yield('javascript')
  <!-- Template Main JS File -->
  <script src="/js/main.js"></script>
    </body>
</html>
