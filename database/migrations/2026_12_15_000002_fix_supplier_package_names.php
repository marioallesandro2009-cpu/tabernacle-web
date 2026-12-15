<?php

use App\Models\Tour;
use App\Support\Content;
use Illuminate\Database\Migrations\Migration;

/**
 * The 19 supplier packages were first imported with the duration inside the name, so the title
 * showed it twice ("10D7N 10D7N ..."). Strips it from the Indonesian and English names.
 */
return new class extends Migration
{
    public function up(): void
    {
        $names = [
            '1-day-trip-ciwidey' => ['Day Trip Ciwidey', 'Day Trip Ciwidey'],
            '1-day-trip-bogor-escape' => ['Day Trip Bogor Escape', 'Day Trip Bogor Escape'],
            '2d1n-pulau-pari' => ['Pulau Pari', 'Pulau Pari'],
            '2d1n-bandung-lembang-tour' => ['Bandung – Lembang Tour', 'Bandung – Lembang Tour'],
            '2d1n-lembang-ciwidey-tour' => ['Lembang – Ciwidey Tour', 'Lembang – Ciwidey Tour'],
            '4d3n-motogp-thailand' => ['MotoGP Thailand', 'MotoGP Thailand'],
            '5d4n-bangkok-pattaya-kanchanaburi' => ['Bangkok Pattaya Kanchanaburi', 'Bangkok Pattaya Kanchanaburi'],
            '8d7n-highlight-taiwan-round-island-tour' => ['Highlight Taiwan Round Island Tour', 'Highlight Taiwan Round Island Tour'],
            '7d6n-adventure-taiwan-alishan-trip' => ['Adventure Taiwan Alishan Trip', 'Adventure Taiwan Alishan Trip'],
            '5d3n-super-sale-korea-nami-halal' => ['Super Sale Korea Nami Halal', 'Super Sale Korea Nami Halal'],
            '9d7n-spring-korea-seoul-busan-jeonju' => ['Spring Korea Seoul Busan Jeonju', 'Spring Korea Seoul Busan Jeonju'],
            '11d8n-specta-yunnan-balagezong-shangrila' => ['Specta Yunnan Balagezong Shangrila + Yulong Snow Mountain & Royal Banquet', 'Specta Yunnan Balagezong Shangrila + Yulong Snow Mountain & Royal Banquet'],
            '11d9n-fantastic-jiuzhaigou-bipenggou-fenghuang-zhangjiajie' => ['Fantastic Jiuzhaigou Bipenggou + Fenghuang Zhangjiajie', 'Fantastic Jiuzhaigou Bipenggou + Fenghuang Zhangjiajie'],
            '12d9n-holyland-jerusalem-mesir-petra' => ['Holyland Jerusalem Mesir Petra', 'Holyland Jerusalem Egypt Petra'],
            '8d5n-holyland-jerusalem' => ['Holyland Jerusalem', 'Holyland Jerusalem'],
            '10d7n-uk-scotland-ireland-winter-season' => ['UK + Scotland + Ireland Winter Season', 'UK + Scotland + Ireland Winter Season'],
            '11d8n-explore-iceland-hunting-aurora-paris-tour' => ['Explore Iceland + Hunting Aurora & Paris Tour', 'Explore Iceland + Hunting Aurora & Paris Tour'],
            '7d4n-eid-hot-deal-australia-sydney-melbourne' => ['Eid Hot Deal Australia Sydney Melbourne', 'Eid Hot Deal Australia Sydney Melbourne'],
            '9d7n-lebaran-holiday-complete-australia-movie-world' => ['Lebaran Holiday Complete Australia with Movie World', 'Lebaran Holiday Complete Australia with Movie World'],
        ];
        foreach ($names as $slug => [$id, $en]) {
            $tour = Tour::where('slug', $slug)->first();
            if ($tour) {
                $tour->forceFill(['name' => $id, 'name_en' => $en !== $id ? $en : null])->saveQuietly();
            }
        }
        Content::bump();
    }

    public function down(): void
    {
        // content change only
    }
};
