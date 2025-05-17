<?php

return array(

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    "accepted"         => ":attribute باید پذیرفته شده باشد.",
    "active_url"       => "آدرس :attribute معتبر نیست",
    "after"            => ":attribute باید تاریخی بعد از :date باشد.",
    "alpha"            => ":attribute باید شامل حروف الفبا باشد.",
    "alpha_dash"       => ":attribute باید شامل حروف الفبا و عدد و خظ تیره(-) باشد.",
    "alpha_num"        => ":attribute باید شامل حروف الفبا و عدد باشد.",
    "array"            => ":attribute باید شامل آرایه باشد.",
    "before"           => ":attribute باید تاریخی قبل از :date باشد.",
    "between"          => array(
        "numeric" => ":attribute باید بین :min و :max باشد.",
        "file"    => ":attribute باید بین :min و :max کیلوبایت باشد.",
        "string"  => ":attribute باید بین :min و :max کاراکتر باشد.",
        "array"   => ":attribute باید بین :min و :max آیتم باشد.",
    ),
    "boolean"          => " :attribute باید صفر یا یک باشد",
    "confirmed"        => ":attribute با تاییدیه مطابقت ندارد.",
    "date"             => ":attribute یک تاریخ معتبر نیست.",
    "date_format"      => ":attribute با الگوی :format مطاقبت ندارد.",
    "different"        => ":attribute و :other باید متفاوت باشند.",
    "digits"           => ":attribute باید :digits رقم باشد.",
    "digits_between"   => ":attribute باید بین :min و :max رقم باشد.",
    "email"            => "فرمت :attribute معتبر نیست.",
    "exists"           => ":attribute انتخاب شده، معتبر نیست.",
    "image"            => ":attribute باید تصویر باشد.",
    "in"               => ":attribute انتخاب شده، معتبر نیست.",
    "integer"          => ":attribute باید نوع داده ای عددی (integer) باشد.",
    "ip"               => ":attribute باید IP آدرس معتبر باشد.",
    "max"              => array(
        "numeric" => ":attribute نباید بزرگتر از :max باشد.",
        "file"    => ":attribute نباید بزرگتر از :max کیلوبایت باشد.",
        "string"  => ":attribute نباید بیشتر از :max کاراکتر باشد.",
        "array"   => ":attribute نباید بیشتر از :max آیتم باشد.",
    ),
    "mimes"            => ":attribute باید یکی از فرمت های :values باشد.",
    "min"              => array(
        "numeric" => ":attribute نباید کوچکتر از :min باشد.",
        "file"    => ":attribute نباید کوچکتر از :min کیلوبایت باشد.",
        "string"  => ":attribute نباید کمتر از :min کاراکتر باشد.",
        "array"   => ":attribute نباید کمتر از :min آیتم باشد.",
    ),
    "not_in"           => ":attribute انتخاب شده، معتبر نیست.",
    "numeric"          => ":attribute باید شامل عدد باشد.",
    "regex"            => ":attribute یک فرمت معتبر نیست",
    "required"         => "فیلد :attribute الزامی است",
    "required_if"      => "فیلد :attribute هنگامی که :other را انتخواب کردید الزامی است.",
    "required_with"    => ":attribute الزامی است زمانی که :values موجود است.",
    "required_with_all"=> ":attribute الزامی است زمانی که :values موجود است.",
    "required_without" => ":attribute الزامی است زمانی که :values موجود نیست.",
    "required_without_all" => ":attribute الزامی است زمانی که :values موجود نیست.",
    'required_unless' => ':attribute الزامی است زمانی که :other وارد شده باشد.',
    "same"             => ":attribute و :other باید مانند هم باشند.",
    "size"             => array(
        "numeric" => ":attribute باید برابر با :size باشد.",
        "file"    => ":attribute باید برابر با :size کیلوبایت باشد.",
        "string"  => ":attribute باید برابر با :size کاراکتر باشد.",
        "array"   => ":attribute باسد شامل :size آیتم باشد.",
    ),
    'string' => 'فیلد :attribute باید حروف باشد',
    "timezone"         => "The :attribute must be a valid zone.",
    "unique"           => ":attribute قبلا انتخاب شده است.",
    "url"              => "فرمت آدرس :attribute اشتباه است.",

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => array(),

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */
    'attributes' => array(
        "name" => "نام و نام خانوادگی",
        "fathername" => "نام پدر ",
        "shenasnamenumber" => "شماره شناسنامه",
        "birth" => "تاریخ تولد",
        "codemeli" => "کد ملی",
        "shenasnamedate" => "تاریخ و محل صدور شناسنامه ",
        "birthplace" => "محل تولد ",
        "religion" => "دین (مذهب)",
        "marriage" => "وضعیت تأهل",
        "nationality" => "ملیت",
        "children" => "تعداد فرزندان",
        "soldier" => "خدمت نظام وظیفه",
        "dissmissed" => "ذکر نوع و علت معافیت",

        "degree" => "مدرک تحصیلی",
        "fildofstudy" => "رشته تحصیلی",
        "avragescore" => "معدل کل",
        "beginingdate" => "تاریخ شروع ",
        "endingdate" => "تاریخ پایان",
        "uniname" => "نام مؤسسه آموزشی",
        "uniplace" => "شهر-کشور ",

        "foreignlanguage" => "نام زبان خارجی",
        "reading" => "خواندن ",
        "writing" => "نوشتن ",
        "speaking" => "مکالمه ",

        "othercomputer" => "سایر",
        "curse" => "نام دوره آموزشی",
        "cursedepartment" => "نام مؤسسه آموزشی ",
        "cursetime" => "مدت دوره",
        "cursebegining" => "تاریخ شروع",
        "curseending" => "تاریخ پایان",
        "cursedescription" => "توضیحات",

        "sesonedworker" => "سابقه شغلی دارم ",
        "oldcompany" => "نام شرکت",
        "oldactivity" => "نوع فعالیت",
        "oldbigining" => "تاریخ شروع",
        "oldending" => "تاریخ اتمام",
        "oldplace" => "سمت",
        "oldstop" => "علت قطع همکاری",
        "oldsalary" => "حقوق ماهیانه(ریال)",

        "startingdate" => "تاریخی که امکان شروع همکاری دارید ",
        "workingtype" => "نوع همکاری",
        "salerydemand" => "میزان حقوق درخواستی (ریال)",
        "voucher" => "کسی از کارکنان شرکت را میشناسید",
        "vouchesrname" => "نام شخصی که میشناسید",
        "familarity" => "نحوه و میزان آشنایی با شرکت ",
        "crimehistory" => "سابقه بازداشت یا محکومیت کیفری",
        "helthsituation" => "آیا از سلامت کامل برخوردارید؟ توضیح دهید.",

        "insuranced" => "قبل از فعالیت در شرکت دارای سابقه پرداخت بیمه هستم ",
        "insurencetime" => "تعداد سال",
        "insurencenumber" => "شماره بیمه",
        "insurencedfamilyname" => "نام و نام خانوادگی",
        "insurencedfamilygender" => "جنسیت ",
        "insurencedfamilyrelation" => "نسبت با کارمند ",
        "insurencedfamilybirth" => "تاریخ تولد",
        "insurencedfamilyeducation" => "تحصیلات",
        "insurencedfamilyjob" => "شغل",

        "callmemberone" => "(اطلاعات تماس)نام و نام خانوادگی",
        "callmembertwo" => "(اطلاعات تماس)نام و نام خانوادگی",
        "callrelationone" => "نسبت(اطلاعات تماس) ",
        "callrelationtwo" => "نسبت(اطلاعات تماس)",
        "calljobone" => "شغل (اطلاعات تماس)",
        "calljobtwo" => "شغل (اطلاعات تماس)",
        "calladdressone" => "نشانی و محل کار (اطلاعات تماس)",
        "calladdresstwo" => "نشانی و محل کار (اطلاعات تماس)",
        "callone" => "(اطلاعات تماس)تلفن ",
        "calltwo" => "(اطلاعات تماس)تلفن ",

        "hometype" => "نوع منزل",
        "homeaddress" => "آدرس محل سکونت",
        "homenumber" => "تلفن تماس",

        "username" => "نام کاربری",
        "email" => "پست الکترونیکی",
        "first_name" => "نام",
        "last_name" => "نام خانوادگی",
        "password" => "رمز عبور",
        "password_confirmation" => "تاییدیه ی رمز عبور",
        "city" => "شهر",
        "country" => "کشور",
        "address" => "نشانی",
        "phone" => "تلفن",
        "mobile" => "تلفن همراه",
        "age" => "سن",
        "sex" => "جنسیت",
        "gender" => "جنسیت",
        "day" => "روز",
        "month" => "ماه",
        "year" => "سال",
        "hour" => "ساعت",
        "minute" => "دقیقه",
        "second" => "ثانیه",
        "title" => "عنوان",
        "text" => "متن",
        "content" => "محتوا",
        "description" => "توضیحات",
        "excerpt" => "گلچین کردن",
        "date" => "تاریخ",
        "time" => "زمان",
        "available" => "موجود",
        "waiting" => "زمان انتظار",
        "active" => "فعال بودن",
        "size" => "اندازه"
    ),
);
