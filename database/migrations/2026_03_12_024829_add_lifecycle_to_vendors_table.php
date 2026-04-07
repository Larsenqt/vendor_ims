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
        Schema::table('vendors', function (Blueprint $table) {
    $table->enum('vendor_status',['active','expired','updated'])
          ->default('active');
    $table->enum('vendor_rating',['A','B','C','D'])
          ->nullable();
    $table->date('registration_date')->nullable();
    $table->date('expired_at')->nullable();
    $table->timestamp('last_updated_profile')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            //
        });
    }
};
