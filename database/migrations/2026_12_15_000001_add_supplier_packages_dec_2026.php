<?php

use App\Models\TourCategory;
use App\Support\Content;
use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * For sites that are already installed: adds 19 supplier packages (local day trips, Bandung,
 * Thailand, Taiwan, Korea, China, Holy Land, UK/Ireland, Iceland, Australia) plus the new
 * destinations (Indonesia, Israel, Jordan, Egypt, United Kingdom, Ireland, Iceland), then fills
 * their English texts. Fresh installs get the same from the seeder, so this does nothing when the
 * tables are still empty.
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
            '1-day-trip-ciwidey',
            '1-day-trip-bogor-escape',
            '2d1n-pulau-pari',
            '2d1n-bandung-lembang-tour',
            '2d1n-lembang-ciwidey-tour',
            '4d3n-motogp-thailand',
            '5d4n-bangkok-pattaya-kanchanaburi',
            '8d7n-highlight-taiwan-round-island-tour',
            '7d6n-adventure-taiwan-alishan-trip',
            '5d3n-super-sale-korea-nami-halal',
            '9d7n-spring-korea-seoul-busan-jeonju',
            '11d8n-specta-yunnan-balagezong-shangrila',
            '11d9n-fantastic-jiuzhaigou-bipenggou-fenghuang-zhangjiajie',
            '12d9n-holyland-jerusalem-mesir-petra',
            '8d5n-holyland-jerusalem',
            '10d7n-uk-scotland-ireland-winter-season',
            '11d8n-explore-iceland-hunting-aurora-paris-tour',
            '7d4n-eid-hot-deal-australia-sydney-melbourne',
            '9d7n-lebaran-holiday-complete-australia-movie-world',
        ]);
        $seeder->importEnglish();
        Content::bump();
    }

    public function down(): void
    {
        // content change only
    }
};
