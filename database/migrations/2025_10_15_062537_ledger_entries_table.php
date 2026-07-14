<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('ledger_entries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ledger_id')->constrained('ledgers')->onDelete('cascade');
        $table->date('date');
        $table->string('voucher_type')->nullable(); // Invoice / Payment / Receipt etc.
        $table->string('voucher_no')->nullable();
        $table->string('particular')->nullable(); // Narration
        $table->decimal('debit', 15, 2)->default(0);
        $table->decimal('credit', 15, 2)->default(0);
        $table->decimal('balance', 15, 2)->default(0);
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
