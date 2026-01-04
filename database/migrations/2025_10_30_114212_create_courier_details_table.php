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
        Schema::create('courier_details', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('name');
            $table->string('contact_number');
            $table->string('courier_type');
            $table->string('track_no');
            $table->string('item');
            $table->string('courier_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courier_details');
    }
};