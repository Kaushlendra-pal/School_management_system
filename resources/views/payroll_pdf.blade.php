<!DOCTYPE html>
<html>

<head>

    <title>Payroll Report</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        h1{
            text-align:center;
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

<h1>Payroll Report</h1>


<!-- SUMMARY -->

<table>

    <tr>
        <th>Total Salary</th>
        <td>{{ $totalSalary }}</td>
    </tr>

    <tr>
        <th>Total Bonus</th>
        <td>{{ $totalBonus }}</td>
    </tr>

    <tr>
        <th>Total Deduction</th>
        <td>{{ $totalDeduction }}</td>
    </tr>

    <tr>
        <th>Total Net Salary</th>
        <td>{{ $totalNetSalary }}</td>
    </tr>

</table>



<!-- PAYROLL TABLE -->

<table>

    <thead>

        <tr>

            <th>ID</th>
            <th>Employee Name</th>
            <th>Salary</th>
            <th>Bonus</th>
            <th>Deduction</th>
            <th>Net Salary</th>

        </tr>

    </thead>

    <tbody>

        @foreach($payrolls as $payroll)

        <tr>

            <td>{{ $payroll->id }}</td>
            <td>{{ $payroll->employee_name }}</td>
            <td>{{ $payroll->salary }}</td>
            <td>{{ $payroll->bonus }}</td>
            <td>{{ $payroll->deduction }}</td>
            <td>{{ $payroll->net_salary }}</td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>