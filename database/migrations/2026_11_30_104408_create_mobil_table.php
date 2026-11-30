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
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_mobil')->nullOnDelete();
            $table->foreignId('status_id')->constrained('status_mobil')->restrictOnDelete();
            $table->string('tipe', 100);
            $table->unsignedSmallInteger('tahun');
            $table->string('warna', 40);
            $table->string('nopol', 20)->nullable()->unique();
            $table->string('transmisi', 20)->nullable();
            $table->string('bahan_bakar', 20)->nullable();
            $table->unsignedInteger('kilometer')->nullable();
            $table->unsignedBigInteger('harga_jual')->nullable(); // nullable untuk unit yang baru masuk
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_masuk');
            $table->date('tanggal_siap_dipasarkan')->nullable(); // acuan hitung Aging Stock
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
