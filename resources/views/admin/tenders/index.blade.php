@component('admin.layouts.content', ['title' => 'لیست مناقصات'])

<div class="container-fluid py-4" dir="rtl">

    <!-- Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <h3 class="fw-bold text-primary mb-2 mb-md-0">لیست مناقصات</h3>
            @can('tenders.create')
                <a href="{{ route('tenders.create') }}" 
                   class="btn btn-success rounded-pill px-4">
                    <i class="bi bi-plus-circle"></i> افزودن مناقصه جدید
                </a>
            @endcan
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="alert alert-success rounded-4 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>عنوان</th>
                        <th>کارفرما</th>
                        <th>مبلغ (ریال)</th>
                        <th>مهلت دریافت اسناد</th>
                        <th>مهلت ارسال پاکت های پیشنهاد</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenders as $index => $tender)
                        <tr>
                            <td>{{ $tender->title }}</td>
                            <td>{{ $tender->employer }}</td>
                            <td>{{ number_format($tender->amount) }}</td>
                            <td>
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->document_receive_date)->format('Y/m/d') }}
                            </td>
                            <td>
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($tender->proposal_deadline)->format('Y/m/d') }}
                            </td>
                            <td>
                               <div class="d-flex justify-content-center gap-2">
                                    @can('tenders.view')
                                        <a href="{{ route('tenders.show', $tender->id) }}" 
                                           class="btn btn-sm btn-outline-info rounded-pill" 
                                           title="نمایش جزئیات">
                                            <i data-feather="eye"></i>
                                        </a>
                                    @endcan

                                    @can('tenders.edit')
                                        <a href="{{ route('tenders.edit', $tender->id) }}" 
                                           class="btn btn-sm btn-outline-primary rounded-pill">
                                            <i data-feather="edit"></i>
                                        </a>
                                    @endcan

                                    @can('tenders.delete')
                                        <form action="{{ route('tenders.destroy', $tender->id) }}" 
                                            method="POST" 
                                            onsubmit="return confirm('آیا از حذف این مناقصه مطمئن هستید؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-muted py-4">هیچ مناقصه‌ای ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endcomponent
