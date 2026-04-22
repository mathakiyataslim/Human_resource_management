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
        Schema::table('users', function (Blueprint $table) {
              // Department column
        $table->unsignedBigInteger('department_id')->nullable();

        // Department foreign key
        $table->foreign('department_id')
              ->references('id')
              ->on('departments');
             

        // Designation column
        $table->unsignedBigInteger('designation_id')->nullable();

        // Designation foreign key
        $table->foreign('designation_id')
              ->references('id')
              ->on('designations');
              
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
        $table->dropForeign(['designation_id']);
        
        
        $table->dropColumn(['department_id', 'designation_id']);
        });
    }
};
