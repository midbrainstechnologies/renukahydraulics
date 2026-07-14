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
        Schema::create('payment_vouchers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ledger_id')->constrained('ledgers')->onDelete('cascade');
    $table->string('voucher_no')->unique();
    $table->date('date');
    $table->string('contact_no')->nullable();
    $table->decimal('amount', 15, 2);
    $table->string('payment_mode')->default('Cash'); // Cash/Bank
    $table->text('narration')->nullable();
    $table->decimal('closing_balance', 15, 2)->default(0);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
