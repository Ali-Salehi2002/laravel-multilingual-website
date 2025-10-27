@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'محصولات', 'url' => route('products.index')],
    ['label' => $product->title ?? 'ویرایش'],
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

            inputId = 'dmainimg';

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
            $('#categories').select2({
                'placeholder' : 'دسترسی مورد نظر را انتخاب کنید'
            })


            let changeAttributeValues = (event , id) => {
                let valueBox = $(`select[name='attributes[${id}][value]']`);


                //
                $.ajaxSetup({
                    headers : {
                        'X-CSRF-TOKEN' : document.head.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type' : 'application/json'
                    }
                })
                //
                $.ajax({
                    type : 'POST',
                    url : '/admin/attribute/values',
                    data : JSON.stringify({
                        name : event.target.value
                    }),
                    success : function(res) {
                        valueBox.html(`
                            <option value="" selected>انتخاب کنید</option>
                            ${
                            res.data.map(function (item) {
                                return `<option value="${item}">${item}</option>`
                            })
                        }
                        `);
                    }
                });
            }

            let createNewAttr = ({ attributes , id }) => {

                return `
                    <div class="row" id="attribute-${id}">
                        <div class="col-5">
                            <div class="form-group">
                                 <label>عنوان ویژگی</label>
                                 <select name="attributes[${id}][name]" onchange="changeAttributeValues(event, ${id});" class="attribute-select form-control">
                                    <option value="">انتخاب کنید</option>
                                    ${
                    attributes.map(function(item) {
                        return `<option value="${item}">${item}</option>`
                    })
                }
                                 </select>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="form-group">
                                 <label>مقدار ویژگی</label>
                                 <select name="attributes[${id}][value]" class="attribute-select form-control">
                                        <option value="">انتخاب کنید</option>
                                 </select>
                            </div>
                        </div>
                         <div class="col-2">
                            <label >اقدامات</label>
                            <div>
                                <button type="button" class="btn btn-sm btn-warning" onclick="document.getElementById('attribute-${id}').remove()">حذف</button>
                            </div>
                        </div>
                    </div>
                `
            }

            $('#add_product_attribute').click(function() {
                let attributesSection = $('#attribute_section');
                let id = attributesSection.children().length;

                let attributes = $('#attributes').data('attributes');

                attributesSection.append(
                    createNewAttr({
                        attributes,
                        id
                    })
                );

                $('.attribute-select').select2({ tags : true });
            });

            $('.attribute-select').select2({ tags : true });
            $(document).ready(function() {
                $('.categoryselect2').select2();
            });
        </script>
        <script>
            CKEDITOR.replace('description'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
            CKEDITOR.replace('usage'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
            CKEDITOR.replace('howto'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
            CKEDITOR.replace('benefits'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
            CKEDITOR.replace('safety'  , {filebrowserImageBrowseUrl: '/file-manager/ckeditor'});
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
                document.querySelector("#catlink").innerHTML = document.querySelector("#categories").options[document.querySelector("#categories").selectedIndex].text;
                document.querySelector("#tempdescription").innerHTML = CKEDITOR.instances.description.getData();
                document.querySelector("#tempusage").innerHTML =  CKEDITOR.instances.usage.getData();
                document.querySelector("#tempvalue").innerHTML = document.querySelector("[name='value']").value;
                document.querySelector("#temphowto").innerHTML = CKEDITOR.instances.howto.getData();
                document.querySelector("#tempbenefits").innerHTML = CKEDITOR.instances.benefits.getData();
                document.querySelector("#tempsafty").innerHTML = CKEDITOR.instances.safety.getData();
                document.querySelector("#tempenvironment").innerHTML = document.querySelector("[name='environment']").value;
                document.querySelector("#tempexprationtime").innerHTML = document.querySelector("[name='exprationtime']").value;
                document.querySelector("#tempbag").innerHTML = document.querySelector("[name='bag']").value;
                $("#tempattr tr").remove(); 
                const attrs = document.querySelectorAll(`select[name^="attribute"]`);   
                for(let i=0 ; i < attrs.length/2 ; i++){
                    const row = document.createElement("tr");
                    for (let j = i*2 ; j < i*2+2 ; j++) {
                        const cell = document.createElement("td");
                        const cellText = document.createTextNode(attrs[j].value);
                        cell.appendChild(cellText);
                        row.appendChild(cell);
                    }
                    document.querySelector("#tempattr").appendChild(row);
                }
                var el = document.querySelector('.removeal');
                el.innerHTML = el.innerHTML.replace(/&nbsp;/g,' ');
                $('#imgresponsive').find('img').addClass('img-fluid');
                $('#imgresponsive').find('img').css('height', 'auto');
            }
        </script>
    @endslot

    <div class="row" dir="rtl">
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
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">فرم ویرایش محصول</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <div id="attributes" data-attributes="{{ json_encode(\App\Models\Attribute::all()->pluck('name')) }}"></div>
                <form name="theForm" class="form-horizontal" action="{{ route('products.update' , $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="card-body">
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label">نام محصول</label>
                            <input required type="text" name="title" class="form-control" id="inputEmail3" placeholder="نام محصول را وارد کنید" value="{{ old('title' , $product->title) }}">
                        </div>
                        <div class="form-group mt-2">
                            <label for="mainimg" class="col-sm-2 control-label m-2"> آپلود تصویر شاخص </label>
                            <div class="input-group mb-3">
                                <input required dir="ltr" type="text" id="mainimg" class="form-control" name="mainimg" aria-label="Image" aria-describedby="button-image"  value="{{  old('mainimg' , $product->mainimg) }}" >
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="button-image">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg" class="w-25 rounded mx-auto d-block" src="{{ old('mainimg' , $product->mainimg) }}" alt="not found"><hr>
                        </div>
                        <div class="form-group">
                            <label for="dmainimg" class="col-sm-2 control-label m-2"> آپلود تصویر مهو </label>
                            <div class="input-group">
                                <input required dir="ltr" type="text" id="dmainimg" class="form-control" name="dmainimg" aria-label="Image" aria-describedby="button-image"  value="{{  old('dmainimg' , $product->dmainimg) }}" >
                                <div class="input-group-append">    
                                    <button class="btn btn-outline-secondary" type="button" id="button-image2">انتخاب</button>
                                </div>
                            </div>
                            <img id="masterimg" class="w-25 rounded mx-auto d-block" src="{{ old('mainimg' , $product->dmainimg) }}" alt="not found"><hr>
                        </div>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label">توضیحات</label>
                            <textarea required class="form-control" name="description" id="description" cols="30" rows="10">{{ old('description',$product->description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="usage" class="col-sm-2 control-label m-2">مـوارد کـاربرد</label>
                            <textarea required style="white-space: pre-wrap;" class="form-control" name="usage" id="usage"  cols="30" rows="5">{{ old('usage',$product->usage) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="value" class="col-sm-2 control-label m-2">مقدار مصرف</label>
                            <input required type="text" name="value" class="form-control" id="value" placeholder="میزان مصرف را وارد کنید" value="{{ old('value' , $product->value) }}">
                        </div>
                        <div class="form-group">
                            <label for="howto" class="col-sm-2 control-label m-2">نحوه مصرف</label>
                            <textarea required style="white-space: pre-wrap;" class="form-control" name="howto" id="howto"  cols="30" rows="5">{{ old('howto',$product->howto) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="benefits" class="col-sm-2 control-label m-2"> خواص و اثرات </label>
                            <textarea required style="white-space: pre-wrap;" class="form-control" name="benefits" id="benefits"  cols="30" rows="5">{{ old('benefits',$product->benefits) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="safety" class="col-sm-2 control-label m-2"> حفاظت و ایمنی </label>
                            <textarea required style="white-space: pre-wrap;" class="form-control" name="safety" id="safety"  cols="30" rows="5">{{ old('safety',$product->safety) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="environment" class="col-sm-2 control-label m-2">  شرایط نگه داری  </label>
                            <input  required type="text" name="environment" class="form-control" id="environment" placeholder="شرایط نگه داری را وارد کنید" value="{{ old('environment',$product->environment) }}">
                        </div>
                        <div class="form-group">
                            <label for="exprationtime" class="col-sm-2 control-label m-2"> مدت نگه داری</label>
                            <input  required type="text" name="exprationtime" class="form-control" id="exprationtime" placeholder=" مدت نگه داری را وارد کنید" value="{{ old('exprationtime',$product->exprationtime) }}">
                        </div>
                        <div class="form-group">
                            <label for="bag" class="col-sm-2 control-label m-2"> بسته بندی </label>
                            <input  required type="text" name="bag" class="form-control" id="bag" placeholder=" بسته بندی را وارد کنید" value="{{ old('bag',$product->bag) }}">
                        </div>
                        <div class="form-group">
                            <label for="categories" class="col-sm-2 control-label"> دسته بندی ها </label>
                            <select class="form-control categoryselect2" name="categories" id="categories">
                                @foreach(\App\Models\Category::where('parent', '=', 0)->get() as $category)
                                    <option value="{{ $category->id }}" {{ old('categories') == $category->id ? 'selected' : '' }} {{ $product->categories[0]['id'] == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @foreach(\App\Models\Category::where('parent', '=', $category->id)->get() as $sub)
                                        <option value="{{ $sub->id }}" {{ old('categories') == $sub->id ? 'selected' : '' }} {{  $product->categories[0]['id'] == $sub->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $sub->name }}</option>
                                        @foreach(\App\Models\Category::where('parent', '=', $sub->id)->get() as $subsequence)
                                            <option value="{{ $subsequence->id }}" {{ old('categories') == $subsequence->id ? 'selected' : '' }} {{  $product->categories[0]['id'] == $subsequence->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $subsequence->name }}</option>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="metadesc" class="col-sm-2 control-label m-2"> متن seo (حداکثر 160 کارکتر) </label>
                            <textarea class="form-control" name="metadesc" id="metadesc" cols="30" rows="3" maxlength="160">{{ old('metadesc' , $product->metadesc) }}</textarea>
                        </div> 
                        <input style="display:none;" type="text" name="preview" class="form-control" id="preview" value="0">
                        <h6 class="mt-3 mb-3">ویژگی محصول</h6>
                        <hr>
                        <div id="attribute_section">
                            @foreach($product->attributes as $attribute)
                                <div class="row" id="attribute-{{ $loop->index }}">
                                    <div class="col-5">
                                        <div class="form-group">
                                            <label>عنوان ویژگی</label>
                                            <select name="attributes[{{ $loop->index }}][name]" onchange="changeAttributeValues(event, {{ $loop->index }});" class="attribute-select form-control">
                                                <option value="">انتخاب کنید</option>
                                                @foreach(\App\Models\Attribute::all() as $attr)
                                                    <option value="{{ $attr->name }}" {{ $attr->name ==  $attribute->name ? 'selected' : '' }}>{{ $attr->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="form-group">
                                            <label>مقدار ویژگی</label>
                                            <select name="attributes[{{ $loop->index }}][value]" class="attribute-select form-control">
                                                <option value="">انتخاب کنید</option>
                                                @foreach($attribute->values as $value)
                                                    <option value="{{ $value->value }}" {{ $value->id  === $attribute->pivot->value_id ? 'selected' : '' }}>{{ $value->value }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <label >اقدامات</label>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-warning" onclick="document.getElementById('attribute-{{ $loop->index }}').remove()">حذف</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button class="btn btn-sm btn-danger mt-2" type="button" id="add_product_attribute">ویژگی جدید</button>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                    <button type="submit" class="btn btn-success">@if($product->preview)ذخیره تغییرات و فعال سازی @else  ذخیره تغییرات @endif</button>
                        <button onClick="draftsave()" class="btn btn-outline-primary"> ذخیره به عنوان پیش فرض </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-danger">لغو</a>
                    </div><!-- /.card-footer -->
                </form>
                <div class="d-flex justify-content-end">
                    <button onClick="draftshow()" class="btn btn-dark"> پیش نمایش </button>
                </div>
            </div>
        </div>
    </div>

       <!-- ======= Product Details Section ======= -->
    <section id="blog" class="blog" style="display:none;">
      <div data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5">
          <div class="col-lg-2"></div>
          <div class="col-lg-8">
            <article class="blog-details">
              <div class="d-flex justify-content-center">
                <img id="tempimg" src="" class="w-100 w-md-50 w-lg-50">
              </div>
              <div id="imgresponsive">
              <h2 class="title">  </h2> <br>
              <span> دسته : </span><br>
                  <a id="catlink" href="#"></a>
              <div class="content removeal">
                <div id="tempdescription"></div>
                <h3 dir="rtl">مـوارد کـاربرد</h3>
                <div id="tempusage"></div>
                <section id="features" class="features" dir="rtl">
                <div data-aos="fade-up">
                  <ul class="nav nav-tabs row  g-2 d-flex">
                  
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
                    <h4> مـشخصات </h4>
                    </a>
                    </li><!-- End tab nav item -->

                  </ul>

                    <div class="tab-content">
                    
                    <div class="tab-pane active show" id="tab-1">
                      <div class="row">
                        <h3> مقدار مصرف: </h3>
                        <p id="tempvalue"></p>
                        <h3> نحوه مصرف: </h3>
                        <p id="temphowto"></p>
                      </div>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-2">
                        <p id="tempbenefits"></p>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-3">
                      <p id="tempsafty"></p>
                    </div><!-- End tab content item -->

                    <div class="tab-pane" id="tab-4">
                    <table class="table table-hover table-bordered text-center">
                      <tbody id="tempattr">

                      </tbody>
                    </table>
                    </div><!-- End tab content item -->

                  </div>
                </div>
                </section><!-- End Features Section -->
                <hr>
                <h3 dir="rtl"> مـلاحظات </h3>
                <ul dir="rtl">
                  <li> شرایط نگه داری: </li><p id="tempenvironment"></p>
                  <li> مدت نگه داری: </li><p id="tempexprationtime"></p>
                  <li> بسته بندی: </li><p id="tempbag"></p>
                </ul>
                <hr>
                <strong dir="rtl"> جهت اطلاع از قیمت و ارسال سفارش لطفا با دفتر تماس حاصل فرمایید. </strong>
                </div>
              </div><!-- End post content -->

            </article><!-- End blog post -->
          </div>
          <div class="col-lg-2"></div>
        </div>

      </div>
    </section><!-- End Product Details Section -->
@endcomponent
