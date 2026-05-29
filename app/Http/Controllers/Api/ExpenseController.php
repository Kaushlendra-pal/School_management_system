<?php

namespace App\Http\Controllers\Api;

use App\Exports\ExpenseExport;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseController extends Controller
{



// TOTAL EXPENSE
public function totalExpense()
{

    $total = Expense::sum('total_amount');

    return response()->json([

        'status' => true,

        'total' => $total

    ]);

}
    // ADD EXPENSE

    public function store(Request $request)
    {

        $expense = Expense::create([

            'payee_name'    => $request->payee_name,
            'expense_date'  => $request->expense_date,
            'payee_phone'   => $request->payee_phone,
            'payee_email'   => $request->payee_email,
            'description'   => $request->description,
            'category'      => $request->category,
            'votehead'      => $request->votehead,
            'total_amount'  => $request->total_amount,
            'payment_mode'  => $request->payment_mode,
            'amount_words'  => $request->amount_words,

        ]);

        return response()->json([

            'status' => true,
            'message' => 'Expense Added Successfully',
            'data' => $expense

        ]);

    }


    // SHOW ALL EXPENSE

    public function index()
    {

        $expenses = Expense::latest()->get();

        return response()->json([

            'status' => true,
            'data' => $expenses

        ]);

    }


public function downloadPDF()
{

    $expenses = Expense::all();

    $pdf = Pdf::loadView(
        'expense_pdf',
        compact('expenses')
    );

    return $pdf->download(
        'expense-report.pdf'
    );

}



public function downloadExcel()
{

    return Excel::download(
        new ExpenseExport,
        'expense-report.xlsx'
    );

}

}