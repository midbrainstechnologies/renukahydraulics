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
        Schema::create('store_stocks', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('store_id');
    $table->unsignedBigInteger('item_id');
    $table->decimal('quantity', 12, 2)->default(0);
    $table->timestamps();

    $table->unique(['store_id', 'item_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_stocks');
    }
};
