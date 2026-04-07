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
        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->string('agreement_file')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->dropColumn('agreement_file');
        });
    }

};
