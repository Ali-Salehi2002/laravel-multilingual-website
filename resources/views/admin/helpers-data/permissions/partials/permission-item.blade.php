@php $indent = $level * 32; @endphp

<div class="permission-item relative" data-level="{{ $level }}">
    
    {{-- Vertical line for child items --}}
    @if($level > 0)
        <div class="absolute top-0 bottom-0 w-0.5 bg-purple-300" style="right: {{ ($level - 1) * 32 + 16 }}px;"></div>
        <div class="absolute top-1/2 h-0.5 bg-purple-300" style="right: {{ ($level - 1) * 32 + 16 }}px; width: 24px;"></div>
    @endif

    <div class="permission-row bg-white hover:bg-purple-50 border border-gray-200 rounded-lg p-3 transition-colors duration-150 relative" style="margin-right: {{ $indent }}px;">

        <div class="flex items-center gap-3">
            
            {{-- COLLAPSE TOGGLE (far right) --}}
            <div class="flex items-center order-1" style="min-width:32px;">
                @if($permission->children->count())
                    <button
                        class="collapse-toggle inline-flex items-center justify-center w-8 h-8 bg-purple-100 hover:bg-purple-200 text-purple-600 rounded-lg transition-colors duration-200"
                        type="button"
                        onclick="toggleChildren(event, 'children-{{ $permission->id }}')"
                        aria-expanded="false"
                        aria-controls="children-{{ $permission->id }}"
                        title="نمایش/پنهان زیرمجموعه">
                        <svg class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 5l-7 7-7-7"></path>
                        </svg>
                    </button>
                @else
                    <div style="width:32px;"></div>
                @endif
            </div>

            {{-- ACTIONS (right side, after toggle) --}}
            <div class="permission-actions flex gap-1.5 items-center order-2">
                <a href="{{ route('permissions.edit', $permission->id) }}" 
                   class="inline-flex items-center px-2.5 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>

                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="inline-block"
                      onsubmit="return confirm('آیا از حذف این دسترسی مطمئن هستید؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center px-2.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
            
            {{-- TEXT (grows to fill remaining space on the left) --}}
            <div class="permission-content flex-grow text-right order-3">
                <div class="flex flex-col gap-1">
                    <div class="font-bold text-gray-800 text-sm">{{ $permission->label ?? $permission->name }}</div>
                    <div class="text-xs text-gray-500">{{ $permission->name }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- CHILDREN: collapsed by default --}}
    @if($permission->children->count())
        <div class="hidden permission-children mt-2 space-y-2" id="children-{{ $permission->id }}">
            @foreach($permission->children as $child)
                @include('admin.helpers-data.permissions.partials.permission-item', ['permission' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
