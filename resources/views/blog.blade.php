@extends('layouts.welcome')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <div class="breadcrumbs d-flex align-items-center" style="background-image: url('./img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2>مقالات</h2>
        <ol>
          <li><a href="index.html">خانه</a></li>
          <li>مقالات</li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Blog Section ======= -->
    <section id="blog" class="blog">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 posts-list">

        @foreach($blogs as $blog)
          <div class="col-xl-4 col-md-6">
            <div class="post-item position-relative h-100">

              <div class="post-img position-relative overflow-hidden">
                <img src="{{ $blog->mainimg }}" class="img-fluid" alt="">
                <span class="post-date"> {{jdate($blog->created_at)->format(' %d %B ')}} </span>
              </div>

              <div class="post-content d-flex flex-column">

                <h3 class="post-title"> {{ $blog->title }} </h3>

                <p>
                  {{ $blog->minidescription }}
                </p>

                <hr>

                <a href="/blog/{{ $blog->id }}" class="readmore stretched-link"><span> بیشتر بخوانید </span><i class="bi bi-arrow-left"></i></a>

              </div>

            </div>
          </div><!-- End post list item -->
          @endforeach
        </div><!-- End blog posts list -->

        <div class="d-flex justify-content-center mt-4" dir="rtl">
          {{ $blogs->links() }}  
        </div>

      </div>
    </section><!-- End Blog Section -->
@endsection