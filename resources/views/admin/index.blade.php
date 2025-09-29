@component('admin.layouts.content')
<div class="admin-dashboard container my-4" dir="rtl">
    <h4 class="mb-3">{{ $topLevelPermission->label }}</h4>

  @php
    if (!function_exists('renderPermissions')) {
        function renderPermissions($permissions, $user, $parentId = null) {
            foreach ($permissions as $permission) {
                if ($user->hasAnyPermissionInTree($permission)) {
                    $collapseId = 'collapse-' . $permission->id;
                    echo '<div class="card mb-2">';

                    // Card header
                    echo '<div class="card-header p-2 d-flex justify-content-between align-items-center" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '" aria-expanded="false">';
                    echo '<div class="d-flex align-items-center">';
                    echo '<div class="icon-circle bg-primary text-white me-2" style="width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:50%;">';
                    echo '<i data-feather="' . ($permission->icon ?? 'lock') . '"></i>';
                    echo '</div>';
                    echo '<span>' . $permission->label . '</span>';
                    echo '</div>';
                    echo '<div><i class="bi bi-chevron-down"></i></div>';
                    echo '</div>';

                    // Collapsible body
                    echo '<div id="' . $collapseId . '" class="collapse">';
                    echo '<div class="card-body p-2">';

                    if ($permission->route) {
                        echo '<a href="' . $permission->route . '" class="btn btn-sm btn-outline-primary mb-2">باز کردن</a>';
                    }

                    if ($permission->children->count()) {
                        renderPermissions($permission->children, $user, $permission->id);
                    }

                    echo '</div>';
                    echo '</div>';

                    echo '</div>';
                }
            }
        }
    }
@endphp


    @php
        renderPermissions($topLevelPermission->children, $user);
    @endphp
</div>
@endcomponent

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof feather !== 'undefined') feather.replace();
    });
</script>
