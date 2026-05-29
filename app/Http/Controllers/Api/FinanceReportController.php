<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Income;
use App\Models\Expense;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Exports\FinanceReportExport;
use Maatwebsite\Excel\Facades\Excel;

class FinanceReportController extends Controller
{

    // PDF DOWNLOAD
    public function downloadPDF()
    {

        $income = Income::all();

        $expenses = Expense::all();


        // TOTALS
        $totalIncome = Income::sum('amount');

        $totalExpense = Expense::sum('total_amount');

        $netProfit = $totalIncome - $totalExpense;


        $pdf = Pdf::loadView(

            'finance_report_pdf',

            compact(

                'income',
                'expenses',
                'totalIncome',
                'totalExpense',
                'netProfit'

            )

        );

        return $pdf->download(
            'finance-report.pdf'
        );

    }



    // EXCEL DOWNLOAD
    public function downloadExcel()
    {

        return Excel::download(

            new FinanceReportExport,

            'finance-report.xlsx'

        );

    }

}