<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>انتخاب مشتری</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        function selectCustomer(id, companyName) {
            // Send both id and company_name back
            window.opener.setCustomer(id, companyName);
            window.close();
        }
    </script>
</head>
<body class="container mt-4">

    <h4 class="mb-3">انتخاب مشتری</h4>

    <!-- Search box -->
    <input type="text" id="customerSearch" class="form-control mb-3" placeholder="جستجو...">

    <!-- Customers table -->
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>کد تفضیلی</th>
                <th>مشتری</th>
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
                            onclick="selectCustomer('{{ $customer->id }}', '{{ $customer->company_name }}')">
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
            let q = this.value;

            fetch("{{ route('customer.picker.search') }}?q=" + encodeURIComponent(q))
                .then(res => res.json())
                .then(data => {
                    tableBody.innerHTML = "";

                    if (data.length === 0) {
                        tableBody.innerHTML = "<tr><td colspan='4' class='text-center'>یافت نشد</td></tr>";
                        return;
                    }

                    data.forEach(customer => {
                        let row = `
                            <tr>
                                <td>${customer.id}</td>
                                <td>${customer.company_name ?? ''}</td>
                                <td>${customer.name}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                            onclick="selectCustomer('${customer.id}', '${customer.name}')">
                                        انتخاب
                                    </button>
                                </td>
                            </tr>`;
                        tableBody.insertAdjacentHTML("beforeend", row);
                    });
                });
        });
    </script>

</body>
</html>
