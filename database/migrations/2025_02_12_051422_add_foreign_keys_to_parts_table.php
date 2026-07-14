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
        // Modify the parts table to add foreign keys
        Schema::table('parts', function (Blueprint $table) {
            // Add foreign key for model_id
            $table->foreign('model_id')->references('id')->on('models')->onDelete('set null');
            
            // Add foreign key for group_id
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('set null');
        });
    }

    public function down()
    {
        // Drop foreign keys in case we need to rollback
        Schema::table('parts', function (Blueprint $table) {
            $table->dropForeign(['model_id']);
            $table->dropForeign(['group_id']);
        });
    }
};
