<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vendor_invitations', function (Blueprint $table) {
            $table->unsignedBigInteger('cooperation_request_id')->nullable()->after('responded_at');
            $table->foreign('cooperation_request_id')
                  ->references('id')
                  ->on('cooperation_requests')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('vendor_invitations', function (Blueprint $table) {
            $table->dropForeign(['cooperation_request_id']);
            $table->dropColumn('cooperation_request_id');
        });
    }
};