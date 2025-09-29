@php $indent = $level * 28; @endphp

<div class="permission-item" data-level="{{ $level }}" style="margin-right: {{ $indent }}px;">

    <div class="permission-row d-flex align-items-center justify-content-between">

        {{-- COLLAPSE TOGGLE (far left) --}}
        <div class="d-flex align-items-center" style="min-width:48px;">
            @if($permission->children->count())
                <button
                    class="btn btn-sm collapse-toggle"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#children-{{ $permission->id }}"
                    aria-expanded="false"
                    aria-controls="children-{{ $permission->id }}"
                    title="نمایش/پنهان زیرمجموعه">
                    <i data-feather="chevron-left" aria-hidden="true"></i>
                    <span class="visually-hidden">نمایش/پنهان زیرمجموعه</span>
                </button>
            @else
                <!-- placeholder to keep alignment -->
                <div style="width:38px;"></div>
            @endif
        </div>

        {{-- TEXT + CHECKBOX (right side) --}}
        <div class="permission-content text-end flex-grow-1 me-3">
            <div class="d-flex flex-column">
                <label class="d-flex align-items-center gap-2">
                    <input
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->id }}"
                        class="permission-checkbox"
                        data-permission-id="{{ $permission->id }}"
                        @if(in_array($permission->id, $userPermissions)) checked @endif
                    >
                    <span class="fw-bold">{{ $permission->label ?? $permission->name }}</span>
                </label>

                @if(!empty($permission->url))
                    <div class="small"><a href="{{ $permission->url }}" target="_blank" class="text-decoration-none">{{ $permission->url }}</a></div>
                @endif
            </div>
        </div>
    </div>

    {{-- CHILDREN: collapsed by default --}}
    @if($permission->children->count())
        <div class="collapse permission-children mt-2" id="children-{{ $permission->id }}">
            @foreach($permission->children as $child)
                @include('admin.permissions.partials.permission-checkbox', [
                    'permission' => $child,
                    'level' => $level + 1,
                    'userPermissions' => $userPermissions
                ])
            @endforeach
        </div>
    @endif
</div>
