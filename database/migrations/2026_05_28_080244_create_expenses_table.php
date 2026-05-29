<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {

            $table->id();

            $table->string('payee_name');

            $table->date('expense_date');

            $table->string('payee_phone')->nullable();

            $table->string('payee_email')->nullable();

            $table->string('description');

            $table->string('category')->nullable();

            $table->string('votehead')->nullable();

            $table->decimal('total_amount', 10, 2);

            $table->string('payment_mode')->nullable();

            $table->text('amount_words')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};