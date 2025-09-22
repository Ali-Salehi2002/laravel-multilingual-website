@component('admin.layouts.content')

<div class="row" dir="rtl"> 
    <div class="col-12">

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0 text-center">
                    <div class="d-flex flex-column align-items-center gap-3">
                        
                        <!-- Title -->
                        <h3 class="card-title fw-bold text-dark mb-0">فرصت‌های فروش</h3>

                        <!-- Buttons -->
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('sales.create') }}" 
                            class="btn btn-primary btn-lg px-4 rounded-pill">
                            ایجاد فرصت فروش 
                            </a>
                            <a href="{{ route('sales.index') }}" 
                            class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                            لیست فرصت فروش
                            </a>  
                        </div>
                    </div>
                </div>
            </div>

            <!-- /.card-header -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>ثبت کننده</th>
                                <th>نام شرکت</th>
                                <th>مرحله مذاکره</th>
                                <th>تاریخ اقدام بعدی</th>
                                <th>اقدامات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sales as $sale)
                                <tr>
                                    <td>{{ $sale->user->name ?? 'نامشخص' }}</td>
                                    <td>{{ $sale->company_name }}</td>
                                    <td>{{ $sale->followUps->count() === 0 ? 'مذاکره اولیه' : 'پیگیری ' . $sale->followUps->count() }}</td>
                                    <td>
                                        @if($sale->next_action_date)
                                            {{ \Morilog\Jalali\Jalalian::fromDateTime($sale->next_action_date)->format('Y/m/d') }}
                                        @else
                                            بیگیری
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <!-- Show button stays visible -->
                                        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-primary btn-sm">
                                            نمایش
                                        </a>

                                        <!-- Minimal dropdown with single icon -->
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary btn-sm p-1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i data-feather="edit"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('followups.create', ['sale' => $sale->id]) }}">
                                                        افزودن پیگیری
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('sales.final', $sale->id) }}">
                                                        ثبت نتیجه نهایی
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('sales.edit', $sale->id) }}">
                                                        ویرایش
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


                <div class="card-footer">
                    {{ $sales->withQueryString()->render() }}
                </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@endcomponent
