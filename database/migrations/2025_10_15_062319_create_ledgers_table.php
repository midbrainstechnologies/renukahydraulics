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
    Schema::create('ledgers', function (Blueprint $table) {
        $table->id();
        $table->string('category')->nullable(); // customer, vendor, engineer, etc.
        $table->string('name');
        $table->string('alias')->nullable();
        $table->string('group_name')->nullable(); // Sundry Creditors, etc.
        $table->text('address')->nullable();
        $table->string('state')->nullable();
        $table->string('city')->nullable();
        $table->string('pincode')->nullable();
        $table->string('mobile_no')->nullable();
        $table->string('pan_it_no')->nullable();
        $table->string('gstin_uin')->nullable();
        $table->decimal('opening_balance', 15, 2)->default(0);
        $table->enum('balance_type', ['debit', 'credit'])->default('debit');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledgers');
    }
};
