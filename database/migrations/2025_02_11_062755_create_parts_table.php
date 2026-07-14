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
        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('number');
            $table->string('size');
            $table->decimal('list_price', 8, 2); // Assuming price is a decimal value
            $table->decimal('net_price', 8, 2);
            $table->decimal('net_weight', 8, 2);
            $table->string('availability');
            $table->boolean('supplied'); // Assuming this is a boolean field
            $table->string('hs_code');
            $table->text('remarks');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parts');
    }
};
