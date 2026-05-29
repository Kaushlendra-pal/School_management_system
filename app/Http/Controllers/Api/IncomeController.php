<?php

namespace App\Http\Controllers\Api;
use App\Exports\IncomeExport;
use App\Http\Controllers\Controller;
use App\Models\Income;
use Barryvdh\DomPDF\Facade\Pdf;;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;    

class IncomeController extends Controller
{


// TOTAL COLLECTION
// public function totalCollection()
// {

//     $total = Income::sum('amount');

//     return response()->json([

//         'status' => true,
//         'total' => $total

//     ]);

// }

    // ADD INCOME
    public function store(Request $request)
    {

        $request->validate([

            'student_name'   => 'required',
            'amount'         => 'required|numeric',
            'payment_date'   => 'required|date',
            'payment_method' => 'required',

        ]);

        $income = Income::create([

            'student_name'   => $request->student_name,
            'amount'         => $request->amount,
            'payment_date'   => $request->payment_date,
            'payment_method' => $request->payment_method,
            'mpesa_ref'      => $request->mpesa_ref,
            'notes'          => $request->notes,

        ]);

        return response()->json([

            'status'  => true,
            'message' => 'Income Added Successfully',
            'data'    => $income

        ]);

    }


    // SHOW ALL INCOME
    public function index()
    {

        $income = Income::latest()->get();
        return response()->json([

            'status' => true,
            'data'   => $income

        ]);

    }



// DOWNLOAD PDF
    public function downloadPDF()
    {

        $income = Income::all();

        $pdf = PDF::loadView('income_pdf', compact('income'));

        return $pdf->download('income-report.pdf');

    }


    // DOWNLOAD EXCEL
    public function downloadExcel()
    {

        return Excel::download(new IncomeExport, 'income-report.xlsx');

    }


}


