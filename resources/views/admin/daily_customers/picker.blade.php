<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>انتخاب مشتری</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        // Called when user clicks "انتخاب"
        function selectCustomer(id, companyName) {
            // Pass both id and company name back to parent
            if (window.opener && typeof window.opener.setCustomer === 'function') {
                window.opener.setCustomer(id, companyName);
                window.close();
            }
        }
    </script>
</head>
<body class="container mt-4">

    <h4 class="mb-3">انتخاب مشتری</h4>

    <!-- Search box -->
    <input type="text" id="customerSearch" class="form-control mb-3" placeholder="جستجو مشتری...">

    <!-- Customers table -->
    <table class="table table-hover table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th>کد</th>
                <th>نام شرکت</th>
                <th>نام مسئول</th>
                <th>انتخاب</th>
            </tr>
        </thead>
        <tbody id="customerTable">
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
