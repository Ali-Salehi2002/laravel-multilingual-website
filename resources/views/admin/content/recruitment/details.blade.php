@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'فرم های استخدام', 'url' => route('recruitment.index')],
    ['label' => 'جزئیات']
]])

    <div class="row" dir="rtl"> 
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">  جزییات فرم استخدام </h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-2">

                    <h4 class="m-3 bg-dark text-light p-2">اطلاعات شخصی</h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th> نام و نام خانوادگی  </th>
                                <th>نام پدر</th>
                                <th> شماره شناسنامه </th>
                                <th>تاریخ تولد</th>
                                <th> کد ملی </th>
                                <th> تاریخ و محل صدور شناسنامه </th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->name }}</td>
                                <td>{{ $recruitment->fathername }}</td>
                                <td>{{ $recruitment->shenasnamenumber }}</td>
                                <td>{{ $recruitment->birthyear }}/{{ $recruitment->birthmonth }}/{{ $recruitment->birthday }}</td>
                                <td>{{ $recruitment->codemeli }}</td>
                                <td>{{ $recruitment->shenasnamedate }}</td>
                            </tr>
                            <tr>
                                <th>محل تولد </th>
                                <th>دین (مذهب)  </th>
                                <th> وضعیت تأهل</th>
                                <th>ملیت </th>
                                <th> تعداد فرزندان </th>
                                <th>خدمت نظام وظیفه </th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->birthplace }}</td>
                                <td>{{ $recruitment->religion }}</td>
                                <td>
                                    @if($recruitment->marriage == 0)
                                        مجرد
                                    @elseif( $recruitment->marriage  == 1)
                                        متاهل
                                    @endif
                                </td>
                                <td>{{ $recruitment->nationality }}</td>
                                <td>{{ $recruitment->children }}</td>
                                <td>
                                    @if($recruitment->soldier == 0)
                                        معاف از خدمت
                                    @elseif( $recruitment->soldier  == 1)
                                        انجام داده
                                    @endif
                                </td>
                            </tr>
                           @if($recruitment->soldier == 0)
                            <tr>
                                <th> ذکر نوع و علت معافیت</th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->dissmissed }}</td>
                            </tr>
                           @endif
                        </tbody>
                    </table>
                    </div>

                    <h4 class="m-3 bg-dark text-light p-2"> سوابق تحصیلی و آموزشی (به ترتیب آخرین مدرک تحصیلی) </h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th> مدرک تحصیلی</th>
                                <th> رشته تحصیلی</th>
                                <th> معدل کل </th>
                                <th> تاریخ شروع</th>
                                <th>تاریخ پایان </th>
                                <th>نام مؤسسه آموزشی </th>
                                <th> شهر-کشور</th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->degree }}</td>
                                <td>{{ $recruitment->fildofstudy }}</td>
                                <td>{{ $recruitment->avragescore }}</td>
                                <td>{{ $recruitment->beginingdateyear }}/{{ $recruitment->beginingdatemonth }}/{{ $recruitment->beginingdateday }}</td>
                                <td>{{ $recruitment->endingdateyear }}/{{ $recruitment->endingdatemonth }}/{{ $recruitment->endingdateday }}</td>
                                <td>{{ $recruitment->uniname }}</td>
                                <td>{{ $recruitment->uniplace }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div>

                    @if( $recruitment->foreignlanguage != "")
                        <h4 class="m-3 bg-dark text-light p-2"> آشنایی به زبان های خارجی </h4>
                        <div class="table-responsive">
                        <table class="table table-hover text-center">
                            <tbody>
                                <tr>
                                    <th> نام زبان خارجی </th>
                                    <th>  خواندن  </th>
                                    <th> نوشتن   </th>
                                    <th> مکالمه  </th>
                                </tr>
                                <tr>
                                    <td>{{ $recruitment->foreignlanguage }}</td>
                                    <td>
                                        @if($recruitment->reading == 25)
                                            ضعیف    
                                        @elseif( $recruitment->reading  == 50)
                                            متوسط 
                                        @elseif( $recruitment->reading  == 75)
                                            خوب  
                                        @elseif( $recruitment->reading  == 100)
                                            عالی  
                                        @endif 
                                    </td>
                                    <td>
                                        @if($recruitment->writing == 25)
                                            ضعیف    
                                        @elseif( $recruitment->writing  == 50)
                                            متوسط 
                                        @elseif( $recruitment->writing  == 75)
                                            خوب  
                                        @elseif( $recruitment->writing  == 100)
                                            عالی  
                                        @endif 
                                    </td>
                                    <td>
                                        @if($recruitment->speaking == 25)
                                            ضعیف    
                                        @elseif( $recruitment->speaking  == 50)
                                            متوسط 
                                        @elseif( $recruitment->speaking  == 75)
                                            خوب  
                                        @elseif( $recruitment->speaking  == 100)
                                            عالی  
                                        @endif 
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                    @endif

                    <h4 class="m-3 bg-dark text-light p-2"> آشنایی به کامپیوتر </h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>windows</th>
                                <th>Access</th>
                                <th>Excel</th>
                                <th>word</th>
                                <th>Internet</th>
                                <th>PowerPoint</th>
                                <th>type</th>
                                <th>othercomputer</th>
                            </tr>
                            <tr>
                                <td>
                                    @if($recruitment->windows == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->Access == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->Excel == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->word == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                  <td>
                                    @if($recruitment->Internet == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->PowerPoint == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->type == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                                <td>
                                    @if($recruitment->othercomputer == 0)
                                        خیر
                                    @else
                                        آشنایی دارد
                                    @endif
                                </td>
                            </tr></table><table class="table table-hover text-center">
                            @if($recruitment->curse != "")
                                <tr>
                                    <th>نام دوره آموزشی </th>
                                    <th> نام مؤسسه آموزشی</th>
                                    <th>مدت دوره </th>
                                    <th>تاریخ شروع  </th>
                                    <th>تاریخ پایان </th>
                                    <th> توضیحات</th>
                                </tr>
                                <tr>
                                    <td>{{ $recruitment->curse }}</td>
                                    <td>{{ $recruitment->cursedepartment }}</td>
                                    <td>{{ $recruitment->cursetime }}</td>
                                    <td>{{ $recruitment->cursebeginingyear }}/{{ $recruitment->cursebeginingmonth }}/{{ $recruitment->cursebeginingday }}</td>
                                    <td>{{ $recruitment->curseendingyear }}/{{ $recruitment->curseendingmonth }}/{{ $recruitment->curseendingday }}</td>
                                    <td>{{ $recruitment->cursedescription }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div>

                    @if($recruitment->oldcompany != "")
                        <h4 class="m-3 bg-dark text-light p-2"> سوابق شغلی </h4>
                        <div class="table-responsive">
                        <table class="table table-hover text-center">
                            <tbody>
                                <tr>
                                    <th>نام شرکت </th>
                                    <th>نوع فعالیت </th>
                                    <th> تاریخ شروع </th>
                                    <th>تاریخ پایان  </th>
                                    <th> سمت</th>
                                    <th> علت قطع همکاری</th>
                                    <th> حقوق ماهیانه(ریال) </th>
                                </tr>
                                <tr>
                                    <td>{{ $recruitment->oldcompany }}</td>
                                    <td>{{ $recruitment->oldactivity }}</td>
                                    <td>{{ $recruitment->oldbiginingyear }}/{{ $recruitment->oldbiginingmonth }}/{{ $recruitment->oldbiginingday }}</td>
                                    <td>{{ $recruitment->oldendingyear }}/{{ $recruitment->oldendingmonth }}/{{ $recruitment->oldendingday }}</td>
                                    <td>{{ $recruitment->oldplace }}</td>
                                    <td>{{ $recruitment->oldstop }}</td>
                                    <td>{{ $recruitment->oldsalary }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                    @endif

                    <h4 class="m-3 bg-dark text-light p-2">  پرسش های فردی </h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>تاریخی که امکان شروع همکاری دارید </th>
                                <th>نوع همکاری </th>
                                <th> میزان حقوق درخواستی (ریال)</th>
                                <th>کسی از کارکنان شرکت را میشناسید </th>
                                @if($recruitment->voucher == 1)
                                    <th>نام شخصی که میشناسید </th>
                                @endif
                            </tr>
                            <tr>
                                <td>{{ $recruitment->startingdateyear }}/{{ $recruitment->startingdatemonth }}/{{ $recruitment->startingdateday }}</td>
                                <td>
                                    @if($recruitment->workingtype == 0)
                                        نیمه وقت    
                                    @else
                                        تمام وقت     
                                    @endif
                                </td>
                                <td>{{ $recruitment->salerydemand }}</td>
                                <td>
                                    @if($recruitment->voucher == 0)
                                         خیر    
                                    @else
                                         بله     
                                    @endif
                                </td>
                                @if($recruitment->voucher == 1)
                                    <td>{{ $recruitment->vouchesrname }}</td>
                                @endif    
                            </tr></table> <table class="table table-hover text-center">
                            <tr>
                                <th>نحوه و میزان آشنایی با شرکت  </th>
                                @if($recruitment->crimehistory != "")
                                    <th> سابقه بازداشت یا محکومیت کیفری</th>
                                @endif
                                <th>آیا از سلامت کامل برخوردارید؟ توضیح دهید. </th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->familarity }}</td>
                                @if($recruitment->crimehistory != "")
                                    <td>{{ $recruitment->crimehistory }}</td>
                                @endif    
                                <td>{{ $recruitment->helthsituation }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div>

                    @if($recruitment->insuranced | $recruitment->insurencetime != "" || $recruitment->insurencenumber != "")
                        <h4 class="m-3 bg-dark text-light p-2"> اطلاعات بیمه ای </h4>
                        <div class="table-responsive">
                        <table class="table table-hover text-center">
                            <tbody>
                            <tr>
                                <th> دارای سابقه پرداخت بیمه </th>
                                <th> تعداد سال </th>
                                <th> شماره بیمه </th>
                            </tr>
                            <tr>
                                <td> بیمه داشته </td>
                                <td>{{ $recruitment->insurencetime }}</td>
                                <td>{{ $recruitment->insurencenumber }}</td>
                            </tr>
                            </tbody>
                        </table>
                        <div>
                    @endif

                    <h4 class="m-3 bg-dark text-light p-2"> اطلاعات تماس </h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th>نام و نام خانوادگی </th>
                                <th> نسبت</th>
                                <th> شغل </th>
                                <th> تلفن </th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->callmemberone }}</td>
                                <td>{{ $recruitment->callrelationone }}</td>
                                <td>{{ $recruitment->calljobone }}</td>
                                <td>{{ $recruitment->callone }}</td>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->callmembertwo }}</td>
                                <td>{{ $recruitment->callrelationtwo }}</td>
                                <td>{{ $recruitment->calljobtwo }}</td>
                                <td>{{ $recruitment->calltwo }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div>

                    <h4 class="m-3 bg-dark text-light p-2"> آدرس محل سکونت </h4>
                    <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <tbody>
                            <tr>
                                <th> آدرس محل سکونت</th>
                                <th> تلفن تماس </th>
                            </tr>
                            <tr>
                                <td>{{ $recruitment->homeaddress }}</td>
                                <td>{{ $recruitment->homenumber }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div>

                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>

@endcomponent
                           