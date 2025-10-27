<div class="overflow-x-auto">
    <table class="w-full text-sm text-right border-collapse border border-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th class="border border-gray-300 px-0.5 py-2 sm:px-2 sm:py-2.5 text-xs sm:text-sm md:text-base font-semibold text-gray-700 text-right" style="width: 30px;">#</th>
                <th class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5 text-xs sm:text-sm md:text-base font-semibold text-gray-700 text-right">شرح</th>
                <th class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5 text-xs sm:text-sm md:text-base font-semibold text-gray-700 text-right">توضیحات</th>
                @if(isset($showStatus) && $showStatus)
                <th class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5 text-xs sm:text-sm md:text-base font-semibold text-gray-700 text-right" style="width: 80px;">وضعیت</th>
                @endif
                <th class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5 text-xs sm:text-sm md:text-base font-semibold text-gray-700 text-center" style="width: 40px;">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tendersList as $tender)
                @php
                    $uniqueCommentersCount = $tender->tenderComments->pluck('user_id')->unique()->count();
                    $groupedComments = $tender->tenderComments
                        ->sortByDesc('created_at')
                        ->groupBy('user_id')
                        ->map(function ($comments) {
                            return $comments->first();
                        });
                    $rowId = ($idPrefix ?? '') . ($idPrefix ? '-' : '') . $tender->id;
                    
                    // Check if current user has commented
                    $currentUserId = auth()->user()->id; // Get the actual numeric ID from user object
                    
                    $currentUserComments = $tender->tenderComments->where('user_id', $currentUserId);
                    $currentUserHasCommented = $currentUserComments->isNotEmpty();
                    
                    // Check if user can comment on tenders
                    $canComment = auth()->user()->can('tender-comments.create');
                    
                    // Determine row background color
                    $rowBgClass = '';
                    
                    if (!$canComment) {
                        // User can't comment (only has view permission)
                        // Show green if 4+ users have commented, otherwise normal background
                        if ($uniqueCommentersCount >= 4) {
                            $rowBgClass = 'bg-green-100 hover:bg-green-200';
                        } else {
                            $rowBgClass = 'hover:bg-gray-50';
                        }
                    } elseif (!$currentUserHasCommented) {
                        // User can comment but hasn't commented - warning background
                        $rowBgClass = 'bg-yellow-100 hover:bg-yellow-200';
                    } elseif ($currentUserHasCommented && auth()->user()->can('tenders.update') && $uniqueCommentersCount >= 4) {
                        // User has commented AND can update AND 4+ distinct users have commented - green background
                        $rowBgClass = 'bg-green-100 hover:bg-green-200';
                    } else {
                        // User has commented but conditions for green not met - normal background
                        $rowBgClass = 'hover:bg-gray-50';
                    }
                @endphp
                
                <tr class="tenders-index-clickable-row transition-colors {{ $rowBgClass }}" data-bs-target="#comments-{{ $rowId }}">
                    <td class="border border-gray-300 px-0.5 py-2 sm:px-2 sm:py-2.5 text-gray-700 font-semibold text-xs sm:text-sm">{{ $loop->iteration }}</td>
                    <td class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5">
                        <div class="font-medium text-gray-800 text-xs sm:text-sm md:text-base leading-tight mb-0.5">{{ $tender->title }}</div>
                        <div class="text-xs sm:text-sm text-gray-500 leading-tight">{{ $tender->employer }}</div>
                    </td>
                    <td class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5">
                        <div class="space-y-0.5 text-xs sm:text-sm text-gray-600 leading-tight">
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap">مبلغ:</span>
                                <span class="font-medium text-left">{{ number_format($tender->amount) }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap">دریافت:</span>
                                <span class="text-left">{{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('y/m/d') : '-' }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap">ارسال:</span>
                                <span class="text-left">{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('y/m/d') : '-' }}</span>
                            </div>
                            @if(isset($showTenderType) && $showTenderType)
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap">نوع:</span>
                                <span class="text-left">{{ $tender->is_two_stage ? '2 مرحله' : '1 مرحله' }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                    @if(isset($showStatus) && $showStatus)
                    <td class="border border-gray-300 px-1 py-2 sm:px-3 sm:py-2.5">
                        @php 
                            $controle = $tender->tenderControle;
                            $statusLabels = [
                                'documents_received' => 'دریافت اسناد',
                                'under_review' => 'دردست بررسی',
                                'estimated' => 'برآورد شده',
                            ];
                            $statusColors = [
                                'documents_received' => 'bg-yellow-100 text-yellow-700',
                                'under_review' => 'bg-blue-100 text-blue-700',
                                'estimated' => 'bg-green-100 text-green-700',
                            ];
                        @endphp
                        @if($controle)
                            <div class="space-y-1 text-xs sm:text-sm leading-tight">
                                <span class="inline-flex px-1.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$controle->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$controle->status] ?? 'نامشخص' }}
                                </span>
                                @if($tender->visit_date)
                                    <div class="text-gray-600 text-xs">
                                        <span class="text-gray-500">بازدید:</span> {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('y/m/d') }}
                                    </div>
                                @endif
                                @if($controle->documents_explanation)
                                    <div class="hidden md:block text-gray-700 text-xs mt-1 p-1.5 bg-gray-50 rounded border border-gray-200">
                                        <span class="text-gray-500 font-medium">توضیحات:</span>
                                        <span class="block mt-0.5">{{ $controle->documents_explanation }}</span>
                                    </div>
                                @endif
                                
                                @if($tender->status !== 'in_progress')
                                    @if($tender->guarantee_letter)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-300" title="ضمانت نامه دریافت شده">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                            ضمانت نامه
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300" title="ضمانت نامه دریافت نشده">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            ضمانت نامه
                                        </span>
                                    @endif
                                @endif
                            </div>
                        @else
                            <div class="space-y-1">
                                @if($tender->visit_date)
                                    <div class="text-xs text-gray-600">
                                        <span class="text-gray-500">بازدید:</span> {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('y/m/d') }}
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                                
                                @if($tender->status !== 'in_progress')
                                    @if($tender->guarantee_letter)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-300" title="ضمانت نامه دریافت شده">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                            ضمانت نامه
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300" title="ضمانت نامه دریافت نشده">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            ضمانت نامه
                                        </span>
                                    @endif
                                @endif
                            </div>
                        @endif
                    </td>
                    @endif
                    <td class="border border-gray-300 px-0.5 py-1 sm:px-2 sm:py-2" onclick="event.stopPropagation();">
                        <div class="flex flex-col items-center justify-center gap-0.5">
                            @can('tenders.view')
                                <a href="{{ route('tenders.show', $tender->id) }}" 
                                   class="inline-flex items-center justify-center p-1.5 sm:p-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors"
                                   title="نمایش">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            @endcan
                            @can('tenders.edit')
                                <a href="{{ route('tenders.edit', $tender->id) }}" 
                                   class="inline-flex items-center justify-center p-1.5 sm:p-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded transition-colors"
                                   title="ویرایش">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                            @endcan
                            @can('tenders.delete')
                                <form action="{{ route('tenders.destroy', $tender->id) }}" 
                                      method="POST" 
                                      class="inline-flex m-0"
                                      onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center justify-center p-1.5 sm:p-2 bg-red-600 hover:bg-red-700 text-white rounded transition-colors"
                                            title="حذف">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            @endcan
                            @can('tenders.controle')
                                <a href="{{ route('tender_controles.show', $tender) }}" 
                                   class="inline-flex items-center justify-center p-1.5 sm:p-2 bg-gray-600 hover:bg-gray-700 text-white rounded transition-colors"
                                   title="کنترل">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </a>
                            @endcan
                            @can('Management-of-guarantees')
                                @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'didnt_participate']))
                                    <a href="{{ route('tender-guarantees.show', $tender) }}" 
                                       class="inline-flex items-center justify-center p-1.5 sm:p-2 bg-slate-600 hover:bg-slate-700 text-white rounded transition-colors"
                                       title="ضمانت نامه">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </a>
                                @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                
                {{-- Collapsible Comments Row --}}
                <tr class="tenders-index-collapse" id="comments-{{ $rowId }}" style="display: none;">
                    <td colspan="{{ isset($showStatus) && $showStatus ? '5' : '4' }}" class="bg-gray-50 px-2 py-2">
                        @if($groupedComments->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-center">
                                    <thead>
                                        <tr>
                                            @foreach($groupedComments as $comment)
                                                <th class="px-2 py-1 text-xs font-medium text-gray-700">
                                                    {{ preg_replace('/^(آقای|رسول|مهندس|دکتر)\s*/u', '', $comment->user?->name ?? 'کاربر') }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            @foreach($groupedComments as $comment)
                                                <td class="px-2 py-2">
                                                    @if($comment->approved)
                                                        <svg class="w-6 h-6 mx-auto text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    @else
                                                        <svg class="w-6 h-6 mx-auto text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Status Update Buttons --}}
                            @if($uniqueCommentersCount >= 4)
                                @can('tenders.update')
                                    <div class="border-t border-gray-200 pt-2 mt-2">
                                        <form action="{{ route('tenders.update-status', $tender->id) }}" 
                                              method="POST" 
                                              class="flex items-center justify-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <span class="text-xs sm:text-sm font-medium text-gray-700">شرکت در مناقصه:</span>
                                            
                                            <button type="submit" 
                                                    name="status" 
                                                    value="approved" 
                                                    class="inline-flex items-center px-2 py-1 sm:px-3 sm:py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs sm:text-sm rounded-lg transition-colors"
                                                    onclick="return confirm('آیا از تایید این مناقصه مطمئن هستید؟')">
                                                تایید
                                            </button>

                                            <button type="submit" 
                                                    name="status" 
                                                    value="rejected" 
                                                    class="inline-flex items-center px-2 py-1 sm:px-3 sm:py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm rounded-lg transition-colors"
                                                    onclick="return confirm('آیا از رد این مناقصه مطمئن هستید؟')">
                                                رد
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            @endif
                        @else
                            <p class="text-xs text-gray-500 text-center py-2">هیچ نظری ثبت نشده است.</p>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

