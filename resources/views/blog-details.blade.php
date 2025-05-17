@extends('layouts.welcome')

@section('content')
 <!-- ======= Breadcrumbs ======= -->
 <div class="breadcrumbs d-flex align-items-center" style="background-image: url('/img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> جزیات مقاله </h2>
        <ol>
          <li><a href="index.html"> خانه </a></li>
          <li> جزیات مقاله </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Blog Details Section ======= -->
    <section id="blog" class="blog">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          <div class="col-lg-2"></div>
          <div class="col-lg-8">

            <article class="blog-details" id="vidresponsive">

              <div class="post-img">
                <img src="{{ $blog->mainimg }}" alt="" class="img-fluid">
              </div>

              <h2 class="title"> {{ $blog->title }} </h2>

              <div class="content removeal" id="imgresponsive">
              <blockquote><p> {{ $blog->minidescription }} </p></blockquote>
                {!! $blog->description !!}
              </div><!-- End post content -->

            </article><!-- End blog post -->
          </div>
          </div>
          <div class="col-lg-2"></div>
        </div>

      </div>
    </section><!-- End Blog Details Section -->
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
    $('#imgresponsive').find('img').css('height', 'auto');;
  </script>
@endsection