@extends('layouts.welcome')

@section('content')
  <!-- ======= Breadcrumbs ======= -->
  <div class="breadcrumbs d-flex align-items-center" style="background-image: url('/img/breadcrumbs-bg.webp');">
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
                    <div class="card-body">
                        <h2 class="title">فرم استخدام</h2><br>
                        <p>پر کردن فیلدهای با نماد 
                          <lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon>
                           الزامی میباشد</p>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form  action="{{ route('recruitment.store') }}" method="POST">
                            @csrf
                        
                            <hr><h4 class="mt-4"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon>اطلاعات شخصی<h4><br>

                            <div class="row">
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="name"> نام و نام خانوادگی: </label>
                                <input type="text"  value="{{ old('name') }}" name="name" id="name" class="form-control" placeholder="نام و نام خانوادگی">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="fathername"> نام پدر: </label>
                                <input type="text"  value="{{ old('fathername') }}" name="fathername" id="fathername" class="form-control" placeholder="نام پدر">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="shenasnamenumber"> شماره شناسنامه: </label>
                                <input type="number"  value="{{ old('shenasnamenumber') }}" name="shenasnamenumber" id="shenasnamenumber" class="form-control" placeholder="شماره شناسنامه">
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="birthday"> تاریخ تولد: </label>
                                <select class="form-select form-select-sm" name="birthday" id="birthday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('birthday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="birthmonth"></label>
                                <select class="form-select form-select-sm" name="birthmonth" id="birthmonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('birthmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="birthyear"></label>
                                <select class="form-select form-select-sm" name="birthyear" id="birthyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('birthyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="codemeli"> کد ملی: </label>
                                <input type="number"  value="{{ old('codemeli') }}" name="codemeli" id="codemeli" class="form-control" placeholder=" کد ملی ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="shenasnamedate"> تاریخ و محل صدور شناسنامه: </label>
                                <input type="text"  value="{{ old('shenasnamedate') }}" name="shenasnamedate" id="shenasnamedate" class="form-control" placeholder=" تاریخ و محل صدور شناسنامه ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="birthplace"> محل تولد: </label>
                                <input type="text"  value="{{ old('birthplace') }}" name="birthplace" id="birthplace" class="form-control" placeholder=" محل تولد ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="religion"> دین (مذهب):</label>
                                <input type="text"  value="{{ old('religion') }}" name="religion" id="religion" class="form-control" placeholder=" دین (مذهب) ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="marriage"> وضعیت تأهل: </label>
                              <select class="form-select form-select-sm" name="marriage" id="marriage">
                                <option selected value="0" {{ old('marriage') == 0 ? 'selected': '' }}>مجرد</option>
                                <option value="1" {{ old('marriage') == 1 ? 'selected': '' }}>متاهل</option>
                              </select> 
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="nationality"> ملیت: </label>
                                <input type="text"  value="{{ old('nationality') }}" name="nationality" id="nationality" class="form-control" placeholder=" ملیت ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="children"> تعداد فرزندان: </label>
                                <input type="number"  value="{{ old('children') }}" name="children" id="children" class="form-control" placeholder=" تعداد فرزندان ">
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="soldier"> خدمت نظام وظیفه: </label>
                              <select class="form-select form-select-sm" name="soldier" id="soldier">
                                <option selected value="1" {{ old('soldier') == 1 ? 'selected': '' }}>انجام داده</option>
                                <option value="0" {{ old('soldier') == 0 ? 'selected': '' }}> معاف از خدمت </option>
                              </select> 
                              </div>
                              <div class="col-md-4 mb-5">
                              <label class="col-form-label-sm" for="dissmissed"> ذکر نوع و علت معافیت: </label>
                                <input type="text"  value="{{ old('dissmissed') }}" name="dissmissed" id="dissmissed" class="form-control" placeholder=" ذکر نوع و علت معافیت ">
                              </div> 
                            </div>
                              
                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon> سوابق تحصیلی و آموزشی (به ترتیب آخرین مدرک تحصیلی) <h4><br>

                            <div class="row">
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="degree"> مدرک تحصیلی: </label>
                                <input type="text"  value="{{ old('degree') }}" name="degree" id="degree" class="form-control" placeholder=" مدرک تحصیلی">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="fildofstudy"> رشته تحصیلی: </label>
                                <input type="text"  value="{{ old('fildofstudy') }}" name="fildofstudy" id="fildofstudy" class="form-control" placeholder="رشته تحصیلی ">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="avragescore"> معدل کل: </label>
                                <input type="text"  value="{{ old('avragescore') }}" name="avragescore" id="avragescore" class="form-control" placeholder="معدل کل ">
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="beginingdateday">تاریخ شروع:</label>
                                <select class="form-select form-select-sm" name="beginingdateday" id="beginingdateday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('beginingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="beginingdatemonth"></label>
                                <select class="form-select form-select-sm" name="beginingdatemonth" id="beginingdatemonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('beginingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="beginingdateyear"></label>
                                <select class="form-select form-select-sm" name="beginingdateyear" id="beginingdateyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('beginingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="endingdateday">تاریخ پایان:</label>
                                <select class="form-select form-select-sm" name="endingdateday" id="endingdateday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('endingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="endingdatemonth"></label>
                                <select class="form-select form-select-sm" name="endingdatemonth" id="endingdatemonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('endingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="endingdateyear"></label>
                                <select class="form-select form-select-sm" name="endingdateyear" id="endingdateyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('endingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="uniname"> نام مؤسسه آموزشی: </label>
                                <input type="text"  value="{{ old('uniname') }}" name="uniname" id="uniname" class="form-control" placeholder=" نام مؤسسه آموزشی">
                              </div>
                              <div class="col-md-4 mb-5">
                                <label class="col-form-label-sm" for="uniplace"> شهر-کشور: </label>
                                <input type="text"  value="{{ old('uniplace') }}" name="uniplace" id="uniplace" class="form-control" placeholder=" شهر-کشور">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"> آشنایی به زبان های خارجی <h4><br>
                            
                            <div class="row">
                              <div class="col-md-3">
                                <label class="col-form-label-sm" for="foreignlanguage"> نام زبان خارجی: </label>
                                <input type="text"  value="{{ old('foreignlanguage') }}" name="foreignlanguage" id="foreignlanguage" class="form-control" placeholder="نام زبان خارجی  ">
                              </div>
                              <div class="col-md-3">
                                <label class="col-form-label-sm" for="reading"> خواندن: </label>
                                <select class="form-select form-select-sm" name="reading" id="reading">
                                <option selected value="25" {{ old('reading') == 25 ? 'selected': '' }}>ضعیف</option>
                                <option value="50" {{ old('reading') == 50 ? 'selected': '' }}> متوسط </option>
                                <option value="75" {{ old('reading') == 70 ? 'selected': '' }}> خوب </option>
                                <option value="100" {{ old('reading') == 100 ? 'selected': '' }}> عالی </option>
                                </select>
                              </div>
                              <div class="col-md-3">
                                <label class="col-form-label-sm" for="writing"> نوشتن: </label>
                                <select class="form-select form-select-sm" name="writing" id="writing">
                                <option selected value="25" {{ old('writing') == 25 ? 'selected': '' }}>ضعیف</option>
                                <option value="50" {{ old('writing') == 50 ? 'selected': '' }}> متوسط </option>
                                <option value="75" {{ old('writing') == 75 ? 'selected': '' }}> خوب </option>
                                <option value="100" {{ old('writing') == 100 ? 'selected': '' }}> عالی </option>
                                </select>
                              </div>
                              <div class="col-md-3 mb-5">
                                <label class="col-form-label-sm" for="speaking"> مکالمه: </label>
                                <select class="form-select form-select-sm" name="speaking" id="speaking">
                                <option selected value="25" {{ old('speaking') == 25 ? 'selected': '' }}>ضعیف</option>
                                <option value="50" {{ old('speaking') == 50 ? 'selected': '' }}> متوسط </option>
                                <option value="75" {{ old('speaking') == 75 ? 'selected': '' }}> خوب </option>
                                <option value="100" {{ old('speaking') == 100 ? 'selected': '' }}> عالی </option>
                                </select>
                              </div>
                            </div> 

                            <hr><h4 class="mt-5"> آشنایی به کامپیوتر <h4><br>
                            
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="windows" id="windows" value="windowss" {{ old('windows') == 'windowss' ? 'checked': '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="windows">windows</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="Access" id="Access" value="Accesss" {{ old('Access') == 'Accesss' ? 'checked': '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="Access">Access</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="Excel" id="Excel" value="Excels" {{ old('Excel') == 'Excels' ? 'checked': '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="Excel">Excel</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="word" id="word" value="words" {{ old('word') == 'words' ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="word">word</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="Internet" id="Internet" value="Internets" {{ old('Internet') == 'Internets' ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="Internet">Internet</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="PowerPoint" id="PowerPoint" value="PowerPoints" {{ old('PowerPoint') == 'PowerPoints' ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="PowerPoint">PowerPoint</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="type" id="type" value="types" {{ old('type') == 'types' ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="type">type</label>
                            </div>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="othercomputer" id="othercomputer" value="othercomputers" {{ old('othercomputer') == 'othercomputers' ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:15px;" for="othercomputer">سایر</label>
                            </div>
                            <p class="mt-3 mb-2" style="font-size:18px;">گواهینامه دوره های فنی و حرفه ای یا مؤسسات آموزش عالی</p>
                            <div class="row">
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="curse"> نام دوره آموزشی: </label>
                                <input type="text"  value="{{ old('curse') }}" name="curse" id="curse" class="form-control" placeholder=" نام دوره آموزشی">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="cursedepartment"> نام مؤسسه آموزشی: </label>
                                <input type="text"  value="{{ old('cursedepartment') }}" name="cursedepartment" id="cursedepartment" class="form-control" placeholder="نام مؤسسه آموزشی  ">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="cursetime"> مدت دوره: </label>
                                <input type="text"  value="{{ old('cursetime') }}" name="cursetime" id="cursetime" class="form-control" placeholder=" مدت دوره ">
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="cursebeginingday">تاریخ شروع:</label>
                                <select class="form-select form-select-sm" name="cursebeginingday" id="cursebeginingday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('cursebeginingday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="cursebeginingmonth"></label>
                                <select class="form-select form-select-sm" name="cursebeginingmonth" id="cursebeginingmonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('cursebeginingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="cursebeginingyear"></label>
                                <select class="form-select form-select-sm" name="cursebeginingyear" id="cursebeginingyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('cursebeginingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="curseendingday">تاریخ پایان:</label>
                                <select class="form-select form-select-sm" name="curseendingday" id="curseendingday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('curseendingday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="curseendingmonth"></label>
                                <select class="form-select form-select-sm" name="curseendingmonth" id="curseendingmonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('curseendingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="curseendingyear"></label>
                                <select class="form-select form-select-sm" name="curseendingyear" id="curseendingyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('curseendingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4 mb-5">
                                <label class="col-form-label-sm" for="cursedescription"> توضیحات: </label>
                                <input type="text"  value="{{ old('cursedescription') }}" name="cursedescription" id="cursedescription" class="form-control" placeholder=" توضیحات">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon> سوابق شغلی <h4><br>

                            <div class="row">
                              <div class="col-md-12">
                              <label class="col-form-label-sm" for="sesonedworker"> وضعیت </label>
                                <select class="form-select form-select-sm" name="sesonedworker" id="sesonedworker">
                                  <option value="0" {{ old('sesonedworker') == 0 ? 'selected': '' }}>سابقه شغلی دارم</option>
                                  <option value="1" {{ old('sesonedworker') == 1 ? 'selected': '' }}>سابقه شغلی ندارم</option>
                                </select>  
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="oldcompany"> نام شرکت </label>
                                <input type="text"  value="{{ old('oldcompany') }}" name="oldcompany" id="oldcompany" class="form-control" placeholder="نام شرکت ">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="oldactivity"> نوع فعالیت </label>
                                <input type="text"  value="{{ old('oldactivity') }}" name="oldactivity" id="oldactivity" class="form-control" placeholder=" نوع فعالیت">
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldbiginingday">تاریخ شروع:</label>
                                <select class="form-select form-select-sm" name="oldbiginingday" id="oldbiginingday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('oldbiginingday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldbiginingmonth"></label>
                                <select class="form-select form-select-sm" name="oldbiginingmonth" id="oldbiginingmonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('oldbiginingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldbiginingyear"></label>
                                <select class="form-select form-select-sm" name="oldbiginingyear" id="oldbiginingyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('oldbiginingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-12"></div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldendingday">تاریخ پایان:</label>
                                <select class="form-select form-select-sm" name="oldendingday" id="oldendingday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('oldendingday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldendingmonth"></label>
                                <select class="form-select form-select-sm" name="oldendingmonth" id="oldendingmonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('oldendingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col">
                              <label class="col-form-label-sm" for="oldendingyear"></label>
                                <select class="form-select form-select-sm" name="oldendingyear" id="oldendingyear">
                                @for ($i = 1402; $i > 1329 ; $i--)
                                  <option value="{{ $i }}" {{ old('oldendingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="oldplace"> سمت </label>
                                <input type="text"  value="{{ old('oldplace') }}" name="oldplace" id="oldplace" class="form-control" placeholder=" سمت">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="oldstop"> علت قطع همکاری </label>
                                <input type="text"  value="{{ old('oldstop') }}" name="oldstop" id="oldstop" class="form-control" placeholder=" علت قطع همکاری">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="oldsalary"> حقوق ماهیانه(ریال) </label>
                                <input type="number"  value="{{ old('oldsalary') }}" name="oldsalary" id="oldsalary" class="form-control" placeholder=" حقوق ماهیانه(ریال)">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon>  پرسش های فردی <h4><br>

                            <div class="row">
                            <div class="col-md-4">
                              <label class="col-form-label-sm" for="startingdateday">تاریخی که امکان شروع همکاری دارید:</label>
                                <select class="form-select form-select-sm" name="startingdateday" id="startingdateday">
                                @for ($i = 1; $i < 32; $i++)
                                  <option value="{{ $i }}" {{ old('startingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="startingdatemonth"></label>
                                <select class="form-select form-select-sm" name="startingdatemonth" id="startingdatemonth">
                                @for ($i = 1; $i < 13; $i++)
                                  <option value="{{ $i }}" {{ old('startingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                              <label class="col-form-label-sm" for="startingdateyear"></label>
                                <select class="form-select form-select-sm" name="startingdateyear" id="startingdateyear">
                                @for ($i = 1402; $i < 1404 ; $i++)
                                  <option value="{{ $i }}" {{ old('startingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                                @endfor
                                </select>  
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="workingtype"> نوع همکاری: </label>
                                <select class="form-select form-select-sm" name="workingtype" id="workingtype">
                                <option selected value="0" {{ old('workingtype') == 0 ? 'selected': '' }}>نیمه وقت</option>
                                <option value="1" {{ old('workingtype') == 1 ? 'selected': '' }}> تمام وقت </option>
                                </select>
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="salerydemand"> میزان حقوق درخواستی (ریال): </label>
                                <input type="number"  value="{{ old('salerydemand') }}" name="salerydemand" id="salerydemand" class="form-control" placeholder=" میزان حقوق درخواستی (ریال)">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="voucher"> کسی از کارکنان شرکت را میشناسید  </label>
                                <select class="form-select form-select-sm" name="voucher" id="voucher">
                                <option selected value="0" {{ old('voucher') == 0 ? 'selected': '' }}>خیر</option>
                                <option value="1" {{ old('voucher') == 1 ? 'selected': '' }}> بله </option>
                                </select>
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="vouchesrname"> نام شخصی که میشناسید: </label>
                                <input type="text"  value="{{ old('vouchesrname') }}" name="vouchesrname" id="vouchesrname" class="form-control" placeholder="نام شخصی که میشناسید ">
                              </div>
                              <div class="col-md-4">
                                <label class="col-form-label-sm" for="familarity"> نحوه و میزان آشنایی با شرکت: </label>
                                <input type="text"  value="{{ old('familarity') }}" name="familarity" id="familarity" class="form-control" placeholder="نحوه و میزان آشنایی با شرکت ">
                              </div>
                              <div class="col-md-12">
                                <label class="col-form-label-sm" for="crimehistory"> سابقه بازداشت یا محکومیت کیفری: </label>
                                <input type="text"  value="{{ old('crimehistory') }}" name="crimehistory" id="crimehistory" class="form-control" placeholder=" ">
                              </div>
                              <div class="col-md-12">
                                <label class="col-form-label-sm" for="helthsituation"> آیا از سلامت کامل برخوردارید؟ توضیح دهید. </label>
                                <input type="text"  value="{{ old('helthsituation') }}" name="helthsituation" id="helthsituation" class="form-control" placeholder=" ">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon>  اطلاعات بیمه ای <h4><br>
                            <p style="font-size : 15px;">در صورت نداشتن سابقه پرداخت بیمه این بخش را خالی بگذارید .</p>
                            <div class="form-check form-check-inline">
                              <input class="form-check-input-sm" type="checkbox" name="insuranced" id="insuranced" name="insuranced" value="1" {{ old('insuranced') == 1 ? 'checked' : '' }}>
                              <label class="form-check-label"  style="font-size:18px;" for="insuranced">قبل از فعالیت در شرکت دارای سابقه پرداخت بیمه هستم .</label>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="insurencetime"> تعداد سال: </label>
                                <input type="number"  value="{{ old('insurencetime') }}" name="insurencetime" id="insurencetime" class="form-control" placeholder="تعداد ماه ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="insurencenumber"> شماره بیمه: </label>
                                <input type="number"  value="{{ old('insurencenumber') }}" name="insurencenumber" id="insurencenumber" class="form-control" placeholder=" شماره بیمه">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon>  اطلاعات تماس <h4><br>

                            <div class="row">
                              <p class="mt-4" style="font-size:18px;"> دو نفر از کسانیکه شما را به خوبی می شناسند که در موارد ضروری قادر به پاسخگویی باشند. </p>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="callmemberone"> نام و نام خانوادگی: </label>
                                <input type="text"  value="{{ old('callmemberone') }}" name="callmemberone" id="callmemberone" class="form-control" placeholder="نام و نام خانوادگی ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="callmembertwo"> نام و نام خانوادگی: </label>
                                <input type="text"  value="{{ old('callmembertwo') }}" name="callmembertwo" id="callmembertwo" class="form-control" placeholder="نام و نام خانوادگی ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="callrelationone"> نسبت: </label>
                                <input type="text"  value="{{ old('callrelationone') }}" name="callrelationone" id="callrelationone" class="form-control" placeholder="نسبت ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="callrelationtwo"> نسبت: </label>
                                <input type="text"  value="{{ old('callrelationtwo') }}" name="callrelationtwo" id="callrelationtwo" class="form-control" placeholder="نسبت ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="calljobone"> شغل: </label>
                                <input type="text"  value="{{ old('calljobone') }}" name="calljobone" id="calljobone" class="form-control" placeholder="شغل ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="calljobtwo"> شغل: </label>
                                <input type="text"  value="{{ old('calljobtwo') }}" name="calljobtwo" id="calljobtwo" class="form-control" placeholder=" شغل">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="callone"> تلفن: </label>
                                <input type="text" pattern="09(0[1-2]|1[0-9]|3[0-9]|2[0-1])-?[0-9]{3}-?[0-9]{4}" value="{{ old('callone') }}" name="callone" id="callone" class="form-control" placeholder="تلفن ">
                              </div>
                              <div class="col-md-6">
                                <label class="col-form-label-sm" for="calltwo"> تلفن: </label>
                                <input type="text" pattern="09(0[1-2]|1[0-9]|3[0-9]|2[0-1])-?[0-9]{3}-?[0-9]{4}" value="{{ old('calltwo') }}" name="calltwo" id="calltwo" class="form-control" placeholder="تلفن ">
                              </div>
                            </div>

                            <hr><h4 class="mt-5"><lord-icon src="https://cdn.lordicon.com/dnmvmpfk.json" trigger="loop" delay="2000" colors="primary:#002349" state="hover" style="width:30px;height:30px;padding-top:5px;"></lord-icon> آدرس محل سکونت <h4><br>

                            <div class="row">
                              <div class="col-md-12">
                                <label class="col-form-label-sm" for="homeaddress"> آدرس محل سکونت </label>
                                <input type="text"  value="{{ old('homeaddress') }}" name="homeaddress" id="homeaddress" class="form-control" placeholder="آدرس محل سکونت ">
                              </div>
                              <div class="col-md-12">
                                <label class="col-form-label-sm" for="homenumber"> تلفن تماس </label>
                                <input type="text" pattern="^0[0-9]{2,}[0-9]{7,}$"  value="{{ old('homenumber') }}" name="homenumber" id="homenumber" class="form-control" placeholder=" تلفن تماس">
                              </div>
                            </div>
                            <div class="d-grid">
                              <button class="btn btn-primary" type="submit">ارسال رزومه</button>
                            </div>
                          </form>
                    </div>
                  </div>
              </div>
           </div>
        </div>

      </section><!-- End Contact Section -->
@endsection