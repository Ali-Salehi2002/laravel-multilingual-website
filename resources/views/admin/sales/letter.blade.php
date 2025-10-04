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
      line-height: 2.5;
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
      position: absolute;
      bottom: 40mm;
      left: 15mm;
      text-align: center;
      font-size: 12pt;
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
      body, .page-bg { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    /* Print-specific safe rules */
    @media print {
      html, body { margin: 0 !important; padding: 0 !important; }
      @page { margin: 0; size: A4; }
      /* Ensure the .content box uses box-sizing so padding adjustments are predictable */
      .content { box-sizing: border-box; }
    }

    /* Class applied on iOS just for the print moment to shave off a little vertical space */
    .ios-print-adjust .content {
      /* reduce top/bottom padding only during iOS print; keep left/right the same */
      padding-top: 28mm !important;   /* was 40mm */
      padding-bottom: 42mm !important; /* was 60mm */
      line-height: 2.5; /* keep your desired line-height unchanged */
    }

    /* Also ensure the signature block doesn't jump when we reduce padding */
    .ios-print-adjust .signature-block { bottom: 30mm !important; } /* was 40mm */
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
  // Replace your existing window.onload script with this block
  function isiOS() {
    return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
  }

  // small helper: add class, wait a tick, print, then restore
  window.onload = function() {
    const is_ios = isiOS();
    const sheet = document.documentElement; // apply class at root
    const delayForImages = is_ios ? 900 : 300; // give iOS slightly longer to layout images

    // ensure images finish loading (so background and signature are positioned)
    const images = Array.from(document.images);
    const imagePromises = images.map(img => {
      if (img.complete) return Promise.resolve();
      return new Promise(res => { img.onload = img.onerror = res; });
    });

    Promise.race([
      Promise.all(imagePromises),
      new Promise(res => setTimeout(res, is_ios ? 2000 : 800))
    ]).then(() => {
      if (is_ios) sheet.classList.add('ios-print-adjust');

      // small extra timeout so Safari finishes layout adjustments
      setTimeout(() => {
        try {
          window.print();
        } catch (e) {
          // fallback: still call print even if exception thrown
          window.print();
        }

        // onafterprint may not fire reliably everywhere, so restore after a timeout too
        const restore = () => {
          if (is_ios) sheet.classList.remove('ios-print-adjust');
        };

        // Standard event
        window.onafterprint = restore;

        // Fallback restore in case onafterprint doesn't fire
        setTimeout(restore, 1500);
      }, delayForImages);
    });
  };
</script>
</html>
