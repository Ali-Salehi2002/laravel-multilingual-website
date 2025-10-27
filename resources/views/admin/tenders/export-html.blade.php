@php
use Morilog\Jalali\Jalalian;
@endphp

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>گزارش مناقصات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .print-hide { display: none !important; }
            body { margin: 0; padding: 20px; }
        }
        body {
            font-family: Tahoma, Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="max-w-7xl mx-auto py-4 px-2 sm:px-4">
        
        <!-- Print Button -->
        <div class="print-hide mb-4 flex items-center justify-between">
            <button onclick="window.print()" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm font-medium shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                چاپ / خروجی PDF
            </button>
            <button onclick="window.close()" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                بستن
            </button>
        </div>

        <!-- Report Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            
            <!-- Header -->
            <div class="bg-blue-600 px-4 py-3 text-center">
                <h1 class="text-xl font-bold text-white">گزارش مناقصات</h1>
                <p class="text-sm text-blue-100 mt-1">وضعیت: {{ $statusLabel }}</p>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">#</th>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-right border border-gray-300">عنوان</th>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-right border border-gray-300">کارفرما</th>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">مبلغ (ریال)</th>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">مهلت دریافت اسناد</th>
                            <th class="px-3 py-3 text-xs font-semibold text-gray-700 text-center border border-gray-300">نظرات کاربران</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($tenders as $tender)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 text-center border border-gray-300 font-semibold text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-3 py-3 text-right border border-gray-300 text-gray-800 font-medium">{{ $tender->title }}</td>
                                <td class="px-3 py-3 text-right border border-gray-300 text-gray-700">{{ $tender->employer }}</td>
                                <td class="px-3 py-3 text-center border border-gray-300 text-gray-700 font-mono">{{ number_format($tender->amount) }}</td>
                                <td class="px-3 py-3 text-center border border-gray-300 text-gray-700">
                                    {{ $tender->document_receive_date
                                        ? Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d')
                                        : '-' }}
                                </td>
                                <td class="px-3 py-3 text-center border border-gray-300">
                                    @if($tender->tendercomments->count())
                                        <div class="flex flex-wrap items-center justify-center gap-2">
                                            @foreach($tender->tendercomments as $comment)
                                                <span class="inline-flex items-center gap-1 text-xs">
                                                    <span class="text-gray-700 font-medium">{{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $comment->user?->name ?? '-') }}:</span>
                                                    @if($comment->approved)
                                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-green-100 text-green-600">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-100 text-red-600">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </span>
                                                    @endif
                                                </span>
                                                @if(!$loop->last)<span class="text-gray-400">|</span>@endif
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-8 text-center text-gray-500 border border-gray-300">
                                    هیچ مناقصه‌ای یافت نشد.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-4 py-3 border-t border-gray-300">
                <div class="flex items-center justify-between text-xs text-gray-600">
                    <span>تعداد کل: <strong class="text-gray-800">{{ $tenders->count() }}</strong> مناقصه</span>
                    <span>تاریخ گزارش: <strong class="text-gray-800">{{ Jalalian::now()->format('Y/m/d') }}</strong></span>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
