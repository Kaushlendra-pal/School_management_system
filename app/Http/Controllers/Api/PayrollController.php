<?php
namespace App\Http\Controllers\Api;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Exports\PayrollExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payroll;

class PayrollController extends Controller
{



// TOTAL PAYROLL
public function totalPayroll()
{

    $total = Payroll::sum('net_salary');

    return response()->json([

        'status' => true,

        'total' => $total

    ]);

}
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'employee_name' => 'required',
            'salary' => 'required|numeric',
        ]);

        // 2. Calculate net salary
        $salary = $request->salary;
        $bonus = $request->bonus ?? 0;
        $deduction = $request->deduction ?? 0;

        $net_salary = $salary + $bonus - $deduction;

        // 3. Save in database
        $payroll = Payroll::create([
            'employee_name' => $request->employee_name,
            'salary' => $salary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'net_salary' => $net_salary,
        ]);

        // 4. Return response
        return response()->json([
            'message' => 'Payroll saved successfully',
            'data' => $payroll
        ]);
    }


public function downloadPDF()
{

    $payrolls = Payroll::all();


    // SUMMARY
    $totalSalary = Payroll::sum('salary');

    $totalBonus = Payroll::sum('bonus');

    $totalDeduction = Payroll::sum('deduction');

    $totalNetSalary = Payroll::sum('net_salary');


    $pdf = Pdf::loadView(

        'payroll_pdf',

        compact(

            'payrolls',
            'totalSalary',
            'totalBonus',
            'totalDeduction',
            'totalNetSalary'

        )

    );

    return $pdf->download(
        'payroll-report.pdf'
    );

}



public function downloadExcel()
{

    return Excel::download(

        new PayrollExport,

        'payroll-report.xlsx'

    );

}



}