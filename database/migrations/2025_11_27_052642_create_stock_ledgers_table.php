<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockLedgersTable extends Migration {
    public function up() {
        Schema::create('stock_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('part_id');
            $table->unsignedBigInteger('store_id')->default(1);
            $table->enum('source_type', ['purchase','sale','transfer','adjustment'])->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->decimal('qty_in', 14, 3)->default(0);
            $table->decimal('qty_out', 14, 3)->default(0);
            $table->decimal('closing_stock', 14, 3)->default(0);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('stock_ledgers');
    }
}
