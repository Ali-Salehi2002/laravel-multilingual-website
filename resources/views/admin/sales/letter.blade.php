<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نامه</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }
            body {
                font-family: "B Nazanin", "Tahoma", sans-serif;
                font-size: 14pt;
                line-height: 1.8; /* equal line height everywhere */
                margin: 0;
                direction: rtl;
                text-align: justify;
            }

            p {
                margin: 0; /* remove extra space between paragraphs */
                line-height: 1.8; /* same as body line height */
            }

            /* paragraphs that should have indent */
            p.indent {
                text-indent: 20mm;
            }

            .letter-f {
                position: absolute;
                bottom: 15mm;
                left: 15mm;
                text-align: left;
            }
            .letter-f img {
                max-width: 250px;
                display: block;
                margin-top: 5px;
            }
        }

        body {
            font-family: "B Nazanin", "Tahoma", sans-serif;
            font-size: 14pt;
            line-height: 1.8; /* consistent line height */
            margin: 20mm;
            direction: rtl;
            text-align: justify;
        }

        p {
            margin: 0; /* remove extra paragraph spacing */
            line-height: 1.8;
        }

        p.indent {
            text-indent: 20mm;
        }

        .letter-header {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .letter-f {
            position: absolute;
            bottom: 15mm;
            left: 15mm;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="letter-header">باسمه تعالی</div>

    <!-- No indent -->
    <p>
        جناب آقای {{ $sale->responsible_name ?? '.................' }}<br>
        شرکت محترم {{ $sale->company_name ?? '...............................................' }}
    </p> 

    <p><strong>موضوع:</strong> تولید و عرضه محصولات بتن </p>

    <p>با سلام و احترام</p>

    <!-- Indented paragraphs -->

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

    <script>
        window.print();
    </script>
</body>
</html>
