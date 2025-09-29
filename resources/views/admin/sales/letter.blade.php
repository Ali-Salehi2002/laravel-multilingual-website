<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>Letter</title>
  <style>
    /* ------------------- Fonts ------------------- */
    @font-face {
      font-family: 'BTitr';
      src: url("{{ asset('fonts/B-Titr/B Titr_0.ttf') }}") format('truetype');
    }
    @font-face {
      font-family: 'BZar';
      src: url("{{ asset('fonts/B-Zar/B Zar_0.ttf') }}") format('truetype');
    }

    /* ------------------- Base Styles ------------------- */
    body {
      margin: 0;
      font-family: 'BZar', sans-serif;
      font-size: 15pt;
      line-height: 2;
      width: 100%;
      height: auto;
      background: #fff;
    }

    .page-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      object-fit: cover;
    }

    .content {
      padding: 40px 15px 60px 15px;
      font-size: 14pt;
      text-align: justify;
    }
    .content p {
      text-indent: 10mm;
      margin: 0;
    }
    .basme {
      text-align: center;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .line {
      margin: 0;
    }
    .signature-block {
      text-align: center;
      margin-top: 20mm;
    }
    .signature-block img {
      width: 60mm;
    }
    .titr9 {
      font-family: 'BTitr';
      font-size: 9pt;
    }
    .titr8 {
      font-family: 'BTitr';
      font-size: 8pt;
      text-align: left;
      margin-top: 10mm;
      margin-left: 15mm;
    }

    /* ------------------- Print Styles ------------------- */
    @media print {
      body {
        width: 210mm;
        height: 297mm;
      }
      .page-bg {
        width: 210mm;
        height: 297mm;
      }
      .content {
        padding: 40mm 15mm 60mm 15mm;
      }
      .signature-block {
        margin-top: 0;
        position: absolute;
        bottom: 40mm;
        left: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <!-- Background Image -->
  <img src="{{ asset('img/letters/sarbarg.jpg') }}" class="page-bg" alt="Background">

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

    <p>
      بدینوسیله این شرکت آمادگی خود را در زمینه عرضه انواع محصولات بتنی با عیار های مختلف و ژل میکروسیلیس، با بالاترین کیفیت در سطح منطقه و در راستای ارتقا رفاه مشتریان گرامی، اعلام می دارد.
    </p>

    <p>
      شایان ذکر است کارخانه تولید ژل میکروسیلیس این شرکت در شهر شیراز واقع شده و دو کارخانه تولید بتن آماده و تجهیزات بتن ریزی به ترتیب در شیرینو (جنب شرکت فراسکو) ونخل تقی (جنب ساختمان سوخته) مستقر می باشد.
    </p>

    <p>
      امید است با بهره‌گیری از تجارب ارزشمند و ظرفیت‌های تولیدی این شرکت، بتوانیم زمینه همکاری‌های سازنده و تأمین مستمر نیازهای پروژه‌های آن مجموعه محترم را فراهم آوریم.
    </p>

    <p>
      پیشاپیش از فرصتی که برای آشنایی با توانمندی‌های این شرکت اختصاص می‌دهید، سپاسگزاریم.
    </p>

    <div class="titr8">شرکت پیشروراه صنعت ساحل</div>
  </div>

  <!-- Signature -->
  <div class="signature-block">
    <img src="{{ asset('img/letters/signature.jpeg') }}" alt="Signature">
  </div>

  <script>
    function printLetter() {
        const images = Array.from(document.images);
        const fontsReady = document.fonts.ready;

        console.log("Starting printLetter...");

        // Timeout fallback: if fonts/images don't load after 10 seconds, proceed
        const timeout = new Promise(resolve => {
            setTimeout(() => {
                console.warn("Timeout reached: forcing print");
                resolve("timeout");
            }, 10000); // 10 seconds
        });

        const resources = Promise.all([
            fontsReady.then(() => console.log("Fonts loaded")),
            ...images.map(img => {
                return img.decode 
                    ? img.decode().then(() => console.log(`Image loaded: ${img.src}`))
                    : Promise.resolve();
            })
        ]);

        Promise.race([resources, timeout])
            .then(() => {
                console.log("Printing now...");
                window.print();
                window.onafterprint = () => {
                    console.log("Closing window after print");
                    window.close();
                };
            })
            .catch(err => {
                console.error("Error during print preparation:", err);
                window.print();
            });
    }

    window.onload = () => {
        console.log("Window loaded, calling printLetter()");
        printLetter();
    };
</script>

</body>
</html>
