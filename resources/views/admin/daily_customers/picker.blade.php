<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>انتخاب مشتری</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function selectCustomer(id, name) {
            // Send selected data back to parent window
            window.opener.document.getElementById("customer_id_0").value = id;
            window.opener.document.getElementById("customer_name_display_0").value = name;

            window.close(); // close popup
        }
    </script>
</head>
<body class="container mt-4">
    <h4>انتخاب مشتری</h4>

    <!-- Search -->
    <form method="GET" class="mb-3">
        <input type="text" name="q" class="form-control" placeholder="جستجو..." 
            value="{{ request('q') }}" 
            onkeydown="if(event.key==='Enter'){this.form.submit();}">
    </form>

    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>کد تفضیلی</th>
                <th>نام شرکت</th>
                <th>نام مشتری</th>
                <th>انتخاب</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->company_name }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary"
                                onclick="selectCustomer('{{ $customer->id }}', '{{ $customer->name }}')">
                            انتخاب
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $customers->links() }} <!-- pagination -->
</body>
</html>
