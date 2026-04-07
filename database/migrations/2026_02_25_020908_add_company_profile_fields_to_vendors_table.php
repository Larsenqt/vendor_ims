<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {

            // profil perusahaan
            $table->string('company_name')->nullable()->after('user_id');

            $table->enum('company_type', [
                'PT',
                'CV',
                'UD',
                'Co., Ltd',
                'Lainnya'
            ])->nullable()->after('company_name');

            $table->enum('ownership_type', [
                'swasta_nasional',
                'swasta_asing',
                'join_venture',
                'bumn',
                'bumd',
                'yayasan',
                'perorangan'
            ])->nullable()->after('company_type');

            $table->text('address')->nullable()->after('ownership_type');

            $table->string('city')->nullable()->after('address');

            $table->string('postal_code', 20)->nullable()->after('city');

        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {

            $table->dropColumn([
                'company_name',
                'company_type',
                'ownership_type',
                'address',
                'city',
                'postal_code'
            ]);

        });
    }
};