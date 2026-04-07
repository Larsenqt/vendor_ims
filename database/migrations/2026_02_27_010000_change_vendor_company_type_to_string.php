<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: change enum to varchar so "Lainnya" + custom text (e.g. "Start Up") can be stored
        DB::statement("ALTER TABLE vendors MODIFY company_type VARCHAR(255) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE vendors MODIFY company_type ENUM('PT','CV','UD','Co., Ltd','Lainnya') NULL");
    }
};
