<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\SeatShowtimeStatus;
use App\Models\SeatType;
use App\Models\Showtime;
use Illuminate\Database\Seeder;

class CinemaDemoSeeder extends Seeder
{
    /**
     * Seed a demo cinema catalog: seat types, halls with seats, genres,
     * movies and showtimes, with each seat initialized to "libre" per showtime.
     */
    public function run(): void
    {
        $seatTypes = collect([
            ['name' => 'standard', 'price' => 8, 'color_code' => '#6b7280'],
            ['name' => 'vip', 'price' => 14, 'color_code' => '#d4af37'],
            ['name' => 'couple', 'price' => 20, 'color_code' => '#ec4899'],
        ])->map(fn (array $attributes) => SeatType::create($attributes));

        $halls = Hall::factory(2)->create();

        $halls->each(function (Hall $hall) use ($seatTypes) {
            foreach (['A', 'B', 'C', 'D'] as $row) {
                for ($number = 1; $number <= 10; $number++) {
                    Seat::create([
                        'hall_id' => $hall->id,
                        'seat_type_id' => $seatTypes->random()->id,
                        'row' => $row,
                        'number' => $number,
                        'is_active' => true,
                    ]);
                }
            }
        });

        $genres = collect(['Action', 'Comédie', 'Drame', 'Science-fiction', 'Animation'])
            ->map(fn (string $name) => Genre::create(['name' => $name]));

        $movies = Movie::factory(3)->create();

        $movies->each(function (Movie $movie) use ($genres) {
            $movie->genres()->attach($genres->random(2)->pluck('id'));
        });

        $movies->each(function (Movie $movie) use ($halls) {
            $halls->each(function (Hall $hall) use ($movie) {
                $showtime = Showtime::factory()->create([
                    'movie_id' => $movie->id,
                    'hall_id' => $hall->id,
                ]);

                $hall->seats->each(function (Seat $seat) use ($showtime) {
                    SeatShowtimeStatus::create([
                        'showtime_id' => $showtime->id,
                        'seat_id' => $seat->id,
                        'status' => 'libre',
                    ]);
                });
            });
        });
    }
}
