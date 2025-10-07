@component('admin.layouts.content', ['title' => 'جزئیات مواد و مصالح ورودی'])
<div class="container" dir="rtl">

    <h2 class="mb-4">جزئیات گزارش روزانه</h2>

    {{-- مواد و مصالح ورودی --}}
    <h4 class="mt-4">مواد و مصالح ورودی</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ردیف</th>
                <th>تامین‌کننده</th>
                <th>واحد</th>
                <th>سرویس</th>
                <th>نخل تقی</th>
                <th>شیرینو</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $index => $material)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $material->supplier->name ?? '-' }}</td>
                    <td>{{ $material->unit }}</td>
                    <td>{{ $material->service_1 }}</td>
                    <td>{{ $material->nakhl_taqi_1 }}</td>
                    <td>{{ $material->shirino_1 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- کارکرد کمپرسور و تانکر --}}
    <h4 class="mt-4">کارکرد کمپرسور و تانکر</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ردیف</th>
                <th>کمپرسور و تانکر</th>
                <th>سرویس ۲</th>
                <th>مقدار</th>
                <th>نخل تقی</th>
                <th>شیرینو</th>
            </tr>
        </thead>
        <tbody>
            @foreach($compressors as $index => $comp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $comp->compressor_tanker }}</td>
                    <td>{{ $comp->service_2 }}</td>
                    <td>{{ $comp->quantity }}</td>
                    <td>{{ $comp->nakhl_taqi_2 }}</td>
                    <td>{{ $comp->shirino_2 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endcomponent
