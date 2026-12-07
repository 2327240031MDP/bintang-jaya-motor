<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_persiapan', function (Blueprint $table) {
            $table->unsignedBigInteger('biaya')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('detail_persiapan', function (Blueprint $table) {
            $table->dropColumn('biaya');
        });
    }
};