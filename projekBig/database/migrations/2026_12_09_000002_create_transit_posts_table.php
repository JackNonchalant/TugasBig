<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * PBI-033 • F-11: Tabel daftar lokasi & koordinat peta Posko Transit PojokBerbagi.
     */
    public function up(): void
    {
        // Bersihkan tabel transit_posts yatim dengan skema lama bila sempat tertinggal
        if (Schema::hasTable('transit_posts') && !Schema::hasColumn('transit_posts', 'latitude')) {
            Schema::disableForeignKeyConstraints();
            if (Schema::hasColumn('donation_items', 'transit_post_id')) {
                try {
                    Schema::table('donation_items', function (Blueprint $table) {
                        $table->dropConstrainedForeignId('transit_post_id');
                    });
                } catch (\Throwable) {
                    // Abaikan bila constraint sudah tidak ada
                }
            }
            Schema::dropIfExists('transit_posts');
            Schema::enableForeignKeyConstraints();
        }

        if (!Schema::hasTable('transit_posts')) {
            Schema::create('transit_posts', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->string('address', 255);
                $table->string('city_or_area', 100);
                $table->decimal('latitude', 10, 7);
                $table->decimal('longitude', 10, 7);
                $table->string('operating_hours', 120);
                $table->string('officer_name', 120);
                $table->string('officer_phone', 40);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'city_or_area']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transit_posts');
    }
};
