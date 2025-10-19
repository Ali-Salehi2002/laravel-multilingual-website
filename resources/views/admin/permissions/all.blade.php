@component('admin.layouts.content', ['title' => 'دسترسی‌ها'])
<div class="container" dir="rtl">
    <h3 class="mb-4">همه دسترسی‌ها</h3>
    <a href="{{ route('permissions.create') }}" class="btn btn-primary mb-3">دسترسی جدید</a>

    <!-- Top-level tabs (optional) -->
    <ul class="nav nav-tabs flex-row-reverse mb-3" id="permissionTabs" role="tablist">
        @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link {{ $index === 0 ? 'active' : '' }}"
                    id="tab-{{ $topPermission->id }}"
                    data-bs-toggle="tab"
                    data-bs-target="#permission-{{ $topPermission->id }}"
                    data-edit-url="{{ route('permissions.edit', $topPermission->id) }}"
                    type="button"
                    role="tab">
                    {{ $topPermission->label ?? $topPermission->name }}
                </button>
            </li>
        @endforeach
    </ul>


   <div class="tab-content" id="permissionTabsContent">
        @foreach($permissions->whereNull('parent_id') as $index => $topPermission)
            <div
                class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                id="permission-{{ $topPermission->id }}"
                role="tabpanel"
                aria-labelledby="tab-{{ $topPermission->id }}">

                @if($topPermission->children->count())
                    <div class="permissions-root">
                        {{-- start rendering one level below: render topPermission's children as level 0 --}}
                        @foreach($topPermission->children as $child)
                            @include('admin.permissions.partials.permission-item', [
                                'permission' => $child,
                                'level' => 0
                            ])
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-secondary small">
                        هیچ زیرمجموعه‌ای وجود ندارد.
                    </div>
                @endif
            </div>
        @endforeach
    </div>

</div>
<script>
    document.querySelectorAll('#permissionTabs .nav-link').forEach(tab => {
        let timer = null;

        tab.addEventListener('click', function(e) {
            const editUrl = this.dataset.editUrl;

            if (timer) {
                // Double click detected
                clearTimeout(timer);
                timer = null;
                window.location.href = editUrl;
            } else {
                // Single click: wait to see if double-click occurs
                timer = setTimeout(() => {
                    timer = null;
                    // Let Bootstrap handle the tab switch
                }, 250); // 250ms threshold
            }
        });
    });
</script>
@endcomponent
