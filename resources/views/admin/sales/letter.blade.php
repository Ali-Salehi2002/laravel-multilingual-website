<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>Letter</title>
  <style>
    @page {
      size: A4;
      margin: 0;
    }
    body {
      margin: 0;
      font-family: "Tahoma", sans-serif;
      line-height: 2;
      position: relative;
      width: 210mm;
      height: 297mm; /* exactly A4 */
      overflow: hidden; /* force one page */
    }
    /* Background full-page image */
    .page-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 210mm;
      height: 297mm;
      z-index: -1;
    }
    /* Page content */
    .content {
      padding: 40mm 25mm 60mm 25mm;
      font-size: 14pt;
      text-align: justify;
    }
    .content p {
      text-indent: 10mm;     /* tab at start */
      margin: 0;             /* no extra vertical margin */
    }
    .basme {
      text-align: center;
      font-weight: bold;
      margin-bottom: 8mm;
    }
    .line {
      margin: 0; /* uniform spacing */
    }
    /* Signature + company text */
    .signature-block {
      position: absolute;
      bottom: 40mm;
      left: 25mm;
      text-align: center;
      font-size: 12pt;
    }
    .signature-block img {
      width: 60mm;
      left: 20mm;
    }
  </style>
</head>
<body>
  <!-- Background -->
  <img src="{{ asset('img/letters/sarbarg.jpg') }}" class="page-bg">

  <!-- Content -->
  <div class="content">
    <div class="basme">باسمه تعالی</div>

    <div class="line">
        جناب آقای {{ $responsible->responsible_name ?? '.................' }}
    </div>
    <div class="line">شرکت محترم {{ $sale->company_name ?? '...............................................' }}</div>
    <div class="line">موضوع: تولید و عرضه محصولات بتن و ژل میکیروسیلیس</div>
    <div class="line">باسلام واحترام</div>

    <p>بدینوسیله این شرکت آمادگی خود را در زمینه عرضه انواع محصولات بتنی با عیار های مختلف و ژل میکروسیلیس ، با بالاترین کیفیت در سطح منطقه و در راستای ارتقا رفاه مشتریان گرامی ، اعلام می دارد.</p>

    <p>شایان ذکر است کارخانه تولید ژل میکروسیلیس این شرکت در شهر شیراز واقع شده و دو کارخانه تولید بتن آماده و تجهیزات بتن ریزی به ترتیب در شیرینو (جنب شرکت فراسکو) ونخل تقی (جنب ساختمان سوخته) مستقر می باشد.</p>

    <p>امید است با بهره‌گیری از تجارب ارزشمند و ظرفیت‌های تولیدی این شرکت، بتوانیم زمینه همکاری‌های سازنده و تأمین مستمر نیازهای پروژه‌های آن مجموعه محترم را فراهم آوریم.</p>

    <p>پیشاپیش از فرصتی که برای آشنایی با توانمندی‌های این شرکت اختصاص می‌دهید، سپاسگزاریم.</p>
  </div>

  <!-- Signature + company name -->
  <div class="signature-block">
    <div>شرکت پیشروراه صنعت ساحل</div>
    <img src="{{ asset('img/letters/signature.jpeg') }}" alt="Signature">
  </div>

</body>

<script>
    window.onload = function() {
        window.print();
        window.onafterprint = function() {
            window.close(); // closes the popup after printing
        };
    };
</script>

</html>
