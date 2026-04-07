<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('vendor_legal_documents', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('status')->comment('Status aktif dokumen');
            $table->timestamp('archived_at')->nullable()->after('is_active')->comment('Waktu diarsipkan');
            $table->string('archive_reason')->nullable()->after('archived_at')->comment('Alasan pengarsipan');
        });

        Schema::table('vendor_support_documents', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('status')->comment('Status aktif dokumen');
            $table->timestamp('archived_at')->nullable()->after('is_active')->comment('Waktu diarsipkan');
            $table->string('archive_reason')->nullable()->after('archived_at')->comment('Alasan pengarsipan');
        });
    }


    public function down(): void
    {
        Schema::table('vendor_legal_documents', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'archived_at', 'archive_reason']);
        });

        Schema::table('vendor_support_documents', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'archived_at', 'archive_reason']);
        });
    }
};