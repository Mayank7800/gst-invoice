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
        Schema::create('expencesses', function (Blueprint $table) {
            $table->id();
            $table->date('naration_date');
            $table->string('naration');
            $table->string('amt_type');
            $table->decimal('credit_amt',15, 2);
            $table->decimal('debit_amt',15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expencesses');
    }
};
