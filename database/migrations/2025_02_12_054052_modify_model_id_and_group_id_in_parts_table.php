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
        Schema::table('parts', function (Blueprint $table) {
            // Change model_id and group_id to JSON columns
            $table->json('model_id')->nullable()->change();  // For multiple model IDs
            $table->json('group_id')->nullable()->change();  // For multiple group IDs
        });
    }

    public function down()
    {
        Schema::table('parts', function (Blueprint $table) {
            // Rollback the change to model_id and group_id (convert them back to integers if needed)
            $table->integer('model_id')->nullable()->change();
            $table->integer('group_id')->nullable()->change();
        });
    }
};
