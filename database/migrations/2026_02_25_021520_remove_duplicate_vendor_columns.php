<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {

            $table->dropColumn([
                'company_name',
                'address',
                'city',
            ]);

        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {

            $table->string('company_name')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();

        });
    }
};