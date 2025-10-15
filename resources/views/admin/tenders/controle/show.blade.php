@component('admin.layouts.content')
@php
use Morilog\Jalali\Jalalian;
@endphp

<div class="container py-4" dir="rtl">

    <h4 class="mb-4">کنترل مناقصه: {{ $tender->title }}</h4>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-semibold">وضعیت کنترل</h5>
                    @if($controle && $controle->exists)
                        <small class="text-muted">
                            آخرین بروزرسانی:
                            {{ $controle->updated_at ? Jalalian::fromDateTime($controle->updated_at)->format('Y/m/d H:i') : '-' }}
                        </small>
                    @else
                        <small class="text-muted">هنوز کنترلی ثبت نشده است.</small>
                    @endif
                </div>

                <div>
                    <a href="{{ route('tenders.show', $tender->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        بازگشت به مناقصه
                    </a>
                </div>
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
                                <th>ارسال اسناد</th>
                                <th>توضیح ارسال اسناد</th>
                                <th>برنده شدن</th>
                                <th>توضیح برنده شدن</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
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
                                                @checked(old('documents_sent', $controle?->documents_sent) === 0)>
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
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="won" value="" 
                                                @checked(old('won', $controle?->won) === null)>
                                            <span class="text-secondary fs-4">─</span>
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
