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
                    <!-- feather icon -->
                    <i data-feather="chevron-left" aria-hidden="true"></i>
                    <span class="visually-hidden">نمایش/پنهان زیرمجموعه</span>
                </button>
            @else
                <!-- placeholder to keep alignment -->
                <div style="width:38px;"></div>
            @endif
        </div>

        {{-- ACTIONS (left area, next to toggle) --}}
        <div class="permission-actions d-flex gap-1 align-items-center me-2">
            <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-warning">ویرایش</a>

            <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
            </form>
        </div>

        {{-- TEXT ON THE RIGHT --}}
        <div class="permission-content text-end flex-grow-1 me-3">
            <div class="d-flex flex-column">
                <div class="fw-bold">{{ $permission->label ?? $permission->name }}</div>
                <small class="text-muted">ID: {{ $permission->id }}</small>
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
                @include('admin.permissions.partials.permission-item', ['permission' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
