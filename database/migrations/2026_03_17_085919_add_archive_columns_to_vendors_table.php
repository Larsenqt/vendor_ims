<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vendors', function (Blueprint $table) {
            // Tambahkan kolom yang diperlukan
            $table->boolean('is_archived')->default(false)->after('expired_at');
            $table->timestamp('archived_at')->nullable()->after('is_archived');
            $table->string('archived_reason')->nullable()->after('archived_at');
            
            // Tambahkan kolom untuk notifikasi jika belum ada
            if (!Schema::hasColumn('vendors', 'last_notification_sent')) {
                $table->timestamp('last_notification_sent')->nullable()->after('archived_reason');
            }
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['is_archived', 'archived_at', 'archived_reason']);
            
            if (Schema::hasColumn('vendors', 'last_notification_sent')) {
                $table->dropColumn('last_notification_sent');
            }
        });
    }
};