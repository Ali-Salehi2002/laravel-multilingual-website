@extends('layouts.welcome')

@section('content')
   <!-- ======= Breadcrumbs ======= -->
   <div class="breadcrumbs d-flex align-items-center" style="background-image: url('./img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2>تماس با ما</h2>
        <ol>
          <li><a href="index.html"> خانه </a></li>
          <li> تماس با ما </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-6">
            <div class="info-item  d-flex flex-column justify-content-center align-items-center">
            <lord-icon
                src="https://cdn.lordicon.com/zzcjjxew.json"
                trigger="loop"
                delay="1000"
                colors="primary:#121331,secondary:#002349"
                state="hover-jump"
                style="width:50px;height:50px">
            </lord-icon>
              <h3> آدرس </h3>
              <p> شیراز بلوار ستارخان مجتمع تجاری شیراز مال واحد 615</p>
            </div>
          </div><!-- End Info Item -->

          <div class="col-lg-3 col-md-6">
            <div class="info-item d-flex flex-column justify-content-center align-items-center">
            <lord-icon
                src="https://cdn.lordicon.com/diihvcfp.json"
                trigger="loop"
                delay="1000"
                colors="primary:#121331"
                state="intro"
                style="width:30px;height:30px">
            </lord-icon>
              <h3> ایمیل </h3>
              <p>peshrorss@yahoo.com</p>
            </div>
          </div><!-- End Info Item -->

          <div class="col-lg-3 col-md-6">
            <div class="info-item  d-flex flex-column justify-content-center align-items-center">
            <lord-icon
                src="https://cdn.lordicon.com/ssvybplt.json"
                trigger="loop"
                delay="1000"
                colors="primary:#121331"
                state="intro"
                style="width:35px;height:35px">
            </lord-icon>
              <h3> شماره تماس </h3>
              <p><a href="tel:07136470048" class="text-dark" dir="ltr">07136470048_9</a></p>
            </div>
          </div><!-- End Info Item -->

        </div>

        <div class="row gy-4 mt-1">

          <div class="col-lg-6 ">
            <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=52.48765468597413%2C29.630137049397625%2C52.49962806701661%2C29.635807024741126&amp;layer=transportmap&amp;marker=29.63297207696638%2C52.49364137649536" frameborder="0" style="border:0; width: 100%; height: 355px;" allowfullscreen></iframe><br/><small><a target="blank" class="btn btn-outline-dark btn-sm" href="https://www.openstreetmap.org/?mlat=29.63297&amp;mlon=52.49364#map=17/29.63297/52.49364&amp;layers=T">مشاهده کامل نقشه </a></small>
          </div><!-- End Google Maps -->

          <div class="col-lg-6">
            <img src="/img/DJI_0563.jpg" class="img-fluid" alt="">
            <!-- <form action="forms/contact.php" method="post" role="form" class="php-email-form">
              <div class="row gy-4">
                <div class="col-lg-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="نام و نام خانوادگی" required>
                </div>
                <div class="col-lg-6 form-group">
                  <input type="email" class="form-control" name="email" id="email" placeholder="ایمیل" required>
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="موضوع" required>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" placeholder="پیام" required></textarea>
              </div>
              <div class="my-3">
                <div class="loading"> بارگذاری </div>
                <div class="error-message"></div>
                <div class="sent-message"> با تشکر از شما پیام شما ارسال شد </div>
              </div>
              <div class="text-center"><button type="submit"> ارسال پیام </button></div>
            </form> -->
          </div><!-- End Contact Form -->

        </div>

      </div>
    </section><!-- End Contact Section -->
@endsection