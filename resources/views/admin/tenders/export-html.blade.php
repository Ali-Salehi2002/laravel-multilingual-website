@php
use Morilog\Jalali\Jalalian;
@endphp

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>گزارش مناقصات</title>
    <style>
        body {
            font-family: sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 13px;
            margin: 20px;
            background: #fff;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background-color: #f3f3f3;
        }
        .approved { color: green; font-weight: bold; }
        .rejected { color: red; font-weight: bold; }
        .comments {
            font-size: 12px;
            text-align: center;
        }
        .print-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #007bff;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 15px;
        }
        .print-btn:hover {
            background: #0056b3;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <a href="#" class="print-btn" onclick="window.print()">چاپ / خروجی PDF</a>

    <h2>گزارش مناقصات </h2>

    <table>
        <thead>
            <tr>
                <th>عنوان</th>
                <th>کارفرما</th>
                <th>مبلغ (ریال)</th>
                <th>مهلت دریافت اسناد</th>
                <th>نظرات کاربران</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenders as $tender)
                <tr>
                    <td>{{ $tender->title }}</td>
                    <td>{{ $tender->employer }}</td>
                    <td>{{ number_format($tender->amount) }}</td>
                    <td>
                        {{ $tender->document_receive_date
                            ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d')
                            : '-' }}
                    </td>
                  <td class="comments">
                        @if($tender->tenderComments->isNotEmpty())
                            @foreach($tender->tenderComments as $comment)
                                @php
                                    // Clean the name by removing "مهندس" and "آقای"
                                    $cleanName = preg_replace('/^(رسول|مهندس|آقای)\s*/u', '', $comment->user->name ?? '');
                                @endphp

                                <span>
                                    {{ $cleanName ?: '—' }}:
                                    @if($comment->approved)
                                        <span class="approved text-success">✔</span>
                                    @else
                                        <span class="rejected text-danger">✖</span>
                                    @endif
                                </span>

                                @if(!$loop->last)
                                    <span class="text-muted mx-1">|</span>
                                @endif
                            @endforeach
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
