@extends('layouts.welcome')

@section('content')
 <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs d-flex align-items-center" style="background-image: url('/img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> محصولات </h2>
        <ol>
          <li><a href="{{url('/')}}"> خانه </a></li>
          <li><a href="{{'/products'}}"> محصولات </a></li>
          <li> {{$cat}} </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= products Section ======= -->
    <section style="background-color: #eee;">
    <div class="text-center container py-5">
    <h4 class="mt-4 mb-5"><strong> {{$cat}} </strong></h4>

    <section id="blog" class="blog">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 posts-list">

            @foreach($products as $product)
              <div class="col-xl-4 col-md-6">
                <div class="post-item position-relative h-100">
                  <div class="post-img position-relative overflow-hidden">
                    <img src="{{ $product->mainimg }}" class="img-fluid" alt="">
                  </div>
                  <div class="post-content d-flex flex-column">
                    <h3 class="post-title"> {{ $product->title }} </h3>
                    <hr>
                    @if($product->categories)
                    @foreach($product->categories as $cate)  
                    <a href="/products/{{ $product->id }}" class="readmore stretched-link"> {{ $cate->name }} </a>

                    @endforeach
                    @endif
                </div>
                </div>
                </div>
            @endforeach

            @isset($subproduct1)
              @foreach($subproduct1 as $product)
                <div class="col-xl-4 col-md-6">
                  <div class="post-item position-relative h-100">
                    <div class="post-img position-relative overflow-hidden">
                      <img src="{{ $product->mainimg }}" class="img-fluid" alt="">
                    </div>
                    <div class="post-content d-flex flex-column">
                      <h3 class="post-title"> {{ $product->title }} </h3>
                      <hr>
                      @if($product->categories)
                      @foreach($product->categories as $cate)  
                      <a href="/products/{{ $product->id }}" class="readmore stretched-link"> {{ $cate->name }} </a>

                      @endforeach
                      @endif
                  </div>
                  </div>
                  </div>
              @endforeach
            @endisset

            @isset($subproduct2)
              @foreach($subproduct2 as $product)
                <div class="col-xl-4 col-md-6">
                  <div class="post-item position-relative h-100">
                    <div class="post-img position-relative overflow-hidden">
                      <img src="{{ $product->mainimg }}" class="img-fluid" alt="">
                    </div>
                    <div class="post-content d-flex flex-column">
                      <h3 class="post-title"> {{ $product->title }} </h3>
                      <hr>
                      @if($product->categories)
                      @foreach($product->categories as $cate)  
                      <a href="/products/{{ $product->id }}" class="readmore stretched-link"> {{ $cate->name }} </a>

                      @endforeach
                      @endif
                  </div>
                  </div>
                  </div>
              @endforeach
            @endisset
          </div>
        </div><!-- End post list item -->
        <div class="d-flex justify-content-center mt-4" dir="rtl">
          {{ $products->links() }}  
        </div>
    </section>
    
  </div>
</section>   
@endsection