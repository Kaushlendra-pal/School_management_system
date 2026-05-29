<!DOCTYPE html>
<html>
<head>

    <title>Expense Report</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #000;
        }

        th, td{
            padding:8px;
            font-size:12px;
        }

        th{
            background:#f2f2f2;
        }

    </style>

</head>

<body>

<h2>Expense Report</h2>

<table>

    <thead>

        <tr>

            <th>ID</th>
            <th>Payee Name</th>
            <th>Date</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Description</th>
            <th>Category</th>
            <th>Votehead</th>
            <th>Total</th>
            <th>Payment</th>

        </tr>

    </thead>

    <tbody>

        @foreach($expenses as $expense)

        <tr>

            <td>{{ $expense->id }}</td>
            <td>{{ $expense->payee_name }}</td>
            <td>{{ $expense->expense_date }}</td>
            <td>{{ $expense->payee_phone }}</td>
            <td>{{ $expense->payee_email }}</td>
            <td>{{ $expense->description }}</td>
            <td>{{ $expense->category }}</td>
            <td>{{ $expense->votehead }}</td>
            <td>{{ $expense->total_amount }}</td>
            <td>{{ $expense->payment_mode }}</td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>