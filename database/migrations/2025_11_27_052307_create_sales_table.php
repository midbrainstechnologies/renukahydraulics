<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration {
    public function up() {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->unsignedBigInteger('customer_id')->nullable(); // links to ledgers table id (if present)
            $table->unsignedBigInteger('store_id')->default(1);
            $table->date('sale_date');
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->text('narration')->nullable();
            $table->string('reference_no')->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('sales');
    }
}
