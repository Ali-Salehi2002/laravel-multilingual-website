@extends('layouts.welcome')

@section('content')
 <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs d-flex align-items-center" style="background-image: url('/img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2> جزئیات محصول </h2>
        <ol>
          <li><a href="{{ url('/') }}"> خانه </a></li>
          <li><a href="{{ url('/products') }}"> محصولات </a></li>
          <li> جزئیات محصول </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Product Details Section ======= -->
    <section id="blog" class="blog">
      <div data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          <div class="col-lg-2"></div>
          <div class="col-lg-8">

            <article class="blog-details" id="vidresponsive">

             
              <div class="d-flex justify-content-center">
                <img src="{{ $product->mainimg }}" alt="" class="w-100 w-md-50 w-lg-50">
              </div>

              <div id="imgresponsive">
              <h2 class="title"> {{ $product->title }} </h2> <br>
              <span> دسته : </span><br>
              @if($product->categories)
                @foreach($product->categories as $cate)  
                  <a href="/category/{{ $cate->id }}">{{ $cate->name }}</a>
                @endforeach
              @endif 

              <div class="content removeal" dir="rtl">
                {!! $product->description !!}
                <h3>مـوارد کـاربرد</h3>
                {!! $product->usage !!}

                <section id="features" class="features">
                <div data-aos="fade-up">
                  <ul class="nav nav-tabs row g-2 p-0">
                    <li class="nav-item col-3">
                      <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#tab-1">
                        <h4> روش مصرف </h4>
                      </a>
                    </li><!-- End tab nav item -->

                    <li class="nav-item col-3">
                    <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-2">
                      <h4> خواص و اثرات </h4>
                    </a>
                    </li><!-- End tab nav item -->

                    <li class="nav-item col-3">
                    <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-3">
                      <h4> حفاظت و ایمنی </h4>
                    </a>
                    </li><!-- End tab nav item -->

                    <li class="nav-item col-3">
                    <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-4">
                    <h4> مـشخصات فیزیکـی و شیمیایی </h4>
                    </a>
                    </li><!-- End tab nav item -->
                  </ul>

                    <div class="tab-content">
                    
                    <div class="tab-pane active show" id="tab-1">
                      <div class="row">
                        <h3> مقدار مصرف: </h3>
                        <p >{{ $product->value }}</p>
                        <h3> نحوه مصرف: </h3>
                        <p >{!! $product->howto !!}</p>
                      </div>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-2">
                        <p >{!! $product->benefits !!}</p>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-3">
                      <p >{!! $product->safety !!}</p>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-4">
                    <table class="table table-hover table-bordered text-center">
                      <tbody>
                        @foreach($product->attributes as $attr)
                          <tr>
                            <td>{{ $attr->pivot->attribute->name }}</td>
                            <td>{{ $attr->pivot->value->value }}</td>
                          </tr> 
                        @endforeach
                      </tbody>
                    </table>
                    </div><!-- End tab content item -->

                  </div>
                </div>
                </section><!-- End Features Section -->
                <hr>
                <hr>
                <h3> مـلاحظات </h3>
                <ul>
                  <li> شرایط نگه داری: </li><p>{{ $product->environment }}</p>
                  <li> مدت نگه داری: </li><p>{{ $product->exprationtime }}</p>
                  <li> بسته بندی: </li><p>{{ $product->bag }}</p>
                </ul>
                <hr>
                <strong> جهت خرید <span class="text-primary">{{ $product->title }}</span> و دریافت اطلاعات بیشتر لطفا با دفتر تماس حاصل فرمایید. </strong>
                <p class="mt-3">شماره تماس: <a href="tel:07136470048" class="text-dark" dir="ltr">07136470048_9</a></p>  
              </div>
              </div><!-- End post content -->

            </article><!-- End blog post -->
          </div>
          <div class="col-lg-2"></div>
        </div>

      </div>
    </section><!-- End Product Details Section -->
    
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