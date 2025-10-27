@php $indent = $level * 32; @endphp

<div class="permission-item relative" data-level="{{ $level }}">

    {{-- Vertical line for child items --}}
    @if($level > 0)
        <div class="absolute top-0 bottom-0 w-0.5 bg-blue-300" style="right: {{ ($level - 1) * 32 + 16 }}px;"></div>
        <div class="absolute top-1/2 h-0.5 bg-blue-300" style="right: {{ ($level - 1) * 32 + 16 }}px; width: 24px;"></div>
    @endif

    <div class="permission-row bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-3 transition-colors duration-150 relative" style="margin-right: {{ $indent }}px;">
        
        <div class="flex items-center gap-3">
            
            {{-- COLLAPSE TOGGLE (far right) --}}
            <div class="flex items-center order-1" style="min-width:32px;">
                @if($permission->children->count())
                    <button
                        class="collapse-toggle inline-flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-colors duration-200"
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
            
            {{-- TEXT + CHECKBOX (grows to fill space on the left) --}}
            <div class="permission-content flex-grow text-right order-2">
                <div class="flex flex-col gap-1">
                    <label class="flex items-center justify-start gap-2 cursor-pointer">
                        <span class="font-bold text-gray-800 text-sm">{{ $permission->label ?? $permission->name }}</span>
                        <input
                            type="checkbox"
                            name="permissions[]"
                            value="{{ $permission->id }}"
                            class="permission-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 cursor-pointer"
                            data-permission-id="{{ $permission->id }}"
                            @if(in_array($permission->id, $userPermissions)) checked @endif
                        >
                    </label>

                    @if(!empty($permission->url))
                        <div class="text-xs text-gray-500 text-right">
                            <a href="{{ $permission->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">
                                {{ $permission->url }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- CHILDREN: collapsed by default --}}
    @if($permission->children->count())
        <div class="hidden permission-children mt-2 space-y-2" id="children-{{ $permission->id }}">
            @foreach($permission->children as $child)
                @include('admin.helpers-data.permissions.partials.permission-checkbox', [
                    'permission' => $child,
                    'level' => $level + 1,
                    'userPermissions' => $userPermissions
                ])
            @endforeach
        </div>
    @endif
</div>
