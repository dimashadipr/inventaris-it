<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkats', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->string('nama', 120);
            $table->string('kategori', 40);
            $table->string('merek', 80)->nullable();
            $table->string('nomor_seri', 80)->nullable();
            $table->string('lokasi', 120)->nullable();
            $table->string('penanggung_jawab', 120)->nullable();
            $table->string('kondisi', 20)->default('baik');
            $table->date('tanggal_perolehan')->nullable();
            $table->decimal('harga', 14, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('kategori');
            $table->index('kondisi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkats');
    }
};
