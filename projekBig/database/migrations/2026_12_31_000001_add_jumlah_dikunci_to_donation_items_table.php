<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom kuota terkunci untuk mekanisme DB Transaction Locking (PBI-23)
     * tanpa mengubah total unit donasi asli pada kolom jumlah.
     */
    public function up(): void
    {
        Schema::table('donation_items', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_dikunci')->default(0)->after('jumlah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donation_items', function (Blueprint $table) {
            $table->dropColumn('jumlah_dikunci');
        });
    }
};