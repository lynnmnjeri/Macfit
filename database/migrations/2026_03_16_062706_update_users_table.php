<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('phoneNumber')->nullable();
            $table->string('gymLocation')->nullable(); 
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
        });
    }
      
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::create('users', function (Blueprint $table) {
            $table->dropColumn('phoneNumber')->nullable();
            $table->dropColumn('gymLocation')->nullable();
            $table->dropColumn('gender')->nullable();
            $table->dropColumn('dob')->nullable();
        
          });
          }
};