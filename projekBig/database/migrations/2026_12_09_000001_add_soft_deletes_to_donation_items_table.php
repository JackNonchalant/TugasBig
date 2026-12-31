<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom soft delete (deleted_at) untuk moderasi/arsip postingan (PBI-035).
     */
    public function up(): void
    {
        if (Schema::hasColumn('donation_items', 'deleted_at')) {
            return;
        }

        Schema::table('donation_items', function (Blueprint $table) {
            $table->softDeletes();
            $table->index('deleted_at', 'donation_items_deleted_at_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('donation_items', 'deleted_at')) {
            return;
        }

        Schema::table('donation_items', function (Blueprint $table) {
            $table->dropIndex('donation_items_deleted_at_idx');
            $table->dropSoftDeletes();
        });
    }
};
