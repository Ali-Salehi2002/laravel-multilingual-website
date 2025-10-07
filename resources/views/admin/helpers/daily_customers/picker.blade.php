<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>انتخاب مشتری</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: Vazir, sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        /* Reduce spacing inside card */
        .card-body {
            padding: 0.75rem 1rem;
        }

        .card-header {
            padding: .75rem;
        }

        .table {
            margin-bottom: 0;
        }

        .table th,
        .table td {
            white-space: nowrap;
            padding: .4rem .5rem;
            vertical-align: middle;
            font-size: .9rem;
        }

        /* Compact search box */
        #customerSearch {
            padding: .4rem .6rem;
            font-size: .9rem;
        }

        /* Pagination styling */
        .card-footer {
            padding: .5rem 1rem;
        }

        .card-footer .btn {
            font-size: .85rem;
            padding: .3rem .7rem;
        }

        /* MOBILE VIEW — tighten everything */
        @media (max-width: 576px) {
            body {
                background-color: #fff;
            }

            .card {
                box-shadow: none;
                border-radius: 0;
            }

            .card-header h5 {
                font-size: 1rem;
            }

            .table th,
            .table td {
                font-size: .8rem;
                padding: .25rem .35rem;
            }

            .card-body {
                padding: .5rem;
            }

            .card-footer {
                padding: .4rem;
                gap: .25rem;
            }

            .card-footer .btn {
                font-size: .8rem;
                padding: .25rem .6rem;
            }

            input#customerSearch {
                font-size: .85rem;
                padding: .35rem .5rem;
            }
        }
    </style>

    <script>
        function selectCustomer(id, companyName) {
            if (window.opener && typeof window.opener.setCustomer === 'function') {
                window.opener.setCustomer(id, companyName);
                window.close();
            }
        }
    </script>
</head>
<body class="container my-4">

    <div class="card mx-auto" style="max-width: 800px;">
        <div class="card-header bg-white text-center">
            <h5 class="mb-0 fw-bold">انتخاب مشتری</h5>
        </div>

        <div class="card-body">
            <!-- Search box -->
            <input type="text" id="customerSearch" class="form-control mb-2 text-center" placeholder="جستجو مشتری...">

            <!-- Customers table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 60px;">کد</th>
                            <th>نام شرکت</th>
                            <th>نام مسئول</th>
                            <th style="width: 80px;">انتخاب</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable" class="text-center">
                        @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->company_name }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="selectCustomer('{{ $customer->id }}', '{{ addslashes($customer->company_name) }}')">
                                        انتخاب
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white border-0 d-flex flex-column align-items-center gap-1">
            <div>
                <a href="{{ $customers->previousPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary {{ $customers->onFirstPage() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-right"></i> قبلی
                </a>
                <a href="{{ $customers->nextPageUrl() ?? '#' }}" 
                   class="btn btn-sm btn-outline-primary {{ !$customers->hasMorePages() ? 'disabled' : '' }}">
                    بعدی <i class="bi bi-chevron-left"></i>
                </a>
            </div>
            <div class="text-muted small">
                صفحه {{ $customers->currentPage() }} از {{ $customers->lastPage() }}
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById("customerSearch");
        const tableBody = document.getElementById("customerTable");

        searchInput.addEventListener("keyup", function() {
            const q = this.value.trim();
            fetch("{{ route('customer.picker.search') }}?q=" + encodeURIComponent(q))
                .then(res => res.json())
                .then(data => {
                    tableBody.innerHTML = "";
                    if (data.length === 0) {
                        tableBody.innerHTML = "<tr><td colspan='4' class='text-center text-muted'>یافت نشد</td></tr>";
                        return;
                    }
                    data.forEach(customer => {
                        const row = `
                            <tr>
                                <td>${customer.id}</td>
                                <td>${customer.company_name ?? ''}</td>
                                <td>${customer.name ?? ''}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="selectCustomer('${customer.id}', '${(customer.company_name ?? '').replace(/'/g, "\\'")}')">
                                        انتخاب
                                    </button>
                                </td>
                            </tr>`;
                        tableBody.insertAdjacentHTML("beforeend", row);
                    });
                })
                .catch(() => {
                    tableBody.innerHTML = "<tr><td colspan='4' class='text-center text-danger'>خطا در جستجو</td></tr>";
                });
        });
    </script>

</body>
</html>
