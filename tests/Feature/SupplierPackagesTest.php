<?php

use App\Models\Tour;
use App\Models\TourCategory;
use Database\Seeders\ContentSeeder;

beforeEach(function () {
    config(['filesystems.disks.uploads.root' => sys_get_temp_dir().'/tw-uploads-'.uniqid()]);
    app('filesystem')->forgetDisk('uploads');
    foreach (json_decode(file_get_contents(database_path('seed-data/categories.json')), true) as $c) {
        TourCategory::create($c + ['is_active' => true]);
    }
});

it('imports the 19 supplier packages of December 2026 with cover, pdf and English texts', function () {
    $slugs = collect(json_decode(file_get_contents(database_path('seed-data/tours.json')), true))
        ->filter(fn ($t) => $t['no'] >= 48)->pluck('slug')->all();
    expect($slugs)->toHaveCount(19);

    $seeder = new ContentSeeder;
    expect($seeder->importTours($slugs))->toBe(19);
    $seeder->importEnglish();

    foreach (Tour::whereIn('slug', $slugs)->get() as $tour) {
        expect($tour->cover_id)->not->toBeNull()->and($tour->pdf_id)->not->toBeNull()
            ->and($tour->price_from)->toBeGreaterThan(0)->and($tour->destinations()->count())->toBeGreaterThan(0)
            ->and($tour->itinerary_en)->not->toBeEmpty()->and($tour->includes_en)->not->toBeEmpty();
    }

    $uk = Tour::where('slug', '10d7n-uk-scotland-ireland-winter-season')->first();
    expect($uk->price_from)->toBe(36600000)->and($uk->dp_min)->toBe(3000000)->and(count($uk->departures))->toBe(4);
    expect(Tour::where('slug', '8d5n-holyland-jerusalem')->first()->category->kind)->toBe('worship');

    $this->get('/packages/'.$uk->slug)->assertOk();
});
