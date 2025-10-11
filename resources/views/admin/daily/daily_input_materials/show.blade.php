@component('admin.layouts.content', ['title' => 'جزئیات مواد و مصالح ورودی'])

<div class="row" dir="rtl">
    <div class="col-12">
        <div class="modern-card">
            <!-- Header -->
            <div class="modern-card__header">
                <div class="d-flex flex-column align-items-center gap-3">
                    <h3 class="modern-card__title">جزئیات گزارش روزانه</h3>
                    <p class="text-muted small mb-0">
                        نمایش جزئیات مواد و مصالح ورودی و کارکرد کمپرسور و تانکر
                    </p>
                </div>
            </div>

            <!-- Materials Table -->
            <div class="modern-table-section mt-4">
                <h4 class="modern-table__title">مواد و مصالح ورودی</h4>
                <div class="modern-table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>تأمین‌کننده</th>
                                <th>واحد</th>
                                <th>سرویس</th>
                                <th>نخل تقی</th>
                                <th>شیرینو</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materials as $index => $material)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $material->supplier->name ?? '-' }}</td>
                                    <td>{{ $material->unit }}</td>
                                    <td>{{ $material->service_1 }}</td>
                                    <td>{{ $material->nakhl_taqi_1 }}</td>
                                    <td>{{ $material->shirino_1 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted py-4 text-center">
                                        هیچ ماده ورودی ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Compressor Table -->
            <div class="modern-table-section mt-5">
                <h4 class="modern-table__title">کارکرد کمپرسور و تانکر</h4>
                <div class="modern-table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>کمپرسور و تانکر</th>
                                <th>سرویس </th>
                                <th>مقدار</th>
                                <th>نخل تقی</th>
                                <th>شیرینو</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compressors as $index => $comp)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $comp->compressor_tanker }}</td>
                                    <td>{{ $comp->service_2 }}</td>
                                    <td>{{ $comp->quantity }}</td>
                                    <td>{{ $comp->nakhl_taqi_2 }}</td>
                                    <td>{{ $comp->shirino_2 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted py-4 text-center">
                                        هیچ داده‌ای برای کمپرسور و تانکر ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="modern-pagination mt-4">
                <div class="modern-pagination__nav">
                    <a href="{{ route('daily-input-materials.index') }}" class="btn btn-secondary btn-modern">
                        بازگشت
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>

@endcomponent
