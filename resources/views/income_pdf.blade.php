<!DOCTYPE html>
<html>
<head>
    <title>Income Report</title>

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
            padding:10px;
            text-align:left;
        }

        th{
            background:#f2f2f2;
        }

    </style>

</head>
<body>

    <h2>Income Report</h2>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Method</th>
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

</body>
</html>