<?php
// database/migrations/xxxx_add_archived_to_status_enum_in_vendor_documents.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE vendor_legal_documents 
            MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'archived') 
            NOT NULL DEFAULT 'pending'");
        
        DB::statement("ALTER TABLE vendor_support_documents 
            MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'archived') 
            NOT NULL DEFAULT 'pending'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE vendor_legal_documents 
            MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') 
            NOT NULL DEFAULT 'pending'");
        
        DB::statement("ALTER TABLE vendor_support_documents 
            MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') 
            NOT NULL DEFAULT 'pending'");
    }
};