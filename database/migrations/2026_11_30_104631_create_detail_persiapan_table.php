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
        Schema::create('detail_persiapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persiapan_id')->constrained('persiapan_mobil')->cascadeOnDelete();
            $table->string('jenis_tindakan', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_persiapan');
    }
};
