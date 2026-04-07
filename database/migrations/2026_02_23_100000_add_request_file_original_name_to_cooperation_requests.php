<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->string('request_file_original_name')->nullable()->after('request_file');
        });
    }

    public function down(): void
    {
        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->dropColumn('request_file_original_name');
        });
    }
};
