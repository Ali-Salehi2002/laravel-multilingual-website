<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>نامه</title>
  <style>
    @page {
    size: A4;
    margin: 0;
    }
    body {
    margin: 0;
    }
    .page {
    position: relative;
    width: 210mm;
    height: 297mm;
    }
    .page .bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 210mm;
    height: 297mm;
    z-index: 0;
    }
    .letter-content {
    position: relative;
    z-index: 1;
    padding: 35mm 20mm 40mm 20mm;
    font-family: "B Nazanin", "Tahoma", sans-serif;
    font-size: 14pt;
    line-height: 1.8;
    text-align: justify;
    }

  </style>
</head>
<body>
    <div class="page"></div>
        <img src="{{ asset('img/letters/sarbarg.jpg') }}" class="bg" alt="bg">
        <div class="letter-content">
            <div class="letter-header">باسمه تعالی</div>

            <p>
            جناب آقای {{ $sale->responsible_name ?? '.................' }}<br>
            شرکت محترم {{ $sale->company_name ?? '...............................................' }}
            </p> 

            <p><strong>موضوع:</strong> تولید و عرضه محصولات بتن </p>
            <p>با سلام و احترام</p>

            <p class="indent">
            بدینوسیله این شرکت آمادگی خود را در زمینه عرضه انواع محصولات بتنی با عیارهای مختلف،
            با بالاترین کیفیت در سطح منطقه و در راستای ارتقا رفاه مشتریان گرامی، اعلام می‌دارد.
            </p>

            <p class="indent">
            شایان ذکر است دو کارخانه تولید بتن آماده
            و تجهیزات بتن‌ریزی به ترتیب در شیرینو (جنب شرکت فراسکو) و نخل تقی (جنب ساختمان سوخته) مستقر می‌باشد.
            </p>

            <p class="indent">
            امید است با بهره‌گیری از تجارب ارزشمند و ظرفیت‌های تولیدی این شرکت، بتوانیم زمینه همکاری‌های سازنده و
            تأمین مستمر نیازهای پروژه‌های آن مجموعه محترم را فراهم آوریم.
            </p>

            <p class="indent">
            پیشاپیش از فرصتی که برای آشنایی با توانمندی‌های این شرکت اختصاص می‌دهید، سپاسگزاریم.
            </p>

            <div class="letter-f">
            شرکت پیشروراه صنعت ساحل
            <img src="{{ asset('img/letters/signature.jpeg') }}" alt="signature">
            </div>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>
</html>
