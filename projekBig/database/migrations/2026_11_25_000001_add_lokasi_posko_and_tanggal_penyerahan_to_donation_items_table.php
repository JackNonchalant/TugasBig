<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * PBI-003 (F-01): Menambahkan field lokasi posko transit dan jadwal/tanggal penyerahan
     * pada tabel donation_items secara aman (idempotent).
     */
    public function up(): void
    {
        if (!Schema::hasColumn('donation_items', 'lokasi_posko')) {
            Schema::table('donation_items', function (Blueprint $table) {
                $table->string('lokasi_posko')->nullable()->after('foto');
            });
        }

        if (!Schema::hasColumn('donation_items', 'tanggal_penyerahan')) {
            Schema::table('donation_items', function (Blueprint $table) {
                $table->date('tanggal_penyerahan')->nullable()->after('lokasi_posko');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columnsToDrop = array_values(array_filter([
            Schema::hasColumn('donation_items', 'lokasi_posko') ? 'lokasi_posko' : null,
            Schema::hasColumn('donation_items', 'tanggal_penyerahan') ? 'tanggal_penyerahan' : null,
        ]));

        if (!empty($columnsToDrop)) {
            Schema::table('donation_items', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
