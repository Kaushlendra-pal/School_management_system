<?php

namespace App\Exports;

use App\Models\Payroll;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayrollExport implements FromCollection, WithHeadings
{

    // TABLE HEADINGS
    public function headings(): array
    {

        return [

            'ID',
            'Employee Name',
            'Salary',
            'Bonus',
            'Deduction',
            'Net Salary',
            'Created At'

        ];

    }


    // TABLE DATA
    public function collection()
    {

        return Payroll::select(

            'id',
            'employee_name',
            'salary',
            'bonus',
            'deduction',
            'net_salary',
            'created_at'

        )->get();

    }

}