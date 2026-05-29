<?php

namespace App\Exports;

use App\Models\Income;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IncomeExport implements FromCollection, WithHeadings
{

    // TABLE COLUMN HEADINGS
    public function headings(): array
    {
        return [

            'ID',
            'Student Name',
            'Amount',
            'Payment Date',
            'Payment Method',
            'Mpesa Ref',
            'Notes',
            'Created At'

        ];
    }


    // TABLE DATA
    public function collection()
    {

        return Income::select(

            'id',
            'student_name',
            'amount',
            'payment_date',
            'payment_method',
            'mpesa_ref',
            'notes',
            'created_at'

        )->get();

    }

}