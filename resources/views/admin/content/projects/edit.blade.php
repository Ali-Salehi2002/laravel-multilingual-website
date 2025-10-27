@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'پروژه ها', 'url' => route('projects.index')],
    ['label' => $project->title ?? 'ویرایش'],
    ['label' => 'ویرایش']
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

            // second button
            document.getElementById('button-image2').addEventListener('click', (event) => {
            event.preventDefault();

            inputId = 'secondimg';

            window.open('/file-manager/fm-button', 'fm', 'width=1400,height=800');
            });

             // third button
             document.getElementById('button-image3').addEventListener('click', (event) => {
            event.preventDefault();

            inputId = 'thirdimg';

            window.open('/file-manager/fm-button', 'fm', 'width=1400,height=800');
            });

             // forth button
             document.getElementById('button-image4').addEventListener('click', (event) => {
            event.preventDefault();

            inputId = 'forthimg';

            window.open('/file-manager/fm-button', 'fm', 'width=1400,height=800');
            });
        });

        // input
        let inputId = '';

        // set file link
        function fmSetLink($url) {
            document.getElementById(inputId).value = $url;
            switch(inputId){
                case'mainimg':
                    $("#masterimg").attr("src", $("#mainimg").val());
                break;
                case'secondimg':
                    $("#masterimg2").attr("src", $("#secondimg").val());
                break;
                case'thirdimg':
                    $("#masterimg3").attr("src", $("#thirdimg").val());
                break;
                case'forthimg':
                    $("#masterimg4").attr("src", $("#forthimg").val());
                break;
            }
        }
        </script>

        <script>
            CKEDITOR.replace('description'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
        </script>

        <script>
            $(document).ready(function()
            {
                if($('#active').val() == 1){
                    $('#waitdiv').hide();
                    $('#waiting').val('');
                }else{
                    $('#waitdiv').show();
                }

                $("#active").on('change' , function() {
                    if(this.value == 1){
                        $('#waitdiv').hide();
                        $('#waiting').val('');
                    }else{
                        $('#waitdiv').show();
                    }
                });
            });
        </script>

        <script>
              function draftsave() {
                document.getElementById("preview").value=1;
                document.theForm.submit();
            }
            function draftshow() {

                document.getElementById("project-details").style.display = '';
                document.querySelector("#temptitle").innerHTML = document.querySelector("[name='title']").value;
                document.querySelector("#tempimg1").src = document.querySelector("[name='mainimg']").value;
                document.querySelector("#tempdescription").innerHTML = CKEDITOR.instances.description.getData();
                document.querySelector("#tempclient").innerHTML = document.querySelector("[name='client']").value;
                document.querySelector("#tempcategory").innerHTML = document.querySelector("[name='category']").options[document.querySelector("[name='category']").selectedIndex].text;
                document.querySelector("#tempstatus").innerHTML = document.querySelector("[name='status']").options[document.querySelector("[name='status']").selectedIndex].text;
                document.querySelector("#tempdate").innerHTML = document.querySelector("[name='year']").options[document.querySelector("[name='year']").selectedIndex].text +'/'+ document.querySelector("[name='month']").options[document.querySelector("[name='month']").selectedIndex].text
               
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
                    <h3 class="card-title">فرم ایجاد پروژه</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form name="theForm" class="form-horizontal" action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="card-body">
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label m-2">تیتر پروژه</label>
                            <input required type="text" name="title" class="form-control" id="title" placeholder="تیتر پروژه را وارد کنید" value="{{ old('title' , $project->title) }}">
                        </div>       
                        <label class="col-form-label" for="active"> فعال بودن </label>
                        <select class="form-select" name="active" id="active">
                            <option value="1" {{ old('active') == '1' ? 'selected' : '' }} {{  $project->active == '1' ? 'selected' : '' }}> بله </option>
                            <option value="0" {{ old('active') == '0' ? 'selected' : '' }} {{  $project->active == '0' ? 'selected' : '' }}> خیر </option>
                        </select> 
                        <div class="form-group" id="waitdiv" style="display : none;">
                            <label for="waiting" class="col-sm-2 control-label m-2"> (روز) زمان انتظار </label>
                            <input type="number" name="waiting" class="form-control" id="waiting" placeholder="زمان انتظار را وارد کنید" value="{{ old('waiting' , $project->waiting) }}">
                        </div> 
                        <div class="form-group">
                            <label for="image_label">تصویر شاخص</label>
                            <div class="input-group mb-3">
                                <input required value="{{ old('mainimg' , $project->mainimg) }}" type="text" dir="ltr" id="mainimg" class="form-control" name="mainimg" aria-label="mainimg" aria-describedby="button-image">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg" class="w-25 rounded mx-auto d-block" src="{{ old('mainimg' , $project->mainimg) }}" alt="not found">
                        </div>
                        <div class="form-group">
                            <label for="image_label">تصویر دوم</label>
                            <div class="input-group mb-3">
                                <input  value="{{ old('secondimg' , $project->secondimg) }}" type="text" dir="ltr" id="secondimg" class="form-control" name="secondimg" aria-label="secondimg" aria-describedby="button-image">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image2">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg2" class="w-25 rounded mx-auto d-block" src="{{ old('secondimg' , $project->secondimg) }}" alt="not found">
                        </div>
                        <div class="form-group">
                            <label for="image_label">تصویر سوم</label>
                            <div class="input-group mb-3">
                                <input  value="{{ old('thirdimg' , $project->thirdimg) }}" type="text" dir="ltr" id="thirdimg" class="form-control" name="thirdimg" aria-label="thirdimg" aria-describedby="button-image">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image3">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg3" class="w-25 rounded mx-auto d-block" src="{{ old('thirdimg' , $project->thirdimg) }}" alt="not found">
                        </div>
                        <div class="form-group">
                            <label for="image_label">تصویر چهارم</label>
                            <div class="input-group mb-3">
                                <input  value="{{ old('forthimg' , $project->forthimg) }}" type="text" dir="ltr" id="forthimg" class="form-control" name="forthimg" aria-label="forthimg" aria-describedby="button-image">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image4">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg4" class="w-25 rounded mx-auto d-block" src="{{ old('forthimg' , $project->forthimg) }}" alt="not found">
                        </div>
                        <div class="form-group">
                            <label for="description" class="col-sm-2 control-label m-2"> توضیحات </label>
                            <textarea required class="form-control" name="description" id="description" cols="30" rows="10">{{ old('description', $project->description) }}</textarea>
                        </div>
                        <label class="col-form-label" for="pin">پین کردن پروژه</label>
                        <select class="form-select" name="pin" id="pin">
                            <option value="0" {{ old('pin') == '0' ? 'selected' : '' }} {{  $project->pin == '0' ? 'selected' : '' }}> خیر </option>
                            <option value="1" {{ old('pin') == '1' ? 'selected' : '' }} {{  $project->pin == '1' ? 'selected' : '' }}> بله </option>
                        </select> 
                        <div class="form-group">
                            <label for="client" class="col-sm-2 control-label m-2"> مشتری </label>
                            <input required type="text" name="client" class="form-control" id="client" placeholder=" نام مشتری را وارد کنید " value="{{ old('client', $project->client) }}">
                        </div>  
                        <div class="row">
                            <div class="col">
                                <label class="col-form-label-sm" for="month">ماه</label>
                                <select class="form-select form-select-sm" name="month" id="month">
                                @for ($i = 1; $i < 13; $i++)
                                <option value="{{ $i }}" {{ old('month') == $i ? 'selected' : '' }} {{ $project->month == $i ? 'selected' : '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                            </div>
                            <div class="col">
                            <label class="col-form-label-sm" for="year">سال</label>
                                <select class="form-select form-select-sm" name="year" id="year">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                <option value="{{ $i }}" {{ old('year') == $i ? 'selected' : '' }} {{ $project->year == $i ? 'selected' : ''}}>{{$i}}</option>
                                @endfor
                                </select>  
                            </div>
                        </div>
                        <label class="col-form-label" for="category">دسته</label>
                        <select class="form-select" name="category" id="category">
                            <option value="remodeling" {{ old('category') == 'remodeling' ? 'selected' : '' }} {{ $project->category == 'remodeling' ? 'selected' : ''}}>عملیات خاکی</option>
                            <option value="construction" {{ old('category') == 'construction' ? 'selected' : '' }} {{ $project->category == 'construction' ? 'selected' : ''}}> عملیات سیویل</option>
                            <option value="repairs" {{ old('category') == 'repairs' ? 'selected' : '' }} {{ $project->category == 'repairs' ? 'selected' : ''}}> تعمیرات تخصصی</option>
                            <option value="design" {{ old('category') == 'design' ? 'selected' : '' }} {{ $project->category ==  'design' ? 'selected' : ''}}> تولید مواد شیمیایی</option>
                        </select> 
                        <label class="col-form-label" for="status">وضعیت</label>
                        <select class="form-select" name="status" id="status">
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }} {{  $project->status == '0' ? 'selected' : '' }}> به اتمام رسیده </option>
                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }} {{  $project->status == '1' ? 'selected' : '' }}>  در حال اجرا </option>
                        </select> 
                        <div class="form-group">
                            <label for="metadesc" class="col-sm-2 control-label m-2"> متن seo (حداکثر 160 کارکتر) </label>
                            <textarea class="form-control" name="metadesc" id="metadesc" cols="30" rows="3" maxlength="160">{{ old('metadesc' , $project->metadesc) }}</textarea>
                        </div> 
                        <input style="display:none;" type="text" name="preview" class="form-control" id="preview" value="0">
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">@if($project->preview)ذخیره تغییرات و فعال سازی @else  ذخیره تغییرات @endif</button>
                        <button onClick="draftsave()" class="btn btn-outline-primary"> ذخیره به عنوان پیش فرض </button>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-danger float-left">لغو</a>
                    </div>
                    <!-- /.card-footer -->
                </form>
                <div class="d-flex justify-content-end">
                    <button onClick="draftshow()" class="btn btn-dark"> پیش نمایش </button>
                </div>
            </div>
        </div>
    </div>
       <!-- ======= Projet Details Section ======= -->
       <section id="project-details" class="project-details" style="display:none;">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="d-flex justify-content-center">
        <div class="position-relative w-75" dir="rtl">
          <div class="slides-1 portfolio-details-slider swiper">
            <div class="swiper-wrapper align-items-center">
                <div class="swiper-slide">
                  <img id="tempimg1" src="">
                </div>
            </div>
            <div class="swiper-pagination"></div>
          </div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>

        </div>
      </div>

        <div class="row justify-content-between gy-4 mt-4"  id="portOrmos">

          <div class="col-lg-8">
            <div class="portfolio-description removeal" id="imgresponsive">
              <h2 id="temptitle"> </h2>
              <div id="tempdescription"></div>

            </div>
          </div>

          <div class="col-lg-3">
            <div class="portfolio-info">
              <h3>اطلاعات پروژه</h3>
              <ul>
                <li><strong>دسته بندی</strong> <span id="tempcategory"></span></li>
                <li><strong> کارفرما </strong> <span id="tempclient"> </span></li>
                <li><strong> وضعیت </strong> <span id="tempstatus"></span></li>
                <li><strong> تاریخ پروژه </strong> <span id="tempdate"></span></li>
              </ul>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Projet Details Section -->
@endcomponent
