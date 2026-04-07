<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesForDashboard extends Migration
{
    public function up()
    {
        // Index untuk vendors
        Schema::table('vendors', function (Blueprint $table) {
            $table->index('status_verifikasi');
            $table->index('created_at');
        });

        // Index untuk cooperation_requests
        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        // Index untuk vendor_legal_documents
        Schema::table('vendor_legal_documents', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        // Index untuk vendor_support_documents
        Schema::table('vendor_support_documents', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropIndex(['status_verifikasi']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('cooperation_requests', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('vendor_legal_documents', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('vendor_support_documents', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });
    }
}