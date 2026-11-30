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
        Schema::create('status_mobil', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique(); // baru_masuk, dalam_servis, siap_dipasarkan, terjual
            $table->string('nama_status', 50);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_mobil');
    }
};
