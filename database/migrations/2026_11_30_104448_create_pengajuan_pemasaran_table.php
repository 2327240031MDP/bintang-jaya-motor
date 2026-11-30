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
        Schema::create('pengajuan_pemasaran', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['minat_beli', 'penawaran_jual']);
            $table->foreignId('mobil_id')->nullable()->constrained('mobil')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('kontak', 30);
            $table->string('kendaraan_ditawarkan', 150)->nullable();
            $table->text('spesifikasi_opsional')->nullable();
            $table->text('pesan')->nullable();
            $table->enum('status', ['baru', 'sudah_ditindaklanjuti'])->default('baru');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pemasaran');
    }
};
