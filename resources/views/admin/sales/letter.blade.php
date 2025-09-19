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
                line-height: 1.8;
                direction: rtl;
                text-align: justify;
                height: 100%;
                margin: 0;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .letter-footer {
                text-align: right;
                margin-top: 30px;
            }

            .letter-footer img {
                max-width: 120px; /* adjust as needed */
                display: block;
                margin-top: 5px;
            }
        }

        body {
            font-family: "B Nazanin", "Tahoma", sans-serif;
            font-size: 14pt;
            line-height: 1.8;
            margin: 20mm;
            direction: rtl;
            text-align: justify;
            height: calc(297mm - 40mm); /* A4 minus top+bottom margins */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .letter-header {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .letter-footer {
            text-align: right;
        }

        .letter-footer img {
            max-width: 120px;
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div>
        <div class="letter-header">باسمه تعالی</div>

        <p>
            جناب آقای {{ $sale->responsible_name ?? '.................' }}<br>
            شرکت محترم {{ $sale->company_name ?? '...............................................' }}
        </p>

        <p><strong>موضوع:</strong> تولید و عرضه محصولات بتن و ژل میکروسیلیس</p>

        <p>با سلام و احترام</p>
        <p>
            بدینوسیله این شرکت آمادگی خود را در زمینه عرضه انواع محصولات بتنی با عیارهای مختلف و ژل میکروسیلیس،
            با بالاترین کیفیت در سطح منطقه و در راستای ارتقا رفاه مشتریان گرامی، اعلام می‌دارد.
        </p>

        <p>
            شایان ذکر است کارخانه تولید ژل میکروسیلیس این شرکت در شهر شیراز واقع شده و دو کارخانه تولید بتن آماده
            و تجهیزات بتن‌ریزی به ترتیب در شیرینو (جنب شرکت فراسکو) و نخل تقی (جنب ساختمان سوخته) مستقر می‌باشد.
        </p>

        <p>
            امید است با بهره‌گیری از تجارب ارزشمند و ظرفیت‌های تولیدی این شرکت، بتوانیم زمینه همکاری‌های سازنده و
            تأمین مستمر نیازهای پروژه‌های آن مجموعه محترم را فراهم آوریم.
        </p>

        <p>
            پیشاپیش از فرصتی که برای آشنایی با توانمندی‌های این شرکت اختصاص می‌دهید، سپاسگزاریم.
        </p>
    </div>

    <div class="letter-footer">
        شرکت پیشروراه صنعت ساحل
        <img src="{{ asset('img/letters/signature.jpeg') }}" alt="signature">
    </div>

    <script>
        window.print(); // auto open print dialog
    </script>
</body>
</html>
