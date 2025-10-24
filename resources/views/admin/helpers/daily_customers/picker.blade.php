<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>انتخاب مشتری</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Vazir, Tahoma, Arial, sans-serif;
        }
    </style>
    <script>
        function selectCustomer(id, companyName) {
            if (window.opener && typeof window.opener.setCustomer === 'function') {
                window.opener.setCustomer(id, companyName);
                window.close();
            }
        }
    </script>
</head>
<body class="bg-gray-50">

<div class="min-h-screen py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h1 class="text-base sm:text-lg font-bold text-gray-800">انتخاب مشتری</h1>
            </div>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-3">
            <div class="bg-gray-50 px-3 py-2 sm:px-4 sm:py-2.5 border-b border-gray-200">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>جستجو</span>
                </h2>
            </div>
            <div class="p-3 sm:p-4">
                <input type="text" id="customerSearch" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors text-sm text-center"
                       placeholder="جستجو مشتری...">
            </div>
        </div>

        <!-- Customers Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="bg-blue-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>لیست مشتریان</span>
                </h2>
            </div>

            <!-- Mobile Cards View -->
            <div class="block lg:hidden divide-y divide-gray-200" id="mobileCustomerList">
                @forelse($customers as $customer)
                    <div class="p-3 hover:bg-blue-50 transition-colors duration-150 cursor-pointer"
                         onclick="selectCustomer('{{ $customer->id }}', '{{ addslashes($customer->company_name) }}')">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-600 rounded font-bold text-xs">
                                    {{ $customer->id }}
                                </span>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $customer->company_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $customer->name }}</div>
                                </div>
                            </div>
                            <button type="button" 
                                    class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                انتخاب
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full mb-3">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">هیچ مشتری‌ای یافت نشد</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase" style="width: 100px;">
                                کد
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                <div class="flex items-center justify-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    نام شرکت
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                نام مسئول
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase" style="width: 120px;">
                                انتخاب
                            </th>
                        </tr>
                    </thead>
                    <tbody id="customerTable" class="bg-white divide-y divide-gray-200">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-blue-50 transition-colors duration-150 group">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-blue-100 rounded font-bold text-gray-700 group-hover:text-blue-600 text-xs">
                                        {{ $customer->id }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ $customer->company_name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $customer->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                    <button type="button" 
                                            class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                                            onclick="selectCustomer('{{ $customer->id }}', '{{ addslashes($customer->company_name) }}')">
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        انتخاب
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="bg-gray-100 rounded-full p-3 mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">هیچ مشتری‌ای یافت نشد</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($customers->hasPages())
                <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                        <!-- Mobile Pagination -->
                        <div class="flex w-full sm:hidden gap-2">
                            <a href="{{ $customers->previousPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $customers->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                قبلی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                            <a href="{{ $customers->nextPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$customers->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                بعدی
                            </a>
                        </div>
                        
                        <!-- Desktop Pagination -->
                        <div class="hidden sm:flex items-center justify-between w-full">
                            <div class="flex items-center gap-2">
                                <span class="text-xs sm:text-sm text-gray-600">
                                    صفحه <span class="font-bold text-blue-600">{{ $customers->currentPage() }}</span> از <span class="font-bold">{{ $customers->lastPage() }}</span>
                                </span>
                                <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                    {{ $customers->total() }} مورد
                                </span>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ $customers->previousPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ $customers->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $customers->nextPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-blue-50 hover:border-blue-400 transition-colors {{ !$customers->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById("customerSearch");
    const tableBody = document.getElementById("customerTable");
    const mobileList = document.getElementById("mobileCustomerList");

    searchInput.addEventListener("keyup", function() {
        const q = this.value.trim();
        fetch("{{ route('customer.picker.search') }}?q=" + encodeURIComponent(q))
            .then(res => res.json())
            .then(data => {
                // Update desktop table
                tableBody.innerHTML = "";
                if (data.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <div class="bg-gray-100 rounded-full p-3 mb-3">
                                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-500 font-medium">یافت نشد</p>
                                </div>
                            </td>
                        </tr>`;
                    
                    // Update mobile list
                    mobileList.innerHTML = `
                        <div class="p-8 text-center">
                            <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full mb-3">
                                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500">یافت نشد</p>
                        </div>`;
                    return;
                }
                
                data.forEach(customer => {
                    const companyName = (customer.company_name ?? '').replace(/'/g, "\\'");
                    
                    // Desktop table row
                    const row = `
                        <tr class="hover:bg-blue-50 transition-colors duration-150 group">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-blue-100 rounded font-bold text-gray-700 group-hover:text-blue-600 text-xs">
                                    ${customer.id}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                ${customer.company_name ?? ''}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                ${customer.name ?? ''}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                <button type="button" 
                                        class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                                        onclick="selectCustomer('${customer.id}', '${companyName}')">
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    انتخاب
                                </button>
                            </td>
                        </tr>`;
                    tableBody.insertAdjacentHTML("beforeend", row);
                    
                    // Mobile card
                    const card = `
                        <div class="p-3 hover:bg-blue-50 transition-colors duration-150 cursor-pointer"
                             onclick="selectCustomer('${customer.id}', '${companyName}')">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-600 rounded font-bold text-xs">
                                        ${customer.id}
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">${customer.company_name ?? ''}</div>
                                        <div class="text-xs text-gray-500">${customer.name ?? ''}</div>
                                    </div>
                                </div>
                                <button type="button" 
                                        class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    انتخاب
                                </button>
                            </div>
                        </div>`;
                    mobileList.insertAdjacentHTML("beforeend", card);
                });
            })
            .catch(() => {
                tableBody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-red-600 text-sm">خطا در جستجو</td></tr>';
                mobileList.innerHTML = '<div class="p-8 text-center text-red-600 text-sm">خطا در جستجو</div>';
            });
    });
</script>

</body>
</html>
