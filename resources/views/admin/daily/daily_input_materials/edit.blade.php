@component('admin.layouts.content')

<div class="container">
    <h2 class="mb-4">ویرایش مواد و مصالح ورودی</h2>

    <form action="{{ route('daily-input-materials.update', $dailyInputMaterial) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>تامین کننده</label>
            <select name="supplier_id" class="form-control" required>
                <option value="">انتخاب کنید</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @if($dailyInputMaterial->supplier_id == $supplier->id) selected @endif>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>گزارش روزانه</label>
            <select name="daily_report_id" class="form-control" required>
                <option value="">انتخاب کنید</option>
                @foreach($dailyReports as $report)
                    <option value="{{ $report->id }}" @if($dailyInputMaterial->daily_report_id == $report->id) selected @endif>{{ $report->id }}</option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        @php
            $fields = [
                'unit', 'service_1', 'nakhl_taqi_1', 'shirino_1', 'total_1',
                'compressor_tanker', 'service_2', 'quantity', 'nakhl_taqi_2', 'shirino_2', 'total_2'
            ];
        @endphp

        @foreach($fields as $field)
            <div class="mb-3">
                <label>{{ $field }}</label>
                <input type="text" name="{{ $field }}" class="form-control" value="{{ old($field, $dailyInputMaterial->$field) }}">
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">بروزرسانی</button>
    </form>
</div>
@endcomponent
