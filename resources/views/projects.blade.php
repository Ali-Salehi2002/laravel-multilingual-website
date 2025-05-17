@extends('layouts.welcome')

@section('content')
      <!-- ======= Breadcrumbs ======= -->
      <div class="breadcrumbs d-flex align-items-center" style="background-image: url('./img/breadcrumbs-bg.jpg');">
      <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">

        <h2>پروژه ها</h2>
        <ol>
          <li><a href="{{url('/')}}">خانه</a></li>
          <li> پروژه ها </li>
        </ol>

      </div>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Our Projects Section ======= -->
    <section id="projects" class="projects">
      <div class="container" data-aos="fade-up">

        <div class="portfolio-isotope" data-portfolio-filter="*" data-portfolio-layout="masonry" data-portfolio-sort="original-order">

          <ul class="portfolio-flters" data-aos="fade-up" data-aos-delay="100">
          <li data-filter="*" class="filter-active">همه</li>
            <li data-filter=".filter-remodeling"> عملیات خاکی </li>
            <li data-filter=".filter-construction">عملیات سیویل</li>
            <li data-filter=".filter-repairs">تعمیرات تخصصی</li>
            <li data-filter=".filter-design">تولید مواد شیمیایی</li>
          </ul><!-- End Projects Filters -->

          <div class="row gy-4 portfolio-container mt-3" data-aos="fade-up" data-aos-delay="200">

          @foreach($pinprojects as $project)         
              <div class="col-lg-4 col-md-6 portfolio-item filter-{{$project->category}}">
                <a href="/projects/{{ $project->id }}"><div class="portfolio-content h-100">
                  <img src="{{$project->mainimg}}" class="img-fluid" alt="">
                  <div class="portfolio-info">
                    <h4  style="padding-bottom:10px">
                      @if($project->category == 'remodeling')
                        عملیات خاکی  
                      @elseif($project->category == 'construction')
                        عملیات سیویل
                      @elseif($project->category == 'repairs') 
                        تعمیرات تخصصی  
                      @elseif($project->category == 'design')  
                        تولید مواد شیمیایی
                      @endif
                      <lord-icon
                          src="https://cdn.lordicon.com/gigfpovs.json"
                          trigger="loop"
                          delay="1000"
                          colors="primary:#fff"
                          state="in"
                          style="width:20px;height:20px;">
                      </lord-icon>
                    </h4>
                    <p>{{$project->title}}</p>
                    <!-- <a href="./img/projects/remodeling-1.jpg" title="Remodeling 1" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a> -->
                  </div>
                </div>
                </a>
              </div>
            <!-- End Projects Item -->
           @endforeach

           @foreach($projects as $project)         
              <div class="col-lg-4 col-md-6 portfolio-item filter-{{$project->category}}">
                <a href="/projects/{{ $project->id }}"><div class="portfolio-content h-100">
                  <img src="{{$project->mainimg}}" class="img-fluid" alt="">
                  <div class="portfolio-info">
                    <h4>
                      @if($project->category == 'remodeling')
                        عملیات خاکی  
                      @elseif($project->category == 'construction')
                        عملیات سیویل
                      @elseif($project->category == 'repairs') 
                        تعمیرات تخصصی  
                      @elseif($project->category == 'design')  
                        تولید مواد شیمیایی
                      @endif
                    </h4>
                    <p>{{$project->title}}</p>
                    <!-- <a href="./img/projects/remodeling-1.jpg" title="Remodeling 1" data-gallery="portfolio-gallery-remodeling" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a> -->
                  </div>
                </div>
                </a>
              </div>
            <!-- End Projects Item -->
           @endforeach

          </div><!-- End Projects Container -->
          <div class="d-flex justify-content-center mt-4" dir="rtl">
            {{ $projects->links() }}  
          </div>

        </div>

      </div>
    </section><!-- End Our Projects Section -->
@endsection