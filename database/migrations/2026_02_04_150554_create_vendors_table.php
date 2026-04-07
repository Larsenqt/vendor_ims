<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Profil vendor (diisi setelah register)
            $table->string('nama_perusahaan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('country')->nullable();
            $table->string('fax')->nullable();
            $table->string('npwp')->nullable(); // JANGAN unique dulu
            $table->string('klasifikasi_vendor')->nullable();
            $table->string('website')->nullable();

            $table->enum('status_verifikasi', [
                'draft',
                'pending',
                'approved',
                'rejected'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
