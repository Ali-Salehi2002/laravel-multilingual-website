@php
    $collapseId = 'perm-collapse-' . $permission->id;
    $hasChildren = empty($permission->url) && $permission->children && $permission->count();
    $url = !empty($permission->url) ? route($permission->url) : null;
    $level = $level ?? 0;

    // Row color based on level
    $rowColor = match($level) {
        0 => 'perm-level-primary',
        1 => 'perm-level-secondary',
        2 => 'perm-level-tertiary',
        default => 'perm-level-default'
    };
    
    // Icon based on level and type
    $iconClass = match($level) {
        0 => 'bi bi-folder',
        1 => 'bi bi-folder2',
        2 => 'bi bi-folder-plus',
        default => 'bi bi-file-earmark'
    };
    
    if ($hasChildren) {
        $iconClass = 'bi bi-folder-fill';
    } elseif ($url) {
        $iconClass = 'bi bi-box-arrow-up-right';
    }
@endphp

@if(isset($user) && $user->hasAnyPermissionInTree($permission))
    <div class="perm-card perm-level-{{ $level }}">
        <div 
            class="perm-row d-flex justify-content-between align-items-center p-3 rounded {{ $rowColor }} {{ $hasChildren || $url ? 'perm-clickable' : '' }}"
            @if($hasChildren)
                data-bs-toggle="collapse" 
                data-bs-target="#{{ $collapseId }}" 
                aria-expanded="false"
            @elseif($url)
                onclick="window.location.href='{{ $url }}'"
            @endif
        >
            <div class="d-flex align-items-center">
                <span class="perm-icon me-2">
                    <i class="{{ $iconClass }}"></i>
                </span>
                <span class="perm-label fw-medium">{{ $permission->label ?? $permission->name }}</span>
            </div>
            <span class="perm-chevron text-muted">
                @if($hasChildren)
                    <i class="bi bi-chevron-down perm-chevron-icon"></i>
                @elseif($url)
                    <i class="bi bi-box-arrow-up-right"></i>
                @endif
            </span>
        </div>

        @if($hasChildren)
            <div id="{{ $collapseId }}" class="collapse perm-children">
                @foreach($permission->children as $child)
                    @include('admin.permissions.partials.dashboard-item', [
                        'permission' => $child,
                        'user' => $user,
                        'level' => $level + 1
                    ])
                @endforeach
            </div>
        @endif
    </div>
@endif