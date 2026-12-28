<?php

use App\Models\TourCategory;
use App\Support\Content;
use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * For sites that are already installed: adds four supplier packages (Lombok Pink Beach, Sunny
 * Europe, Winter Japan Mono Tokyo, Russia Aurora Hunting + Muscat Oman) plus the new destinations
 * (Portugal, Oman), then fills their English texts. Fresh installs get the same from the seeder,
 * so this does nothing when the tables are still empty.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tour_categories') || TourCategory::count() === 0) {
            return;
        }

        $seeder = new ContentSeeder;
        $seeder->importTours([
            '3d2n-lombok-pink-beach',
            '8d7n-sunny-europe',
            '7d4n-winter-japan-mono-tokyo',
            '8d6n-russia-aurora-hunting-muscat-oman',
        ]);
        $seeder->importEnglish();
        Content::bump();
    }

    public function down(): void
    {
        // content change only
    }
};
