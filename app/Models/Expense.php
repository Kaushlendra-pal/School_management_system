<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{

  protected $table = 'expenses';
    protected $fillable = [

        'payee_name',
        'expense_date',
        'payee_phone',
        'payee_email',
        'description',
        'category',
        'votehead',
        'total_amount',
        'payment_mode',
        'amount_words'

    ];

}