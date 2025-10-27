@component('admin.layouts.content', ['breadcrumbs' => [
    ['label' => 'مناقصات', 'url' => route('tenders.index')],
    ['label' => 'مشاهده نظرات']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800">نظرات مناقصات</h1>
                </div>
                <a href="{{ route('tenders.index', ['status' => 'supervision']) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- Comments Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-3 sm:p-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-2 py-2 sm:px-3 sm:py-2.5 text-xs font-semibold text-gray-700 text-right sticky right-0 bg-gray-50">عنوان مناقصه</th>

                                @php
                                    // Collect unique user names who commented
                                    $allUsers = collect();
                                    foreach($tenders as $t) {
                                        $allUsers = $allUsers->merge($t->tenderComments->pluck('user.name'));
                                    }
                                    $allUsers = $allUsers->unique()->values();
                                @endphp

                                @foreach($allUsers as $username)
                                    <th class="px-2 py-2 sm:px-3 sm:py-2.5 text-xs font-semibold text-gray-700 text-center">
                                        {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $username ?? '---') }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($tenders as $tender)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-2 py-2 sm:px-3 sm:py-2.5 font-semibold text-gray-800 sticky right-0 bg-white">{{ $tender->title }}</td>

                                    @foreach($allUsers as $username)
                                        @php
                                            // Find latest comment by this user for this tender
                                            $comment = $tender->tenderComments
                                                ->where('user.name', $username)
                                                ->sortByDesc('created_at')
                                                ->first();
                                        @endphp

                                        <td class="px-2 py-2 sm:px-3 sm:py-2.5 text-center">
                                            @if($comment)
                                                @if($comment->approved)
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-600">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="{{ $allUsers->count() + 1 }}" class="px-3 py-8 text-center text-gray-500">
                                        هیچ مناقصه‌ای ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if($tenders->hasPages())
                <div class="border-t border-gray-200 px-3 py-3 sm:px-4 flex flex-col items-center justify-center gap-3">
                    <!-- Navigation Buttons -->
                    <div class="flex items-center gap-2">
                        @if($tenders->onFirstPage())
                            <button disabled class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-400 rounded-lg text-xs cursor-not-allowed">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </button>
                        @else
                            <a href="{{ $tenders->previousPageUrl() }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg text-xs transition-colors">
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>
                        @endif

                        @if($tenders->hasMorePages())
                            <a href="{{ $tenders->nextPageUrl() }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg text-xs transition-colors">
                                بعدی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        @else
                            <button disabled class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-400 rounded-lg text-xs cursor-not-allowed">
                                بعدی
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                    
                    <!-- Page Info -->
                    <div class="text-xs text-gray-500">
                        صفحه {{ $tenders->currentPage() }} از {{ $tenders->lastPage() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>

@endcomponent
