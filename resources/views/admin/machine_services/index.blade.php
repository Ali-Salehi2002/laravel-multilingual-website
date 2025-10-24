@component('admin.layouts.content', ['title' => 'مدیریت سرویس‌ها'])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Compact Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <div class="bg-teal-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">سرویس‌های ماشین آلات</h1>
                    </div>
                </div>
                
            @can('machine-services.create')
                    <a href="{{ route('machine-services.create') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors duration-200 text-xs sm:text-sm font-medium">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="hidden sm:inline">افزودن سرویس جدید</span>
                        <span class="sm:hidden">جدید</span>
                </a>
            @endcan
        </div>
    </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-xl shadow-sm mb-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="bg-teal-600 px-3 py-2 sm:px-4 sm:py-2.5">
                <h2 class="text-sm sm:text-base font-semibold text-white flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>لیست سرویس‌ها</span>
                    <span class="mr-auto text-xs bg-teal-700 px-2 py-0.5 rounded">{{ $services->total() }} مورد</span>
                </h2>
</div>

            <!-- Mobile Cards View -->
            <div class="block lg:hidden divide-y divide-gray-200">
                @forelse($services as $service)
                    <div class="p-3 hover:bg-teal-50 transition-colors duration-150">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-teal-100 text-teal-600 rounded font-bold text-xs">
                                        {{ $loop->iteration }}
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $service->machinery?->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">کیلومتر بعدی: {{ $service->next_km }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-xs text-gray-600 grid grid-cols-2 gap-1">
                                <span>تاریخ قبلی: {{ $service->previous_date ? \Morilog\Jalali\Jalalian::fromDateTime($service->previous_date)->format('Y/m/d') : '-' }}</span>
                                <span>تاریخ بعدی: {{ \Morilog\Jalali\Jalalian::fromDateTime($service->next_date)->format('Y/m/d') }}</span>
                            </div>
                            <div class="flex gap-1.5 pt-2 flex-wrap">
                                @can('machine-services.view')
                                    <a href="{{ route('machine-services.show', $service->id) }}" 
                                       class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        نمایش
                                    </a>
                                @endcan
                                @can('machine-services.edit')
                                    <a href="{{ route('machine-services.edit', $service->id) }}" 
                                       class="inline-flex items-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        ویرایش
                                    </a>
                                @endcan
                                @can('machine-services.delete')
                                    <form action="{{ route('machine-services.destroy', $service->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('آیا از حذف این سرویس مطمئن هستید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            حذف
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full mb-3">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">هیچ سرویسی ثبت نشده است</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                #
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                نام دستگاه
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                تاریخ قبلی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                تاریخ بعدی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                کیلومتر قبلی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                کیلومتر بعدی
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-center text-xs font-bold text-gray-700 uppercase">
                                عملیات
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($services as $service)
                            <tr class="hover:bg-teal-50 transition-colors duration-150 group">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 bg-gray-100 group-hover:bg-teal-100 rounded font-bold text-gray-700 group-hover:text-teal-600 text-xs">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center font-semibold">
                                    {{ $service->machinery?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $service->previous_date ? \Morilog\Jalali\Jalalian::fromDateTime($service->previous_date)->format('Y/m/d') : '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ \Morilog\Jalali\Jalalian::fromDateTime($service->next_date)->format('Y/m/d') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $service->previous_km ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-center">
                                    {{ $service->next_km }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                    <div class="flex justify-center gap-1.5">
                                        @can('machine-services.view')
                                            <a href="{{ route('machine-services.show', $service->id) }}" 
                                               class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                                               title="نمایش جزئیات">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        @endcan

                                        @can('machine-services.edit')
                                            <a href="{{ route('machine-services.edit', $service->id) }}" 
                                               class="inline-flex items-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                                               title="ویرایش">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                        @endcan

                                        @can('machine-services.delete')
                                            <form action="{{ route('machine-services.destroy', $service->id) }}" 
                                                  method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('آیا از حذف این سرویس مطمئن هستید؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                                                        title="حذف">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <div class="bg-gray-100 rounded-full p-3 mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">هیچ سرویسی ثبت نشده است</p>
                                        <p class="text-xs text-gray-400 mt-1">برای شروع، یک سرویس جدید اضافه کنید</p>
                                    </div>
                                </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
            </div>

            <!-- Pagination -->
            @if($services->hasPages())
                <div class="bg-gray-50 px-3 py-2.5 sm:px-4 sm:py-3 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                        <!-- Mobile Pagination -->
                        <div class="flex w-full sm:hidden gap-2">
                <a href="{{ $services->previousPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ $services->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                    قبلی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                </a>
                <a href="{{ $services->nextPageUrl() ?? '#' }}" 
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors {{ !$services->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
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
                                    صفحه <span class="font-bold text-teal-600">{{ $services->currentPage() }}</span> از <span class="font-bold">{{ $services->lastPage() }}</span>
                                </span>
                                <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200">
                                    {{ $services->total() }} مورد
                                </span>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="{{ $services->previousPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-teal-50 hover:border-teal-400 transition-colors {{ $services->onFirstPage() ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </a>
                                <a href="{{ $services->nextPageUrl() ?? '#' }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-teal-50 hover:border-teal-400 transition-colors {{ !$services->hasMorePages() ? 'opacity-50 cursor-not-allowed' : '' }}">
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

@endcomponent