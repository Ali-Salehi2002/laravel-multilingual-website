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
            font-family: 'Segoe UI', Tahoma, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 13px;
            margin: 20px;
            background: #f9f9f9;
            color: #1f2937;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 1.6rem;
            color: #111827;
        }

        .print-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #2563eb;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 500;
            transition: background 0.3s;
        }

        .print-btn:hover {
            background: #1e40af;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }

        th, td {
            padding: 10px 12px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #d1d5db; /* soft gray border */
        }

        thead th {
            background: #f3f4f6;
            font-weight: 600;
            color: #374151;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        tbody tr:hover {
            background: #e5e7eb;
        }

        .approved {
            color: #10b981;
            font-weight: bold;
        }

        .rejected {
            color: #ef4444;
            font-weight: bold;
        }

        .comments {
            font-size: 12px;
            line-height: 1.4;
        }

        @media print {
            .print-btn { display: none; }
            body {
                background: #fff;
                color: #1f2937;
            }
            table {
                background: #fff;
                border-collapse: collapse;
            }
            thead th {
                background: #f3f4f6;
            }
            tbody tr:nth-child(even) {
                background: #f9fafb;
            }
            tbody tr:hover {
                background: #f9fafb; /* remove hover effect for print */
            }
            th, td {
                border: 1px solid #d1d5db; /* keep all borders */
            }
        }
    </style>
</head>
<body>

    <a href="#" class="print-btn" onclick="window.print()">چاپ / خروجی PDF</a>

    <h2>گزارش مناقصات</h2>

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
                                <span>
                                    {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $comment->user->name ?? '-') }}:
                                    <span class="{{ $comment->approved ? 'approved' : 'rejected' }}">
                                        {{ $comment->approved ? '✔' : '✖' }}
                                    </span>
                                </span>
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
