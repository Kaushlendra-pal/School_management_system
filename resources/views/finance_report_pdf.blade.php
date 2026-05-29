<!DOCTYPE html>
<html>

<head>

    <title>Finance Report</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        h1{
            text-align:center;
        }

        h2{
            margin-top:30px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:10px;
            margin-bottom:30px;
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

<h1>Finance Report</h1>


<!-- FINANCE SUMMARY -->

<h2>Finance Summary</h2>

<table>

    <tr>
        <th>Total Income</th>
        <td>{{ $totalIncome }}</td>
    </tr>

    <tr>
        <th>Total Expense</th>
        <td>{{ $totalExpense }}</td>
    </tr>

    <tr>
        <th>Net Profit</th>
        <td>{{ $netProfit }}</td>
    </tr>

</table>



<!-- INCOME REPORT -->

<h2>Income Report</h2>

<table>

    <thead>

        <tr>

            <th>ID</th>
            <th>Student Name</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Payment Method</th>
            <th>Mpesa Ref</th>

        </tr>

    </thead>

    <tbody>

        @foreach($income as $row)

        <tr>

            <td>{{ $row->id }}</td>
            <td>{{ $row->student_name }}</td>
            <td>{{ $row->amount }}</td>
            <td>{{ $row->payment_date }}</td>
            <td>{{ $row->payment_method }}</td>
            <td>{{ $row->mpesa_ref }}</td>

        </tr>

        @endforeach

    </tbody>

</table>



<!-- EXPENSE REPORT -->

<h2>Expense Report</h2>

<table>

    <thead>

        <tr>

            <th>ID</th>
            <th>Payee Name</th>
            <th>Date</th>
            <th>Category</th>
            <th>Votehead</th>
            <th>Total Amount</th>
            <th>Payment Mode</th>

        </tr>

    </thead>

    <tbody>

        @foreach($expenses as $expense)

        <tr>

            <td>{{ $expense->id }}</td>
            <td>{{ $expense->payee_name }}</td>
            <td>{{ $expense->expense_date }}</td>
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