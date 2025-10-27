@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مقالات', 'url' => route('blogs.index')],
    ['label' => 'ایجاد مقاله']
]])

@slot('script')
        <script>

        var userSubmitted=false;
        $('form').submit(function() {
            userSubmitted = true;
        });
        window.onbeforeunload = function() {
            if(!userSubmitted){
                return "Changes you made may not be saved.";
            }
        };

        document.addEventListener("DOMContentLoaded", function() {

            document.getElementById('button-image').addEventListener('click', (event) => {
            event.preventDefault();

            inputId = 'mainimg';

            window.open('/file-manager/fm-button', 'fm', 'width=1400,height=800');
            });
        });

        // input
        let inputId = '';

        // set file link
        function fmSetLink($url) {
            document.getElementById(inputId).value = $url;
        }
        </script>

        <script>
            CKEDITOR.replace('description' , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
        </script>

        <script>
            function draftsave() {
                document.getElementById("preview").value=1;
                document.theForm.submit();
            }
            function draftshow() {
                document.getElementById("blog").style.display = '';
                document.querySelector(".title").innerHTML = document.querySelector("[name='title']").value;
                document.querySelector("#tempimg").src = document.querySelector("[name='mainimg']").value;
                document.querySelector("#quote").innerHTML = document.querySelector("[name='minidescription']").value;
                document.querySelector("#descrip").innerHTML = CKEDITOR.instances.description.getData();
                var el = document.querySelector('.removeal');
                el.innerHTML = el.innerHTML.replace(/&nbsp;/g,' ');
                $('#imgresponsive').find('img').addClass('img-fluid');
                $('#imgresponsive').find('img').css('height', 'auto');
            }
        </script>
@endslot

    
    <div class="row">
        <div class="col-lg-12" dir="rtl">
        @if ($errors->any())
            <div class="bg-danger text-light">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        </div>
        <div class="col-lg-12">
            <div class="card" dir="rtl">
                <div class="card-header">
                    <h3 class="card-title">فرم ایجاد مقاله</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form name="theForm" class="form-horizontal" action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label m-2">تیتر مقاله</label>
                            <input required type="text" name="title" class="form-control" id="inputEmail3" placeholder="تیتر مقاله را وارد کنید" value="{{ old('title') }}">
                        </div>       
                        <div class="form-group">
                            <label for="image_label">تصویر شاخص</label>
                            <div class="input-group">
                                <input required type="text" dir="ltr" id="mainimg" class="form-control" name="mainimg" aria-label="mainimg" aria-describedby="button-image" value="{{ old('mainimg') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image">انتخاب</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="minidescription" class="col-sm-2 control-label m-2"> توضیح کوتاه </label>
                            <textarea class="form-control" name="minidescription" id="minidescription" cols="30" rows="3" maxlength="255">{{ old('minidescription') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="description" class="col-sm-2 control-label m-2"> توضیح مقاله </label>
                            <textarea required class="form-control" name="description" id="description" cols="30" rows="10">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="metadesc" class="col-sm-2 control-label m-2"> متن seo (حداکثر 160 کارکتر) </label>
                            <textarea class="form-control" name="metadesc" id="metadesc" cols="30" rows="3" maxlength="160">{{ old('metadesc') }}</textarea>
                        </div> 
                        <input style="display:none;" type="text" name="preview" class="form-control" id="preview" value="0">
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">ثبت مقاله</button>
                        <button onClick="draftsave()" class="btn btn-outline-primary"> ذخیره به عنوان پیش فرض </button>
                        <a href="{{ route('blogs.index') }}" class="btn btn-outline-danger">لغو</a>
                    </div><!-- /.card-footer -->
                </form>
                <div class="d-flex justify-content-end">
                    <button onClick="draftshow()" class="btn btn-dark"> پیش نمایش </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ======= Blog Details Section ======= -->
    <section id="blog" class="blog" style="display:none;">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          <div class="col-lg-2"></div>
          <div class="col-lg-8">

            <article class="blog-details">

              <div class="post-img">
                <img id="tempimg" src="#" alt="" class="img-fluid">
              </div>

              <h2 class="title"> </h2>

              <div class="content removeal" id="imgresponsive">
              <blockquote><p id="quote">  </p></blockquote>
               <div id="descrip">

               </div>
              </div><!-- End post content -->

            </article><!-- End blog post -->
          </div>
          </div>
          <div class="col-lg-2"></div>
        </div>

      </div>
    </section><!-- End Blog Details Section -->

@endcomponent
