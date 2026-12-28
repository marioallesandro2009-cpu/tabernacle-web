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
        ->filter(fn ($t) => $t['no'] >= 48 && $t['no'] <= 66)->pluck('slug')->all();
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

it('imports the four supplier packages of 28 December 2026 with pdf, cover and English texts', function () {
    $slugs = collect(json_decode(file_get_contents(database_path('seed-data/tours.json')), true))
        ->filter(fn ($t) => $t['no'] >= 67)->pluck('slug')->all();
    expect($slugs)->toHaveCount(4);

    $seeder = new ContentSeeder;
    expect($seeder->importTours($slugs))->toBe(4);
    $seeder->importEnglish();

    foreach (Tour::whereIn('slug', $slugs)->get() as $tour) {
        expect($tour->cover_id)->not->toBeNull()->and($tour->pdf_id)->not->toBeNull()
            ->and($tour->price_from)->toBeGreaterThan(0)->and($tour->destinations()->count())->toBeGreaterThan(0)
            ->and($tour->itinerary_en)->not->toBeEmpty()->and($tour->includes_en)->not->toBeEmpty();
    }

    $europe = Tour::where('slug', '8d7n-sunny-europe')->first();
    expect($europe->price_from)->toBe(22200000)->and($europe->destinations()->pluck('slug')->sort()->values()->all())->toBe(['portugal', 'spain']);
    $japan = Tour::where('slug', '7d4n-winter-japan-mono-tokyo')->first();
    expect($japan->price_from)->toBe(20150000)->and(count($japan->departures))->toBe(1);

    $this->get('/packages/'.$europe->slug)->assertOk();
});
