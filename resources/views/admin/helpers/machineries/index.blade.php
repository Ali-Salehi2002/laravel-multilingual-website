@component('admin.layouts.content', ['title' => 'مدیریت داده‌های کمکی'])
<div class="container py-4" dir="rtl">
    <h4 class="mb-4">ماشین آلات و تجهیزات</h4>

    @can('initial-information.machinery-and-equipment.create')
        <a href="{{ route('machineries.create') }}" class="btn btn-primary mb-3">افزودن وسیله جدید</a>
    @endcan

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('machineries.index') }}" class="mb-4" dir="rtl">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="flex-grow-1 position-relative">
                        <input 
                            type="text" 
                            name="search" 
                            class="form-control ps-5 text-end rounded-pill shadow-sm"
                            placeholder="🔍 جستجو بر اساس نام یا پلاک..."
                            value="{{ request('search') }}"
                            style="border: 1px solid #dee2e6;"
                        >
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>

                    <button class="btn btn-primary rounded-pill px-4">جستجو</button>

                    @if(request('search'))
                        <a href="{{ route('machineries.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            پاک کردن
                        </a>
                    @endif
                </div>
            </form>


            <table class="table table-bordered text-end">
                <thead class="table-light">
                    <tr>
                        <th>شناسه</th>
                        <th>نام</th>
                        <th>وضعیت</th>
                        <th>پلاک</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($machineries as $machinery)
                        <tr>
                            <td>{{ $machinery->id }}</td>
                            <td>{{ $machinery->name }}</td>
                            <td>
                                @if($machinery->active)
                                    <span class="badge bg-success">فعال</span>
                                @else
                                    <span class="badge bg-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td>{{ $machinery->plate }}</td>
                            <td>
                                @can('initial-information.machinery-and-equipment.edit')
                                    <a href="{{ route('machineries.edit', $machinery->id) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                @endcan

                                @can('initial-information.machinery-and-equipment.delete')
                                    <form action="{{ route('machineries.destroy', $machinery->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                                    </form>
                                @endcan

                                {{-- Additional Info create/edit --}}
                                @can('initial-information.machinery-and-equipment.edit')
                                    <a href="{{ route('additional-info.form', $machinery->id) }}" 
                                    class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i data-feather="{{ $machinery->additionalInfo ? 'edit' : 'plus' }}"></i>
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">هیچ وسیله‌ای وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="modern-pagination d-flex justify-content-between align-items-center mt-3">
                <div class="modern-pagination__nav">
                    <a 
                        href="{{ $machineries->previousPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ $machineries->onFirstPage() ? 'disabled' : '' }}"
                    >
                        قبلی
                    </a>

                    <a 
                        href="{{ $machineries->nextPageUrl() ?? '#' }}" 
                        class="btn btn-sm btn-outline-primary {{ !$machineries->hasMorePages() ? 'disabled' : '' }}"
                    >
                        بعدی
                    </a>
                </div>

                <div class="modern-pagination__info text-muted small">
                    صفحه {{ $machineries->currentPage() }} از {{ $machineries->lastPage() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
