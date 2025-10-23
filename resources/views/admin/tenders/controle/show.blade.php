@component('admin.layouts.content')

<div class="container py-4" dir="rtl">

    <h4 class="mb-4"> مناقصه : {{ $tender->title }}</h4>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-semibold">کنترل مناقصه</h5>

                    @php
                        $statusLabels = [
                            'approved' => 'تایید جهت براورد',
                            'participated' => 'اسناد ارسال شده',
                            'won' => 'برنده شده',
                            'lost' => 'برنده نشده',
                        ]; 

                        $statusColors = [
                            'approved' => 'secondary',
                            'participated' => 'info',
                            'won' => 'success',
                            'lost' => 'danger',
                        ];

                        $statusText = $statusLabels[$tender->status] ?? 'نامشخص';
                        $statusColor = $statusColors[$tender->status] ?? 'dark';
                    @endphp

                    <span class="badge bg-{{ $statusColor }} px-3 py-2 rounded-pill small">
                        {{ $statusText }}
                    </span>
                </div>

                <a href="{{ route('tenders.index', ['status' => $tender->status]) }}" 
                class="btn btn-outline-secondary rounded-pill px-4">
                    بازگشت به لیست مناقصات
                </a>
            </div>

            @can('tenders.controle')
                <form action="{{ $controle && $controle->exists 
                                ? route('tender_controles.update', $controle->id) 
                                : route('tender_controles.store') }}" 
                      method="POST" novalidate>
                    @csrf
                    @if($controle && $controle->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="tender_id" value="{{ $tender->id }}">

                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>وضعیت</th>
                                <th> آیا اسناد ارسال شد؟ </th>
                                <th>توضیح</th>
                                <th> آیا برنده شدیم ؟ </th>
                                <th>توضیح  </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="status" class="form-select form-select-sm">
                                        @php
                                            $statuses = ['دریافت اسناد', 'در دست برسی'];
                                        @endphp
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" 
                                                @selected(old('status', $controle?->status) == $status)>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </td>
                                {{-- Documents sent --}}
                                <td>
                                    <div class="d-flex justify-content-center gap-3">
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="documents_sent" value="1"
                                                @checked(old('documents_sent', $controle?->documents_sent) === 1)>
                                            <span class="text-success fs-4">✔</span>
                                        </label>
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="documents_sent" value="0"
                                                @checked(old('documents_sent', $controle?->documents_sent ?? 0) === 0)>
                                            <span class="text-danger fs-4">✖</span>
                                        </label>
                                    </div>
                                    @error('documents_sent')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </td>

                                {{-- Documents explanation --}}
                                <td>
                                    <textarea name="documents_explanation" rows="2" class="form-control rounded-3"
                                        placeholder="توضیح ارسال اسناد">{{ old('documents_explanation', $controle?->documents_explanation) }}</textarea>
                                </td>

                                {{-- Won --}}
                                <td>
                                    <div class="d-flex justify-content-center gap-3">
                                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                                <input type="radio" name="won" value="1"
                                                    @checked(old('won', $controle?->won) === 1)>
                                                <span class="text-success fs-4">✔</span>
                                            </label>
                                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                                <input type="radio" name="won" value="0"
                                                    @checked(old('won', $controle?->won) === 0)>
                                                <span class="text-danger fs-4">✖</span>
                                            </label>
                                    </div>
                                    @error('won')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </td>

                                {{-- Won explanation --}}
                                <td>
                                    <textarea name="won_explanation" rows="2" class="form-control rounded-3"
                                        placeholder="توضیح برنده شدن">{{ old('won_explanation', $controle?->won_explanation) }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-outline-secondary rounded-pill px-4">
                            انصراف
                        </a>
                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            {{ $controle && $controle->exists ? 'بروزرسانی' : 'ثبت' }}
                        </button>
                    </div>
                </form>
            @endcan

        </div>
    </div>

</div>
@endcomponent
