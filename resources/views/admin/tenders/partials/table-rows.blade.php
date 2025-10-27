<div class="overflow-x-auto">
    <table class="w-full text-sm text-right border-collapse">
        <thead>
            <tr class="bg-gradient-to-l from-slate-50 to-gray-50 border-b-2 border-slate-200">
                <th class="px-1 py-2 sm:px-3 sm:py-3 text-sm md:text-base font-bold text-slate-800 text-right border border-slate-600" style="width: 30px;">#</th>
                <th class="px-1 py-2 sm:px-3 sm:py-3 text-sm md:text-base font-bold text-slate-800 text-right border border-slate-600">شرح</th>
                <th class="px-1 py-2 sm:px-3 sm:py-3 text-sm md:text-base font-bold text-slate-800 text-right border border-slate-600">توضیحات</th>
                @if(isset($showStatus) && $showStatus)
                <th class="hidden md:table-cell px-1 py-2 sm:px-3 sm:py-3 text-sm md:text-base font-bold text-slate-800 text-right border border-slate-600" style="width: 100px;">وضعیت</th>
                @endif
                <th class="px-1 py-2 sm:px-3 sm:py-3 text-sm md:text-base font-bold text-slate-800 text-center border border-slate-600" style="min-width: 60px;">عملیات</th>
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
                
                <tr class="tenders-index-clickable-row transition-all border-b border-gray-200 {{ $rowBgClass }}" data-bs-target="#comments-{{ $rowId }}">
                    <td class="px-1 py-2 sm:px-3 sm:py-3 text-slate-700 font-bold text-sm md:text-base border border-slate-600">{{ $loop->iteration }}</td>
                    <td class="px-1 py-2 sm:px-3 sm:py-3 border border-slate-600">
                        <div class="font-semibold text-slate-800 text-sm md:text-base leading-tight mb-0.5 sm:mb-1">
                            <span class="md:hidden">{{ Str::limit($tender->title, 35, '...') }}</span>
                            <span class="hidden md:inline">{{ $tender->title }}</span>
                        </div>
                        <div class="text-sm text-gray-600 leading-tight">
                            <span class="md:hidden">{{ Str::limit($tender->employer, 30, '...') }}</span>
                            <span class="hidden md:inline">{{ $tender->employer }}</span>
                        </div>
                    </td>
                    <td class="px-1 py-2 sm:px-3 sm:py-3 border border-slate-600">
                        <div class="space-y-0.5 sm:space-y-1 text-sm text-gray-700 leading-tight">
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap font-medium">مبلغ:</span>
                                <span class="font-semibold text-left">{{ number_format($tender->amount) }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap font-medium">دریافت:</span>
                                <span class="text-left">{{ $tender->document_receive_date ? \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('y/m/d') : '-' }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap font-medium">ارسال:</span>
                                <span class="text-left">{{ $tender->proposal_deadline ? \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('y/m/d') : '-' }}</span>
                            </div>
                            @if(isset($showTenderType) && $showTenderType)
                            <div class="flex items-start justify-between gap-1">
                                <span class="text-gray-500 whitespace-nowrap font-medium">نوع:</span>
                                <span class="text-left">{{ $tender->is_two_stage ? '2 مرحله' : '1 مرحله' }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                    @if(isset($showStatus) && $showStatus)
                    <td class="hidden md:table-cell px-1 py-2 sm:px-3 sm:py-3 border border-slate-600">
                        @php 
                            $controle = $tender->tenderControle;
                            $statusLabels = [
                                'documents_received' => 'دریافت اسناد',
                                'under_review' => 'دردست بررسی',
                                'estimated' => 'برآورد شده',
                            ];
                            $statusColors = [
                                'documents_received' => 'bg-amber-100 text-amber-700 border-amber-300',
                                'under_review' => 'bg-blue-100 text-blue-700 border-blue-300',
                                'estimated' => 'bg-emerald-100 text-emerald-700 border-emerald-300',
                            ];
                        @endphp
                        @if($controle)
                            <div class="space-y-1.5 text-sm leading-tight">
                                <span class="inline-flex px-2 py-1 rounded-md text-sm font-semibold border {{ $statusColors[$controle->status] ?? 'bg-gray-100 text-gray-700 border-gray-300' }}">
                                    {{ $statusLabels[$controle->status] ?? 'نامشخص' }}
                                </span>
                                @if($tender->visit_date)
                                    <div class="text-gray-600 text-sm">
                                        <span class="text-gray-500 font-medium">بازدید:</span> {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('y/m/d') }}
                                    </div>
                                @endif
                                
                                @if($tender->status !== 'in_progress')
                                    @if($tender->guarantee_letter)
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-sm font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300" title="ضمانت نامه دریافت شده">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                            </svg>
                                            ضمانت
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-sm font-semibold bg-rose-100 text-rose-800 border border-rose-300" title="ضمانت نامه دریافت نشده">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            ضمانت
                                        </span>
                                    @endif
                                @endif
                            </div>
                        @else
                            <div class="space-y-1.5">
                                @if($tender->visit_date)
                                    <div class="text-sm text-gray-600">
                                        <span class="text-gray-500 font-medium">بازدید:</span> {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->visit_date)->format('y/m/d') }}
                                    </div>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                                
                                @if($tender->status !== 'in_progress')
                                    @if($tender->guarantee_letter)
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-sm font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300" title="ضمانت نامه دریافت شده">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                            </svg>
                                            ضمانت
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-sm font-semibold bg-rose-100 text-rose-800 border border-rose-300" title="ضمانت نامه دریافت نشده">
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            ضمانت
                                        </span>
                                    @endif
                                @endif
                            </div>
                        @endif
                    </td>
                    @endif
                    <td class="px-1 py-2 sm:px-2 sm:py-2 border border-slate-600" onclick="event.stopPropagation();">
                        <div class="flex flex-wrap lg:flex-nowrap items-center justify-center gap-0.5 sm:gap-1">
                            @can('tenders.view')
                                <a href="{{ route('tenders.show', $tender->id) }}" 
                                   class="inline-flex items-center justify-center p-1 sm:p-1.5 border sm:border-2 border-blue-600 hover:bg-blue-600 text-blue-600 hover:text-white rounded-md transition-all"
                                   title="نمایش">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            @endcan
                            @can('tenders.edit')
                                <a href="{{ route('tenders.edit', $tender->id) }}" 
                                   class="inline-flex items-center justify-center p-1 sm:p-1.5 border sm:border-2 border-amber-600 hover:bg-amber-600 text-amber-600 hover:text-white rounded-md transition-all"
                                   title="ویرایش">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                            class="inline-flex items-center justify-center p-1 sm:p-1.5 border sm:border-2 border-rose-600 hover:bg-rose-600 text-rose-600 hover:text-white rounded-md transition-all"
                                            title="حذف">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            @endcan
                            @can('tenders.controle')
                                <a href="{{ route('tender_controles.show', $tender) }}" 
                                   class="inline-flex items-center justify-center p-1 sm:p-1.5 border sm:border-2 border-slate-700 hover:bg-slate-700 text-slate-700 hover:text-white rounded-md transition-all"
                                   title="کنترل">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </a>
                            @endcan
                            @can('Management-of-guarantees')
                                @if(in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'didnt_participate']))
                                    <a href="{{ route('tender-guarantees.show', $tender) }}" 
                                       class="inline-flex items-center justify-center p-1 sm:p-1.5 border sm:border-2 border-emerald-600 hover:bg-emerald-600 text-emerald-600 hover:text-white rounded-md transition-all"
                                       title="ضمانت نامه">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </a>
                                @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                
                {{-- Collapsible Comments Row --}}
                <tr class="tenders-index-collapse border-b border-gray-200" id="comments-{{ $rowId }}" style="display: none;">
                    <td colspan="{{ isset($showStatus) && $showStatus ? '5' : '4' }}" class="bg-slate-50 px-3 py-3">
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
                                    <div class="border-t border-slate-200 pt-3 mt-3">
                                        <form action="{{ route('tenders.update-status', $tender->id) }}" 
                                              method="POST" 
                                              class="flex items-center justify-center gap-2 flex-wrap">
                                            @csrf
                                            @method('PUT')
                                            <span class="text-xs sm:text-sm font-semibold text-slate-700">شرکت در مناقصه:</span>
                                            
                                            <button type="submit" 
                                                    name="status" 
                                                    value="approved" 
                                                    class="inline-flex items-center px-4 py-2 border-2 border-emerald-600 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs sm:text-sm rounded-lg transition-all font-medium"
                                                    onclick="return confirm('آیا از تایید این مناقصه مطمئن هستید؟')">
                                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                تایید
                                            </button>

                                            <button type="submit" 
                                                    name="status" 
                                                    value="rejected" 
                                                    class="inline-flex items-center px-4 py-2 border-2 border-rose-600 hover:bg-rose-600 text-rose-700 hover:text-white text-xs sm:text-sm rounded-lg transition-all font-medium"
                                                    onclick="return confirm('آیا از رد این مناقصه مطمئن هستید؟')">
                                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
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

