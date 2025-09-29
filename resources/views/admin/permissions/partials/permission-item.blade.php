<div class="card mb-1" style="margin-right: {{ $level * 30 }}px; border-radius: 0.5rem;">
    <div class="card-body d-flex justify-content-between align-items-center flex-row-reverse">
        <div>
            <strong>{{ $permission->label ?? $permission->name }}</strong> 
            <small class="text-muted">ID: {{ $permission->id }}</small>
        </div>
        <div class="d-flex gap-1">
            <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-warning">ویرایش</a>
            <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
            </form>
        </div>
    </div>
</div>

@if($permission->children->count())
    @foreach($permission->children as $child)
        @include('admin.permissions.partials.permission-item', ['permission' => $child, 'level' => $level + 1])
    @endforeach
@endif
