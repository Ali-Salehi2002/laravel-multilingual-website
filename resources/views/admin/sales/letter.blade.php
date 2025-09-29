<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>Letter</title>
  <style>
    @font-face {
      font-family: 'BTitr';
      src: url("{{ asset('fonts/B-Titr/B Titr_0.ttf') }}") format('truetype');
    }
    @font-face {
      font-family: 'BZar';
      src: url("{{ asset('fonts/B-Zar/B Zar_0.ttf') }}") format('truetype');
    }

    @page {
      size: A4;
      margin: 0;
    }
    body {
      margin: 0;
      font-family: 'BZar';
      font-size: 15pt;
      line-height: 2;
      width: 100%;
      height: auto;
    }
    /* Background full-page image */
    .page-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      object-fit: cover;
    }
    /* Page content */
    .content {
      padding: 40mm 15mm 60mm 15mm;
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
      position: relative;
      bottom: auto;
      text-align: center;
      margin-top: 20mm;
    }
    .signature-block img {
      width: 60mm;
      left: 20mm;
    }
    .titr9{
      font-family: 'BTitr';
      font-size: 9pt;
    }
    .titr8{
      font-family: 'BTitr';
      font-size: 8pt;
      text-align: left;
      margin-top: 10mm;
      margin-left: 15mm;
    }
  </style>
</head>
<body>
  <!-- Background -->
  <img src="{{ asset('img/letters/sarbarg.jpg') }}" class="page-bg">

  <!-- Content -->
  <div class="content">
    <div class="titr9">
      <div class="basme">باسمه تعالی</div>

      <div class="line">
          جناب آقای {{ $responsible->responsible_name ?? '.................' }}
      </div>
      <div class="line">شرکت محترم {{ $sale->company_name ?? '...............................................' }}</div>
      <div class="line">موضوع: تولید و عرضه محصولات بتن و ژل میکیروسیلیس</div>
      <div class="line">باسلام واحترام</div>
    </div>
    <p>بدینوسیله این شرکت آمادگی خود را در زمینه عرضه انواع محصولات بتنی با عیار های مختلف و ژل میکروسیلیس ، با بالاترین کیفیت در سطح منطقه و در راستای ارتقا رفاه مشتریان گرامی ، اعلام می دارد.</p>

    <p>شایان ذکر است کارخانه تولید ژل میکروسیلیس این شرکت در شهر شیراز واقع شده و دو کارخانه تولید بتن آماده و تجهیزات بتن ریزی به ترتیب در شیرینو (جنب شرکت فراسکو) ونخل تقی (جنب ساختمان سوخته) مستقر می باشد.</p>

    <p>امید است با بهره‌گیری از تجارب ارزشمند و ظرفیت‌های تولیدی این شرکت، بتوانیم زمینه همکاری‌های سازنده و تأمین مستمر نیازهای پروژه‌های آن مجموعه محترم را فراهم آوریم.</p>

    <p>پیشاپیش از فرصتی که برای آشنایی با توانمندی‌های این شرکت اختصاص می‌دهید، سپاسگزاریم.</p>
  
    <div class="titr8">شرکت پیشروراه صنعت ساحل</div>
  </div>

  <!-- Signature + company name -->
  <div class="signature-block">
    <img src="{{ asset('img/letters/signature.jpeg') }}" alt="Signature">
  </div>

</body>

<script>
    function printLetter() {
        const imgs = Array.from(document.images);
        const fontsReady = document.fonts.ready;

        Promise.all([
            fontsReady,
            ...imgs.map(img => img.complete ? Promise.resolve() : new Promise(res => img.onload = res))
        ]).then(() => {
            window.print();
            window.onafterprint = () => window.close();
        });
    }

    window.onload = printLetter;
</script>


</html>
