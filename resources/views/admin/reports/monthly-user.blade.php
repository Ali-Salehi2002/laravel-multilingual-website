@component('admin.layouts.content', ['title' => 'گزارش خرید کاربران'])
<div class="container my-4" dir="rtl">

    {{-- Month selector --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">ماه</label>
                    <input type="number" name="month" value="{{ $month }}" class="form-control" min="1" max="12">
                </div>
                <div class="col-md-3">
                    <label class="form-label">سال</label>
                    <input type="number" name="year" value="{{ $year }}" class="form-control" min="1400" max="1500">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary mt-2">نمایش</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Grid Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>کاربر</th>
                        @for($d=1; $d<=$daysInMonth; $d++)
                            <th>{{ $d }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="text-start">{{ $user->name }}</td>
                            @for($d=1; $d<=$daysInMonth; $d++)
                                @php
                                    $dateKey = $user->id . '-' . \Carbon\Carbon::create($year, $month, $d)->format('Y-m-d');
                                    $bought = isset($sales[$dateKey]);
                                @endphp
                                <td style="background-color: {{ $bought ? '#4caf50' : '#f44336' }}; color:white;">
                                    {{ $bought ? '✔' : '✖' }}
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endcomponent
