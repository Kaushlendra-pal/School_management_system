<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Payroll;

class DashboardController extends Controller
{

    public function dashboardData()
    {

        // TOTAL COLLECTION
        $totalCollection = Income::sum('amount');


        // TOTAL EXPENSE
        $totalExpense = Expense::sum('total_amount');


        // TOTAL PAYROLL
        $totalPayroll = Payroll::sum('net_salary');


        // NET PROFIT
        $netProfit =

            $totalCollection

            - $totalExpense

            - $totalPayroll;


        return response()->json([

            'status' => true,

            'total_collection' => $totalCollection,

            'total_expense' => $totalExpense,

            'total_payroll' => $totalPayroll,

            'net_profit' => $netProfit

        ]);

    }

}