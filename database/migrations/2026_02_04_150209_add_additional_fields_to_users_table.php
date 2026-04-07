<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_number')->nullable()->unique()->after('id');
            $table->enum('role', ['admin', 'staff', 'vendor'])->default('vendor');
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('country')->nullable();
            $table->string('nomor_hp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_number',
                'role',
                'tanggal_lahir',
                'tempat_lahir',
                'alamat',
                'kota',
                'country',
                'nomor_hp',
            ]);
        });
    }
};

