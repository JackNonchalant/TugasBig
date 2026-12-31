<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel pengajuan klaim barang oleh Penerima Manfaat (PBI-22, PBI-23, PBI-24).
     */
    public function up(): void
    {
        Schema::create('item_claims', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_permohonan')->unique();
            $table->foreignId('donation_item_id')->constrained('donation_items')->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_diklaim')->default(1);

            // Berkas bukti kebutuhan (PDF/JPG) disimpan di private disk (PBI-23)
            $table->string('dokumen_bukti');
            $table->string('dokumen_nama_asli')->nullable();

            // Catatan urgensi kebutuhan maksimal 500 karakter (PBI-24)
            $table->string('catatan_kebutuhan', 500)->nullable();

            // Status awal sesuai AC PBI-22: 'Menunggu Verifikasi Permohonan'
            $table->string('status')->default('Menunggu Verifikasi Permohonan');
            // Status values: 'Menunggu Verifikasi Permohonan', 'Disetujui', 'Ditolak'

            // Verifikasi oleh Tim Posko Transit
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();

            // Jembatan opsional ke tabel distributions setelah klaim disetujui
            $table->foreignId('distribution_id')->nullable()->constrained('distributions')->nullOnDelete();

            $table->timestamps();

            $table->index('status');
            $table->index(['donation_item_id', 'status']);
            $table->index(['beneficiary_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_claims');
    }
};