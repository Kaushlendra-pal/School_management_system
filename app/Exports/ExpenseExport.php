<?php

namespace App\Exports;

use App\Models\Expense;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExpenseExport implements FromCollection, WithHeadings
{

    // TABLE HEADINGS
    public function headings(): array
    {
        return [

            'ID',
            'Payee Name',
            'Expense Date',
            'Phone',
            'Email',
            'Description',
            'Category',
            'Votehead',
            'Total Amount',
            'Payment Mode',
            'Amount Words',
            'Created At'

        ];
    }


    // TABLE DATA
    public function collection()
    {

        return Expense::select(

            'id',
            'payee_name',
            'expense_date',
            'payee_phone',
            'payee_email',
            'description',
            'category',
            'votehead',
            'total_amount',
            'payment_mode',
            'amount_words',
            'created_at'

        )->get();

    }

}