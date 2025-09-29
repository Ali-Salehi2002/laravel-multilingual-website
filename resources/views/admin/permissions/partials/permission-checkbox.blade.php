<div class="card mb-1" style="margin-right: {{ $level * 30 }}px; border-radius: 0.5rem;">
    <div class="card-body d-flex justify-content-between align-items-center flex-row-reverse">
        <div>
            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                @if(in_array($permission->id, $userPermissions)) checked @endif>
            <strong>{{ $permission->label ?? $permission->name }}</strong> 
            <small class="text-muted">ID: {{ $permission->id }}</small>
        </div>
    </div>
</div>

@if($permission->children->count())
    @foreach($permission->children as $child)
        @include('admin.permissions.partials.permission-checkbox', ['permission' => $child, 'level' => $level + 1])
    @endforeach
@endif
