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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 50)->unique();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('consignee')->nullable()->constrained('customers')->onDelete('set null');
            $table->date('invoice_date');
            
            // E-invoice fields
            $table->string('irn', 100)->nullable();
            $table->string('ack_no', 50)->nullable();
            $table->date('ack_date')->nullable();
            
            // Delivery and dispatch details
            $table->string('delivery_note', 100)->nullable();
            $table->string('payment_terms')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->date('reference_date')->nullable();
            $table->string('other_reference', 200)->nullable();
            $table->string('buyer_order_no', 100)->nullable();
            $table->date('buyer_order_date')->nullable();
            $table->string('dispatch_doc_no', 100)->nullable();
            $table->date('delivery_note_date')->nullable();
            $table->string('dispatched_through', 100)->nullable();
            $table->string('destination', 200)->nullable();
            $table->text('terms_of_delivery')->nullable();
            
            // Amount fields
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total_tax_amount', 12, 2);
            $table->decimal('total_invoice_amount', 12, 2);
            
            // Text fields
            $table->text('amount_in_words')->nullable();
            $table->text('tax_amount_words')->nullable();
            $table->text('remarks')->nullable();
            $table->text('declaration')->nullable();
            $table->string('authorized_signatory', 200)->nullable();
            $table->text('footer_note')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};