<?php

namespace App\Exports;

use App\Models\Income;
use App\Models\Expense;

use Maatwebsite\Excel\Concerns\FromArray;

class FinanceReportExport implements FromArray
{

    public function array(): array
    {

        $data = [];


        // TOTALS
        $totalIncome = Income::sum('amount');

        $totalExpense = Expense::sum('total_amount');

        $netProfit = $totalIncome - $totalExpense;



        // =========================
        // FINANCE SUMMARY
        // =========================

        $data[] = ['FINANCE SUMMARY'];

        $data[] = ['Total Income', $totalIncome];

        $data[] = ['Total Expense', $totalExpense];

        $data[] = ['Net Profit', $netProfit];

        $data[] = [];



        // =========================
        // INCOME REPORT
        // =========================

        $data[] = ['INCOME REPORT'];

        $data[] = [

            'ID',
            'Student Name',
            'Amount',
            'Payment Date',
            'Payment Method',
            'Mpesa Ref'

        ];


        foreach (Income::all() as $income)
        {

            $data[] = [

                $income->id,
                $income->student_name,
                $income->amount,
                $income->payment_date,
                $income->payment_method,
                $income->mpesa_ref

            ];

        }



        // EMPTY ROW
        $data[] = [];



        // =========================
        // EXPENSE REPORT
        // =========================

        $data[] = ['EXPENSE REPORT'];

        $data[] = [

            'ID',
            'Payee Name',
            'Expense Date',
            'Category',
            'Votehead',
            'Total Amount',
            'Payment Mode'

        ];


        foreach (Expense::all() as $expense)
        {

            $data[] = [

                $expense->id,
                $expense->payee_name,
                $expense->expense_date,
                $expense->category,
                $expense->votehead,
                $expense->total_amount,
                $expense->payment_mode

            ];

        }

        return $data;

    }

}