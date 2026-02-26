@extends('layouts.welcome')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <div class="breadcrumbs d-flex align-items-center" style="background-image: url('./img/breadcrumbs-bg.webp');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> فرم استخدام </h2>
        <ol>
          <li><a href="{{url('/')}}"> خانه </a></li>
          <li> فرم استخدام </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

      <!-- ======= recruitment Section ======= -->
      <section id="contact" class="contact">
         <div id="safe" class="page-wrapper">
           <div class="wrapper wrapper--w680">
              <div class="card card-1">
                  <div class="card-heading"></div>
                    <div class="card-body" style="min-height : 300px;">
                        <h2 class="title text-center mt-5"> فرم استخدام شما با موفقیت ارسال شد. </h2>
                      
                    </div>
                  </div>
              </div>
           </div>
        </div>

      </section><!-- End Contact Section -->
@endsection

<!-- <div class="col-md-4">
  <label class="col-form-label-sm" for="">  </label>
  <input type="text"  value="{{ old('') }}" name="" id="" class="form-control" placeholder=" ">
</div> -->